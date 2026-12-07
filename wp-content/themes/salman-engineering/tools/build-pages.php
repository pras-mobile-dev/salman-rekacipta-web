<?php
/**
 * Page builder — SALMAN Solusi Rekacipta.
 *
 * Builds every page from the registered block patterns, so the structure is
 * defined in one place and can be rebuilt after a pattern change.
 *
 * Run from the docker/ directory:
 *   docker compose run --rm wpcli wp eval-file /var/www/html/wp-content/themes/salman-engineering/tools/build-pages.php
 *
 * The file lives inside the theme so the wpcli container can reach it through
 * the existing wp-content bind mount — no extra volume needed.
 *
 * @package SalmanEngineering
 */

if ( ! defined( 'ABSPATH' ) ) {
	fwrite( STDERR, "Must run through WP-CLI.\n" );
	exit( 1 );
}

/**
 * Assemble page content from a list of pattern slugs.
 *
 * @param string[] $slugs Pattern slugs, without the theme prefix.
 * @return string Block markup.
 */
function salman_build_content( array $slugs ): string {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$out      = '';

	foreach ( $slugs as $slug ) {
		$pattern = $registry->get_registered( 'salman-engineering/' . $slug );

		if ( ! $pattern ) {
			WP_CLI::warning( "Pattern not found: {$slug}" );
			continue;
		}

		$out .= $pattern['content'] . "\n\n";
	}

	return $out;
}

/**
 * Create or update a page.
 *
 * Lookup is done by full hierarchical path, not bare slug. get_page_by_path()
 * expects the complete path for a child page (e.g. "company/vision-mission"),
 * and passing only "vision-mission" silently fails to match — which caused
 * duplicate pages named "vision-mission-2" on the second run.
 *
 * @param array $args Page arguments.
 * @return int Post ID.
 */
function salman_upsert_page( array $args ): int {
	$parent = $args['parent'] ?? 0;

	// Build the full path WordPress uses to identify the page.
	$path = $args['slug'];
	if ( $parent ) {
		$parent_post = get_post( $parent );
		if ( $parent_post ) {
			$path = $parent_post->post_name . '/' . $path;
		}
	}

	$existing = get_page_by_path( $path, OBJECT, 'page' );

	$data = array(
		'post_type'    => 'page',
		'post_title'   => $args['title'],
		'post_name'    => $args['slug'],
		'post_content' => $args['content'],
		'post_status'  => $args['status'] ?? 'publish',
		'post_parent'  => $parent,
		'menu_order'   => $args['order'] ?? 0,
	);

	if ( $existing ) {
		$data['ID'] = $existing->ID;
		$id         = wp_update_post( $data, true );
		$verb       = 'updated';
	} else {
		$id   = wp_insert_post( $data, true );
		$verb = 'created';
	}

	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $args['slug'] . ': ' . $id->get_error_message() );
	}

	// Seed the meta Kadence reads for page layout. The theme also forces these
	// via a filter, but storing them keeps the editor UI consistent with what
	// actually renders.
	update_post_meta( $id, '_kad_post_layout', 'fullwidth' );
	update_post_meta( $id, '_kad_post_title', 'hide' );
	update_post_meta( $id, '_kad_post_content_style', 'unboxed' );
	update_post_meta( $id, '_kad_post_vertical_padding', 'hide' );

	WP_CLI::log( sprintf( '  %-42s %s (#%d)', $path, $verb, $id ) );

	return $id;
}

/**
 * Fill the interior hero's placeholder text with real values for a page.
 *
 * The interior-hero pattern ships with generic placeholder copy so it is
 * usable from the block inserter. Every page that includes it must replace
 * that copy, or the placeholder leaks onto a public page — which is exactly
 * what happened before this helper existed: seven pages were showing
 * "Service title goes here".
 *
 * @param string $content   Page content containing the interior-hero pattern.
 * @param string $crumb     Final breadcrumb label (usually the page title).
 * @param string $eyebrow   Small uppercase label above the heading.
 * @param string $title     Page H1.
 * @param string $lede      One-sentence summary under the heading.
 * @return string
 */
function salman_fill_interior_hero( string $content, string $crumb, string $eyebrow, string $title, string $lede, ?array $trail = null ): string {
	/*
	 * Build the breadcrumb from the page's real position in the tree.
	 *
	 * The pattern ships a hardcoded Home / Services / <name> trail because it
	 * was written for the nine service pages. Every other section inherited
	 * that "Services" link by accident, so /projects/ read
	 * "Home / Services / Projects". The trail is therefore rebuilt here from
	 * the caller's own parent information rather than patched in place.
	 *
	 * $trail is a list of [label, href] pairs between Home and the current
	 * page. Omit it (or pass an empty array) for a top-level page, which
	 * yields a plain "Home / <name>".
	 */
	$parts = array( '<a href="/">Home</a>' );

	if ( ! empty( $trail ) ) {
		foreach ( $trail as $salman_crumb ) {
			$salman_crumb_label = $salman_crumb[0] ?? '';
			$salman_crumb_href  = $salman_crumb[1] ?? '';

			if ( '' === $salman_crumb_label ) {
				continue;
			}

			$parts[] = '<span class="ae-breadcrumb__sep">/</span>';

			if ( '' !== $salman_crumb_href ) {
				$parts[] = '<a href="' . esc_url( $salman_crumb_href ) . '">' . esc_html( $salman_crumb_label ) . '</a>';
			} else {
				// No href: the page exists in the trail but is not linked.
				$parts[] = '<span class="ae-breadcrumb__ancestor">' . esc_html( $salman_crumb_label ) . '</span>';
			}
		}
	}

	$parts[] = '<span class="ae-breadcrumb__sep">/</span>';
	$parts[] = '<span class="ae-breadcrumb__current">' . esc_html( strip_tags( $crumb ) ) . '</span>';

	// Collapse to a single line so the replacement matches the pattern's
	// own whitespace-insensitive markup.
	$salman_breadcrumb = implode( ' ', $parts );

	/*
	 * Replace the breadcrumb with a regex rather than a literal string.
	 *
	 * The pattern file emits the breadcrumb across several lines with tabs
	 * between the elements, so a literal replacement written as one
	 * space-separated line never matches — which is exactly how every page
	 * silently ended up keeping the old trail. Matching the whole paragraph
	 * by class and ignoring the inner whitespace is immune to reformatting.
	 */
	$content = preg_replace(
		'#<p class="ae-breadcrumb[^"]*">.*?</p>#s',
		'<p class="ae-breadcrumb">' . $salman_breadcrumb . '</p>',
		$content,
		1
	);

	return str_replace(
		array(
			'<p class="ae-eyebrow">Engineering Service</p>',
			'<h1 class="wp-block-heading ae-interior-hero__title">Service title goes here</h1>',
			'<p class="ae-interior-hero__lede">One or two sentences describing what this service delivers and for whom. Replace this with the client\'s own wording.</p>',
		),
		array(
			'<p class="ae-eyebrow">' . $eyebrow . '</p>',
			'<h1 class="wp-block-heading ae-interior-hero__title">' . $title . '</h1>',
			'<p class="ae-interior-hero__lede">' . $lede . '</p>',
		),
		$content
	);
}

/**
 * Replace the generic vision and mission copy with real statements.
 *
 * @param string $content Page content containing the about-vision pattern.
 * @param string $vision  Vision statement.
 * @param string $mission Mission statement.
 * @return string
 */
function salman_fill_vision_mission( string $content, string $vision, string $mission ): string {
	return str_replace(
		array(
			'<p class="ae-card__text">Vision statement from the client. One or two sentences describing where the company is heading.</p>',
			'<p class="ae-card__text">Mission statement from the client. Two to three sentences on how the company delivers its vision.</p>',
		),
		array(
			'<p class="ae-card__text">' . $vision . '</p>',
			'<p class="ae-card__text">' . $mission . '</p>',
		),
		$content
	);
}

// ---------------------------------------------------------------------------
// 1. The nine service pages.
//
// Slug, title, and the text that appears in the interior hero and overview.
// Every claim below is drawn from the client's own company profile — see
// docs/client-data.md. Nothing here asserts a standard or certification.
// ---------------------------------------------------------------------------
$salman_services = array(
	array(
		'slug'    => 'feasibility-study',
		'title'   => 'Feasibility Study',
		'eyebrow' => 'Concept &amp; FEED',
		'lede'    => 'Technical and commercial viability assessment before committing capital to an oil and gas development.',
		'p1'      => 'Capital investment decisions are expensive to initiate and difficult to undo. Our feasibility and conceptual studies sit at the front end of a project, where the cost of changing direction is lowest and the influence on final economics is greatest.',
		'p2'      => 'The work covers the full surface facility scope: reservoir proven reserves, wellhead, flowline, gathering system, production system, processing plant, utilities, export pipeline, storage terminal and metering station. We assess both greenfield developments and brownfield modifications, including upgrading, de-bottlenecking and production optimisation.',
		'meta'    => array(
			'Methodology'      => 'Process screening &amp; preliminary economics',
			'Scope coverage'   => 'Wellhead, flowline, processing plant, export &amp; metering',
			'Delivery phase'   => 'Front-end / Pre-project',
			'Facility type'    => 'Greenfield &amp; brownfield surface facilities',
			'Engineering base' => 'Jakarta, Indonesia',
		),
		'scope'   => array(
			array( 'Reservoir &amp; Production Basis', 'Review proven reserves, fluid composition, and production profile assumptions.' ),
			array( 'Wellhead &amp; Flowline Screening', 'Assess wellhead tie-in options, flowline sizing, and gathering network layout.' ),
			array( 'Processing Plant &amp; Utilities', 'Define preliminary process configuration, utilities demand, and plant footprint.' ),
			array( 'Export, Storage &amp; Metering', 'Evaluate export pipeline, storage terminal, and fiscal metering station requirements.' ),
			array( 'Greenfield &amp; Brownfield Options', 'Screen new-build concepts alongside brownfield upgrading and debottlenecking cases.' ),
			array( 'Preliminary Economics', 'Establish order-of-magnitude CAPEX/OPEX basis to support investment gate decisions.' ),
		),
		'stages'  => array(
			array( 'Field &amp; Fluid Data Review', 'Gather reservoir, fluid composition, and existing facility operating data.' ),
			array( 'Options Screening', 'Identify technically viable development concepts for greenfield or brownfield cases.' ),
			array( 'Process &amp; Sizing Evaluation', 'Run preliminary mass/energy balances and major equipment sizing.' ),
			array( 'Viability &amp; Gate Report', 'Deliver technical and commercial comparison to support capital commitment.' ),
		),
	),
	array(
		'slug'    => 'pre-feed',
		'title'   => 'Pre-FEED &amp; Conceptual Study',
		'eyebrow' => 'Concept &amp; FEED',
		'lede'    => 'Concept selection and development options screening that establishes a firm basis for the next stage.',
		'p1'      => 'Pre-FEED translates an identified opportunity into a defined concept. We screen development options against field characteristics, fluid composition and production profiles, then narrow them to a preferred concept with a defensible technical and commercial basis.',
		'p2'      => 'The output gives the project a clear direction before significant engineering effort is committed — including facility architecture, process selection, and an early view of cost and schedule drivers.',
		'meta'    => array(
			'Methodology'      => 'Options screening &amp; facility architecture',
			'Scope coverage'   => 'Fluid composition, production profile &amp; debottlenecking',
			'Delivery phase'   => 'Concept selection',
			'Facility type'    => 'Onshore &amp; offshore developments',
			'Engineering base' => 'Jakarta, Indonesia',
		),
		'scope'   => array(
			array( 'Development Options Screening', 'Compare alternative field development configurations against technical and commercial criteria.' ),
			array( 'Fluid &amp; Profile Alignment', 'Validate concept performance across varying feed gas/crude compositions and decline profiles.' ),
			array( 'Facility Architecture', 'Define onshore/offshore surface facility layout and major process blocks.' ),
			array( 'Process Selection', 'Select separation, compression, treating, and utility schemes suited to field conditions.' ),
			array( 'Debottlenecking Assessment', 'Identify capacity constraints and production optimisation opportunities on existing assets.' ),
			array( 'Early Cost &amp; Schedule Drivers', 'Highlight key equipment lead times, constructability factors, and cost drivers for FEED.' ),
		),
		'stages'  => array(
			array( 'Basis Definition', 'Consolidate field characteristics, production targets, and battery-limit constraints.' ),
			array( 'Concept Generation', 'Formulate candidate facility architectures and process schemes.' ),
			array( 'Trade-off Evaluation', 'Screen options on operability, reliability, CAPEX/OPEX, and schedule impact.' ),
			array( 'Preferred Concept Basis', 'Issue the selected concept package to anchor the upcoming FEED phase.' ),
		),
	),
	array(
		'slug'    => 'front-end-engineering-design',
		'title'   => 'Front-End Engineering Design (FEED)',
		'eyebrow' => 'Concept &amp; FEED',
		'lede'    => 'Definition of technical requirements and identification of the main cost drivers before detailed design.',
		'p1'      => 'FEED converts an approved concept into a defined technical scope. We establish the engineering specifications, equipment lists and design basis that detailed design and procurement will follow.',
		'p2'      => 'The deliverable is a package complete enough to support an execution estimate and to form the technical basis of an EPCI contract, with the main cost and schedule risks identified rather than discovered later.',
		'meta'    => array(
			'Cost standard'    => 'AACE guideline (cost estimate classification)',
			'Scope coverage'   => 'Engineering specs, equipment lists &amp; EPCI tender basis',
			'Delivery phase'   => 'FEED',
			'Facility type'    => 'Onshore &amp; offshore production facilities',
			'Engineering base' => 'Jakarta, Indonesia',
		),
		'scope'   => array(
			array( 'Design Basis &amp; Specifications', 'Establish project design basis, process conditions, and multidisciplinary engineering specs.' ),
			array( 'Process &amp; P&amp;IDs', 'Develop process flow diagrams, heat &amp; material balances, and piping &amp; instrumentation diagrams.' ),
			array( 'Major Equipment Lists', 'Size and specify static, rotating, electrical, and instrumentation equipment.' ),
			array( 'AACE Cost Estimation', 'Prepare budget proposals classified under AACE guidelines (capacity, equipment, parametric).' ),
			array( 'Risk &amp; Schedule Definition', 'Identify key technical, procurement, and execution schedule risks prior to sanction.' ),
			array( 'EPCI Tender Package', 'Compile technical scope complete enough to form the basis of an EPCI contract.' ),
		),
		'stages'  => array(
			array( 'Concept Freeze', 'Lock the approved Pre-FEED concept and project design basis.' ),
			array( 'Multidisciplinary Engineering', 'Execute coordinated process, piping, electrical, and instrument FEED deliverables.' ),
			array( 'AACE Cost &amp; Risk Review', 'Classify capital cost estimates and flag major cost and schedule drivers.' ),
			array( 'FEED Package Handover', 'Deliver the sanction-ready technical package for detailed design and EPCI tender.' ),
		),
	),
	array(
		'slug'    => 'detailed-engineering',
		'title'   => 'Basic &amp; Detailed Engineering Design',
		'eyebrow' => 'Detailed Engineering',
		'lede'    => 'Multi-discipline basic and detailed engineering design for onshore and offshore production and processing facilities.',
		'p1'      => 'Implementation of a feasibility study into a real facility is where engineering discipline matters most. Detailed design must equip the construction contractor with an unambiguous footprint — drawings and specifications that can be built from without interpretation.',
		'p2'      => 'Our engineers deliver tailored basic and detailed engineering across process, piping, instrument, electrical and corrosion disciplines, covering onshore and offshore production and processing facilities. We also advise on how the execution work should be packaged — as a single parcel or split into several — whichever is more economical and gives greater assurance of success.',
		'meta'    => array(
			'Disciplines'      => 'Process, piping, instrument, electrical, corrosion',
			'Scope coverage'   => 'Basic &amp; detailed design, execution work packaging',
			'Delivery phase'   => 'Detailed engineering',
			'Facility type'    => 'Onshore &amp; offshore processing &amp; industrial plants',
			'Engineering base' => 'Jakarta, Indonesia',
		),
		'scope'   => array(
			array( 'Process Engineering', 'Finalise process simulations, line sizing, relief/blowdown, and operating control philosophy.' ),
			array( 'Piping &amp; Stress Analysis', 'Produce piping layouts, isometrics, pipe rack calculations, and pipe stress engineering design.' ),
			array( 'Instrument &amp; Control Systems', 'Deliver instrument datasheets, control narratives, loop/wiring diagrams, and I/O lists.' ),
			array( 'Electrical Engineering', 'Design power distribution, load lists, single-line diagrams, and hazardous area classification.' ),
			array( 'Corrosion &amp; Material Selection', 'Validate material selection and corrosion/erosion control against actual fluid conditions.' ),
			array( 'Execution Work Packaging', 'Advise on splitting or consolidating construction packages for economical execution.' ),
		),
		'stages'  => array(
			array( 'FEED Verification', 'Review FEED deliverables and vendor data to establish the detailed design freeze.' ),
			array( 'Discipline Design', 'Produce construction-ready drawings, calculations, and material take-offs across 5 disciplines.' ),
			array( 'Inter-Discipline Check', 'Resolve clashes, tie-in interfaces, and constructability reviews before IFC issue.' ),
			array( 'IFC &amp; Tender Support', 'Issue Approved-for-Construction deliverables and support contractor bid clarification.' ),
		),
	),
	array(
		'slug'    => 'operation-support',
		'title'   => 'Operation Support &amp; Facility Modification',
		'eyebrow' => 'Operations',
		'lede'    => 'Engineering support for turnaround activities and modification of existing production facilities.',
		'p1'      => 'Operating facilities generate a steady stream of small engineering problems that still need proper answers. We provide customised engineering support for existing facility modification — red-marked up drawings, scope definition, work methodology, follow-on engineering and procurement technical assistance.',
		'p2'      => 'For turnaround activities we produce the work package that acts as the maintenance team\u2019s guideline, putting the full concept on paper as a reference for everyone involved in execution.',
		'meta'    => array(
			'Deliverables'     => 'Red-marked up drawings &amp; turnaround work packages',
			'Scope coverage'   => 'Facility modification, scope definition &amp; procurement support',
			'Delivery phase'   => 'Operations &amp; maintenance',
			'Facility type'    => 'Existing producing facilities',
			'Engineering base' => 'Jakarta, Indonesia',
		),
		'scope'   => array(
			array( 'Red-Marked Up Drawings', 'Survey existing facilities and update as-built drawings with red-line mark-ups.' ),
			array( 'Modification Scope Definition', 'Define engineering scope and tie-in details for brownfield facility modifications.' ),
			array( 'Turnaround Work Packages', 'Prepare structured work packages guiding maintenance teams during planned turnarounds.' ),
			array( 'Work Methodology', 'Establish safe execution sequences and SIMOPS considerations for operating plant works.' ),
			array( 'Follow-On Engineering', 'Provide responsive engineering support as field conditions emerge during execution.' ),
			array( 'Procurement Technical Assistance', 'Support material requisitions, technical bid evaluations, and vendor document reviews.' ),
		),
		'stages'  => array(
			array( 'Site &amp; As-Built Survey', 'Inspect existing plant conditions and verify current drawings and operating records.' ),
			array( 'Modification Engineering', 'Develop scope, calculations, and red-marked up engineering packages.' ),
			array( 'Turnaround Package Issue', 'Compile clear maintenance and execution guidelines for all involved teams.' ),
			array( 'Execution &amp; Close-Out', 'Support field queries, procurement clarifications, and post-turnaround documentation.' ),
		),
	),
	array(
		'slug'    => 'speciality-study',
		'title'   => 'Speciality Study &amp; Technical Assessment',
		'eyebrow' => 'Operations',
		'lede'    => 'Reliability and process studies that validate a facility improvement idea before capital is committed.',
		'p1'      => 'Field operations often have an idea or expectation for improving their facility. Before proceeding to the next stage, that idea needs to be assessed and validated on paper.',
		'p2'      => 'We use specialist tools including Reliability, Availability and Maintainability (RAM) studies and process simulation to test the proposal against actual operating conditions, and to quantify what the improvement would deliver.',
		'meta'    => array(
			'Tools &amp; methods' => 'HYSYS process simulation &amp; RAM modelling',
			'Scope coverage'   => 'Reliability, availability, maintainability &amp; process validation',
			'Delivery phase'   => 'Operations &amp; debottlenecking',
			'Facility type'    => 'Onshore &amp; offshore surface facilities',
			'Engineering base' => 'Jakarta, Indonesia',
		),
		'scope'   => array(
			array( 'HYSYS Process Simulation', 'Model steady-state and operating scenarios to test facility bottlenecks and process hazards.' ),
			array( 'RAM Modelling', 'Quantify facility Reliability, Availability, and Maintainability across equipment trains.' ),
			array( 'Improvement Validation', 'Test proposed facility upgrades on paper against actual operating conditions before CapEx.' ),
			array( 'Hydrate &amp; Flow Assurance', 'Identify process hazards such as hydrate formation and operating envelope limits.' ),
			array( 'Erosion-Corrosion Review', 'Assess flowline and piping integrity against actual fluid composition and velocity.' ),
			array( 'Cost &amp; Benefit Evaluation', 'Link technical reliability gains to development plan and lifecycle cost impact.' ),
		),
		'stages'  => array(
			array( 'Operating Data Calibration', 'Collect historical plant performance, failure rates, and fluid composition data.' ),
			array( 'Simulation &amp; RAM Build', 'Construct HYSYS and RAM models calibrated to actual facility behaviour.' ),
			array( 'Scenario Testing', 'Evaluate improvement options, redundancy, and operating changes against target KPIs.' ),
			array( 'Decision Report', 'Deliver quantified technical and cost-benefit findings to support investment approval.' ),
		),
	),
	array(
		'slug'    => 'field-engineering',
		'title'   => 'Field Engineering Support',
		'eyebrow' => 'Construction',
		'lede'    => 'Integrated planning, work methodology and HSSE systems for field execution.',
		'p1'      => 'We produce integrated planning and road maps covering work sequence, methodology and manpower planning, so that field execution follows a defined path rather than being resolved on site.',
		'p2'      => 'This includes establishing HSSE procedures and systems for field personnel, covering work permits and reporting requirements.',
		'meta'    => array(
			'Methodology'      => 'Integrated road maps &amp; HSSE work-permit systems',
			'Scope coverage'   => 'Work sequence, methodology &amp; manpower planning',
			'Delivery phase'   => 'Construction &amp; field execution',
			'Deployment'       => 'On-site &amp; field engineering support',
			'Engineering base' => 'Jakarta, Indonesia',
		),
		'scope'   => array(
			array( 'Integrated Execution Road Map', 'Build coordinated plans linking engineering deliverables with field construction sequence.' ),
			array( 'Work Methodology', 'Define practical field installation and modification procedures suited to site constraints.' ),
			array( 'Manpower Planning', 'Plan discipline manpower requirements and crew sequencing across work fronts.' ),
			array( 'HSSE Procedures &amp; Systems', 'Establish field HSSE procedures, work permit controls, and site reporting requirements.' ),
			array( 'Constructability &amp; SIMOPS', 'Assess hot-work, lifting hazards, and simultaneous operations interference risks.' ),
			array( 'Field Technical Coordination', 'Bridge engineering intent and site execution to resolve technical queries promptly.' ),
		),
		'stages'  => array(
			array( 'Site Constraint Review', 'Assess field access, active operations, and HSSE requirements before mobilisation.' ),
			array( 'Planning &amp; Methodology', 'Develop integrated road maps, work sequences, and manpower schedules.' ),
			array( 'HSSE &amp; Permit Readiness', 'Put work permit systems and field reporting procedures in place.' ),
			array( 'Field Execution Support', 'Provide on-site engineering guidance and track progress through completion.' ),
		),
	),
	array(
		'slug'    => 'commissioning',
		'title'   => 'Pre-Commissioning &amp; Commissioning Support',
		'eyebrow' => 'Construction',
		'lede'    => 'Commissioning planning, completion monitoring and handover methodology.',
		'p1'      => 'We provide customised pre-commissioning planning to suit the specific demands of the facility. Project completion monitoring check sheets and certificates — computerised or customised — form part of that assurance.',
		'p2'      => 'At commissioning stage we deliver the detailed concept including handover methodology between the operations and project groups, and define how facility performance will be measured and rated.',
		'meta'    => array(
			'Deliverables'     => 'Completion check sheets, certificates &amp; handover concept',
			'Scope coverage'   => 'Pre-commissioning, commissioning &amp; performance rating',
			'Delivery phase'   => 'Pre-operation &amp; start-up',
			'Interface'        => 'Project-to-operations handover',
			'Engineering base' => 'Jakarta, Indonesia',
		),
		'scope'   => array(
			array( 'Pre-Commissioning Planning', 'Develop customised pre-commissioning plans matched to specific facility demands.' ),
			array( 'Completion Check Sheets', 'Provide computerised or customised project completion monitoring check sheets and certificates.' ),
			array( 'Commissioning Concept', 'Define detailed commissioning sequences, utility readiness, and start-up prerequisites.' ),
			array( 'Operations Handover Methodology', 'Structure formal handover protocols between project and operations groups.' ),
			array( 'Performance Measurement', 'Define how facility performance will be tested, measured, and rated at start-up.' ),
			array( 'Punch-List &amp; Assurance', 'Track system completion status to verify readiness for safe hydrocarbon introduction.' ),
		),
		'stages'  => array(
			array( 'Systemisation', 'Break the facility into logical commissioning systems and sub-systems.' ),
			array( 'Pre-Commissioning Assurance', 'Execute mechanical completion checks, certificates, and punch-list clearance.' ),
			array( 'Commissioning &amp; Start-Up', 'Coordinate functional testing, start-up support, and performance rating.' ),
			array( 'Operations Handover', 'Complete formal system handover and documentation transfer to operations.' ),
		),
	),
	array(
		'slug'    => 'oil-gas-expertise',
		'title'   => 'Engineering Expertise &amp; Staffing',
		'eyebrow' => 'Expertise',
		'lede'    => 'Specialist engineering personnel available to client project teams.',
		'p1'      => 'Our talent pool covers oil and gas surface facility engineering: process engineering, instrument and control systems, electrical engineering, piping, corrosion and material engineering, production operations and loss prevention.',
		'p2'      => 'Our engineers bring more than fifteen years of experience across the full oil and gas business chain — consultancy, construction, project development and production operations, including plant start-up. Personnel can be seconded into client project teams where additional capability is needed.',
		'meta'    => array(
			'Disciplines'      => 'Process, instrument, electrical, piping, corrosion, loss prevention',
			'Experience'       => '15+ years across the O&amp;G value chain',
			'Delivery phase'   => 'Consultancy, construction, start-up &amp; operations',
			'Engagement model' => 'Specialist secondment to client project teams',
			'Engineering base' => 'Jakarta &amp; project sites',
		),
		'scope'   => array(
			array( 'Process Engineering', 'Experienced process engineers for simulation, sizing, and facility optimisation.' ),
			array( 'Instrument &amp; Control Systems', 'Specialists in control systems, instrumentation design, and plant automation.' ),
			array( 'Electrical Engineering', 'Engineers covering power generation, distribution, and industrial plant electrical systems.' ),
			array( 'Piping &amp; Stress Engineering', 'Piping layout, stress analysis, and brownfield tie-in engineering specialists.' ),
			array( 'Corrosion &amp; Material', 'Specialists in material selection, erosion-corrosion review, and integrity support.' ),
			array( 'Operations &amp; Loss Prevention', 'Engineers with plant start-up, production operations, and loss prevention backgrounds.' ),
		),
		'stages'  => array(
			array( 'Requirement Alignment', 'Define discipline mix, experience level, and project duration with the client team.' ),
			array( 'Talent Matching', 'Select specialists with 15+ years across consultancy, construction, and operations.' ),
			array( 'Team Integration', 'Embed seconded engineers directly into client project or site workflows.' ),
			array( 'Ongoing Technical Backing', 'Support seconded personnel with PT. Salman Solusi Rekacipta\'s home-office expertise.' ),
		),
	),
);

WP_CLI::log( 'Building service pages...' );

// The Services index must exist before the service pages, because each service
// is created as a CHILD of it. That nesting is what produces the
// /services/<slug>/ URLs required by the project brief section 6.
$services_index_id = salman_upsert_page(
	array(
		'title'   => 'Services',
		'slug'    => 'services',
		'content' => salman_fill_interior_hero(
			salman_build_content( array( 'interior-hero', 'services-index', 'methodology-steps', 'cta-band', 'site-footer' ) ),
			'Services',
			'Capabilities',
			'Engineering services',
			'Multidisciplinary engineering design and consulting across the full asset surface-facility life cycle, from concept through to operations support.',
			// Top-level page: Home / Services.
			array()
		),
		'order'   => 2,
	)
);

$salman_services_by_slug = array();
foreach ( $salman_services as $s_row ) {
	$salman_services_by_slug[ $s_row['slug'] ] = $s_row;
}

$salman_related_map = array(
	'feasibility-study'            => array( 'pre-feed', 'front-end-engineering-design', 'speciality-study' ),
	'pre-feed'                     => array( 'feasibility-study', 'front-end-engineering-design', 'detailed-engineering' ),
	'front-end-engineering-design' => array( 'pre-feed', 'detailed-engineering', 'oil-gas-expertise' ),
	'detailed-engineering'         => array( 'front-end-engineering-design', 'operation-support', 'field-engineering' ),
	'operation-support'            => array( 'speciality-study', 'field-engineering', 'commissioning' ),
	'speciality-study'             => array( 'operation-support', 'feasibility-study', 'detailed-engineering' ),
	'field-engineering'            => array( 'commissioning', 'operation-support', 'detailed-engineering' ),
	'commissioning'                => array( 'field-engineering', 'operation-support', 'oil-gas-expertise' ),
	'oil-gas-expertise'            => array( 'detailed-engineering', 'operation-support', 'commissioning' ),
);

$salman_project_pool = array(
	array(
		'discipline' => 'Feasibility study',
		'year'       => '2024',
		'title'      => 'NGL / LPG extraction feasibility study',
		'text'       => 'Downstream business opportunity assessment for an energy company, covering feed gas composition, extraction options and preliminary economics.',
		'location'   => 'Indonesia',
		'metric'     => 'Concept selection',
		'image'      => 'project-01-feasibility.jpg',
		'w'          => 1333,
		'h'          => 750,
		'alt'        => 'Aerial view of an onshore gas processing plant at blue hour',
	),
	array(
		'discipline' => 'Acquisition due diligence',
		'year'       => '2021',
		'title'      => 'Madura Strait PSC surface facility review',
		'text'       => 'Due diligence on producing and undeveloped surface facilities &mdash; WHP, subsea pipeline, FPSO and onshore metering station &mdash; with CAPEX and OPEX review.',
		'location'   => 'Madura Strait',
		'metric'     => '20% working interest',
		'image'      => 'project-02-feed.jpg',
		'w'          => 1154,
		'h'          => 866,
		'alt'        => 'Insulated pipework and valves in a refinery piping rack',
	),
	array(
		'discipline' => 'Project engineering',
		'year'       => '2023&ndash;2024',
		'title'      => 'Gas development project engineering support',
		'text'       => 'Engineering services support through conceptual study phase II for an offshore gas development, including scope definition and design basis.',
		'location'   => 'Indonesia',
		'metric'     => '12-month engagement',
		'image'      => 'project-03-detailed-engineering.jpg',
		'w'          => 1154,
		'h'          => 866,
		'alt'        => 'Distillation column and pressure vessels at dusk',
	),
	array(
		'discipline' => 'Conceptual study',
		'year'       => '2023&ndash;2024',
		'title'      => 'Crude oil development conceptual study',
		'text'       => 'Conceptual engineering study for a crude oil field development, delivered as part of a wider integrated project team.',
		'location'   => 'Riau, Sumatra',
		'metric'     => 'Conceptual stage',
		'image'      => 'project-04-offshore.jpg',
		'w'          => 1333,
		'h'          => 750,
		'alt'        => 'Offshore production platform silhouetted at dusk',
	),
	array(
		'discipline' => 'Reliability study',
		'year'       => '2024&ndash;ongoing',
		'title'      => 'RAM study &mdash; facility development',
		'text'       => 'Reliability, availability and maintainability assessment supporting facility development decisions, using process simulation and RAM modelling.',
		'location'   => 'Indonesia',
		'metric'     => 'Ongoing',
		'image'      => 'project-03-detailed-engineering.jpg',
		'w'          => 1154,
		'h'          => 866,
		'alt'        => 'Distillation column and pressure vessels at dusk',
	),
	array(
		'discipline' => 'Integrity assessment',
		'year'       => '2023',
		'title'      => 'Flowline erosion and material selection study',
		'text'       => 'Review of existing flowline material against erosion-corrosion mechanisms, validating material selection against actual fluid composition and operating conditions.',
		'location'   => 'South Sumatra',
		'metric'     => 'Integrity programme',
		'image'      => 'project-06-jetty.jpg',
		'w'          => 1333,
		'h'          => 750,
		'alt'        => 'Industrial marine jetty with loading arms at blue hour',
	),
);

$salman_project_map = array(
	'feasibility-study'            => array( 0, 3, 1 ),
	'pre-feed'                     => array( 3, 0, 1 ),
	'front-end-engineering-design' => array( 1, 2, 0 ),
	'detailed-engineering'         => array( 2, 5, 1 ),
	'operation-support'            => array( 5, 4, 2 ),
	'speciality-study'             => array( 4, 5, 1 ),
	'field-engineering'            => array( 2, 5, 4 ),
	'commissioning'                => array( 2, 4, 3 ),
	'oil-gas-expertise'            => array( 2, 1, 4 ),
);

$service_ids = array();

foreach ( $salman_services as $index => $svc ) {
	// Interior hero, overview, scope, methodology, related projects, related
	// services, CTA — the structure defined in the project brief section 6.
	$content = salman_build_content(
		array( 'interior-hero', 'service-overview', 'scope-cards', 'methodology-steps', 'projects-grid', 'related-services', 'cta-band', 'site-footer' )
	);

	$content = salman_fill_interior_hero(
		$content,
		$svc['title'],
		$svc['eyebrow'],
		$svc['title'],
		$svc['lede'],
		// Service pages sit under the Services index.
		array( array( 'Services', '/services/' ) )
	);

	// The overview paragraphs and service data card are generic in the pattern;
	// populate both with each service's own real details.
	$meta_rows = '';
	foreach ( $svc['meta'] as $meta_key => $meta_val ) {
		$meta_rows .= "\t\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-data-card__row\"} -->\n"
			. "\t\t\t\t\t<p class=\"ae-data-card__row\"><span class=\"ae-data-card__key\">{$meta_key}</span><span class=\"ae-data-card__val\">{$meta_val}</span></p>\n"
			. "\t\t\t\t\t<!-- /wp:paragraph -->\n";
	}

	$content = preg_replace(
		'#<!-- wp:paragraph \{"className":"ae-data-card__row"\} -->.*?<span class="ae-data-card__key">Typical duration</span>.*?<!-- /wp:paragraph -->#s',
		trim( $meta_rows ),
		$content,
		1
	);

	// Populate the 6 scope-of-work cards with this service's real scope items.
	$scope_cards_html = '';
	foreach ( $svc['scope'] as $s_idx => $s_item ) {
		$s_num = str_pad( (string) ( $s_idx + 1 ), 2, '0', STR_PAD_LEFT );
		$scope_cards_html .= "\t\t\t<!-- wp:group {\"className\":\"ae-card\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t<div class=\"wp-block-group ae-card\">\n"
			. "\t\t\t\t<!-- wp:group {\"className\":\"ae-card__band\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t\t<div class=\"wp-block-group ae-card__band\">\n"
			. "\t\t\t\t\t<!-- wp:paragraph --><p>Scope {$s_num}</p><!-- /wp:paragraph -->\n"
			. "\t\t\t\t</div>\n"
			. "\t\t\t\t<!-- /wp:group -->\n"
			. "\t\t\t\t<!-- wp:group {\"className\":\"ae-card__body\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t\t<div class=\"wp-block-group ae-card__body\">\n"
			. "\t\t\t\t\t<!-- wp:heading {\"level\":3,\"className\":\"ae-card__title\"} -->\n"
			. "\t\t\t\t\t<h3 class=\"wp-block-heading ae-card__title\">{$s_item[0]}</h3>\n"
			. "\t\t\t\t\t<!-- /wp:heading -->\n"
			. "\t\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-card__text\"} -->\n"
			. "\t\t\t\t\t<p class=\"ae-card__text\">{$s_item[1]}</p>\n"
			. "\t\t\t\t\t<!-- /wp:paragraph -->\n"
			. "\t\t\t\t</div>\n"
			. "\t\t\t\t<!-- /wp:group -->\n"
			. "\t\t\t</div>\n"
			. "\t\t\t<!-- /wp:group -->\n";
	}
	$content = preg_replace(
		'#(<div class="wp-block-group ae-card-grid">).*?(</div>\s*<!-- /wp:group -->\s*</div>\s*<!-- /wp:group -->\s*</section>\s*<!-- /wp:group -->\s*<!-- wp:group [^>]*>\s*<section class="wp-block-group ae-section ae-reveal">\s*<!-- wp:group \{"className":"ae-container")#s',
		"$1\n" . $scope_cards_html . "\t\t$2",
		$content,
		1
	);

	// Populate the 4 methodology stages with this service's real workflow.
	$stages_html = '';
	foreach ( $svc['stages'] as $st_idx => $st_item ) {
		$st_num = str_pad( (string) ( $st_idx + 1 ), 2, '0', STR_PAD_LEFT );
		$stages_html .= "\t\t\t<!-- wp:group {\"className\":\"ae-step\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t<div class=\"wp-block-group ae-step\">\n"
			. "\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-step__num\"} -->\n"
			. "\t\t\t\t<p class=\"ae-step__num\">{$st_num}</p>\n"
			. "\t\t\t\t<!-- /wp:paragraph -->\n"
			. "\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-step__label\"} -->\n"
			. "\t\t\t\t<p class=\"ae-step__label\">Stage {$st_num}</p>\n"
			. "\t\t\t\t<!-- /wp:paragraph -->\n"
			. "\t\t\t\t<!-- wp:heading {\"level\":3,\"className\":\"ae-step__title\"} -->\n"
			. "\t\t\t\t<h3 class=\"wp-block-heading ae-step__title\">{$st_item[0]}</h3>\n"
			. "\t\t\t\t<!-- /wp:heading -->\n"
			. "\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-step__text\"} -->\n"
			. "\t\t\t\t<p class=\"ae-step__text\">{$st_item[1]}</p>\n"
			. "\t\t\t\t<!-- /wp:paragraph -->\n"
			. "\t\t\t</div>\n"
			. "\t\t\t<!-- /wp:group -->\n";
	}
	$content = preg_replace(
		'#(<div class="wp-block-group ae-steps">).*?(</div>\s*<!-- /wp:group -->\s*</div>\s*<!-- /wp:group -->\s*</section>)#s',
		"$1\n" . $stages_html . "\t\t$2",
		$content,
		1
	);

	$content = str_replace(
		array(
			'<p class="ae-section-lede">First paragraph. Describe the engineering problem this service solves and the asset types it applies to. Replace with the client\'s own wording.</p>',
			'<p class="ae-section-lede">Second paragraph. Describe the deliverables and how the asset owner or regulator uses them.</p>',
		),
		array(
			'<p class="ae-section-lede">' . $svc['p1'] . '</p>',
			'<p class="ae-section-lede">' . $svc['p2'] . '</p>',
		),
		$content
	);

	// Trim the service page's project showcase to 3 relevant projects.
	$svc_projects_html = '';
	foreach ( $salman_project_map[ $svc['slug'] ] as $p_idx ) {
		$sp = $salman_project_pool[ $p_idx ];
		$svc_projects_html .= "\t\t\t<!-- wp:group {\"className\":\"ae-project\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t<div class=\"wp-block-group ae-project\">\n"
			. "\t\t\t\t<!-- wp:group {\"className\":\"ae-project__media\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t\t<div class=\"wp-block-group ae-project__media\">\n"
			. "\t\t\t\t\t<!-- wp:html -->\n"
			. "\t\t\t\t\t<img class=\"ae-project__img\" src=\"/wp-content/uploads/projects/{$sp['image']}\" alt=\"{$sp['alt']}\" loading=\"lazy\" decoding=\"async\" width=\"{$sp['w']}\" height=\"{$sp['h']}\">\n"
			. "\t\t\t\t\t<!-- /wp:html -->\n"
			. "\t\t\t\t\t<!-- wp:group {\"className\":\"ae-project__tags\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t\t\t<div class=\"wp-block-group ae-project__tags\">\n"
			. "\t\t\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-chip\"} --><p class=\"ae-chip\">{$sp['discipline']}</p><!-- /wp:paragraph -->\n"
			. "\t\t\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-chip\"} --><p class=\"ae-chip\">{$sp['year']}</p><!-- /wp:paragraph -->\n"
			. "\t\t\t\t\t</div>\n"
			. "\t\t\t\t\t<!-- /wp:group -->\n"
			. "\t\t\t\t</div>\n"
			. "\t\t\t\t<!-- /wp:group -->\n"
			. "\t\t\t\t<!-- wp:group {\"className\":\"ae-project__body\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t\t<div class=\"wp-block-group ae-project__body\">\n"
			. "\t\t\t\t\t<!-- wp:heading {\"level\":3,\"className\":\"ae-project__title\"} --><h3 class=\"wp-block-heading ae-project__title\">{$sp['title']}</h3><!-- /wp:heading -->\n"
			. "\t\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-project__text\"} --><p class=\"ae-project__text\">{$sp['text']}</p><!-- /wp:paragraph -->\n"
			. "\t\t\t\t</div>\n"
			. "\t\t\t\t<!-- /wp:group -->\n"
			. "\t\t\t\t<!-- wp:group {\"className\":\"ae-project__meta\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t\t<div class=\"wp-block-group ae-project__meta\">\n"
			. "\t\t\t\t\t<!-- wp:paragraph --><p>{$sp['location']}</p><!-- /wp:paragraph -->\n"
			. "\t\t\t\t\t<!-- wp:paragraph --><p><strong>{$sp['metric']}</strong></p><!-- /wp:paragraph -->\n"
			. "\t\t\t\t</div>\n"
			. "\t\t\t\t<!-- /wp:group -->\n"
			. "\t\t\t</div>\n"
			. "\t\t\t<!-- /wp:group -->\n";
	}
	$content = preg_replace(
		'#(<div class="wp-block-group ae-card-grid">\s*<!-- wp:group \{"className":"ae-project").*?(</div>\s*<!-- /wp:group -->\s*<!-- wp:paragraph \{"className":"ae-section-note"\})#s',
		"<div class=\"wp-block-group ae-card-grid\">\n" . $svc_projects_html . "\t\t$2",
		$content,
		1
	);

	// Populate Related Services dynamically (never linking to itself).
	$related_html = '';
	foreach ( $salman_related_map[ $svc['slug'] ] as $rel_slug ) {
		$rel = $salman_services_by_slug[ $rel_slug ];
		$related_html .= "\t\t\t<!-- wp:group {\"className\":\"ae-card ae-card--link\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t<div class=\"wp-block-group ae-card ae-card--link\">\n"
			. "\t\t\t\t<!-- wp:group {\"className\":\"ae-card__body\",\"layout\":{\"type\":\"default\"}} -->\n"
			. "\t\t\t\t<div class=\"wp-block-group ae-card__body\">\n"
			. "\t\t\t\t\t<!-- wp:heading {\"level\":3,\"className\":\"ae-card__title\"} -->\n"
			. "\t\t\t\t\t<h3 class=\"wp-block-heading ae-card__title\">{$rel['title']}</h3>\n"
			. "\t\t\t\t\t<!-- /wp:heading -->\n"
			. "\t\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-card__text\"} -->\n"
			. "\t\t\t\t\t<p class=\"ae-card__text\">{$rel['lede']}</p>\n"
			. "\t\t\t\t\t<!-- /wp:paragraph -->\n"
			. "\t\t\t\t\t<!-- wp:paragraph {\"className\":\"ae-card__footer\"} -->\n"
			. "\t\t\t\t\t<p class=\"ae-card__footer\"><a class=\"ae-card__link\" href=\"/services/{$rel['slug']}/\">View service</a></p>\n"
			. "\t\t\t\t\t<!-- /wp:paragraph -->\n"
			. "\t\t\t\t</div>\n"
			. "\t\t\t\t<!-- /wp:group -->\n"
			. "\t\t\t</div>\n"
			. "\t\t\t<!-- /wp:group -->\n";
	}
	$content = preg_replace(
		'#(<p class="ae-eyebrow">Related services</p>.*?<div class="wp-block-group ae-card-grid">).*?(</div>\s*<!-- /wp:group -->\s*</div>\s*<!-- /wp:group -->\s*</section>)#s',
		"$1\n" . $related_html . "\t\t$2",
		$content,
		1
	);

	$service_ids[ $svc['slug'] ] = salman_upsert_page(
		array(
			'title'   => $svc['title'],
			'slug'    => $svc['slug'],
			'parent'  => $services_index_id,
			'content' => $content,
			'order'   => $index,
		)
	);
}

// ---------------------------------------------------------------------------
// 2. Parent pages and the company sub-pages.
//
// Every page that uses interior-hero must have its hero text filled in, or the
// generic placeholder copy ships to the public site.
// ---------------------------------------------------------------------------
WP_CLI::log( 'Building company pages...' );

$company_id = salman_upsert_page(
	array(
		'title'   => 'Company',
		'slug'    => 'company',
		'content' => salman_fill_vision_mission(
			salman_fill_interior_hero(
				salman_build_content( array( 'interior-hero', 'about-vision', 'trust-bar', 'cta-band', 'site-footer' ) ),
				'Company',
				'About us',
				'Company profile',
				'An engineering design and consulting company serving the oil &amp; gas, petrochemical and industrial plant sectors from Jakarta, Indonesia.',
				// Top-level page: Home / Company.
				array()
			),
			'To be recognised as a trusted engineering partner for oil and gas facility development in Indonesia, known for technical rigour and dependable delivery.',
			'To provide engineering design and consulting solutions across the full asset life cycle &mdash; from concept and basic engineering through detailed design to operations support &mdash; meeting our clients\' process safety and quality requirements.'
		),
		'order'   => 1,
	)
);

salman_upsert_page(
	array(
		'title'   => 'Vision &amp; Mission',
		'slug'    => 'vision-mission',
		'parent'  => $company_id,
		'content' => salman_fill_vision_mission(
			salman_fill_interior_hero(
				salman_build_content( array( 'interior-hero', 'about-vision', 'cta-band', 'site-footer' ) ),
				'Vision &amp; Mission',
				'Strategic framework',
				'Vision &amp; Mission',
				'The principles that guide how we select work, deliver projects and support our clients.',
				// Child of Company.
				array( array( 'Company', '/company/' ) )
			),
			'To be recognised as a trusted engineering partner for oil and gas facility development in Indonesia, known for technical rigour and dependable delivery.',
			'To provide engineering design and consulting solutions across the full asset life cycle &mdash; from concept and basic engineering through detailed design to operations support &mdash; meeting our clients\' process safety and quality requirements.'
		),
		'order'   => 0,
	)
);

salman_upsert_page(
	array(
		'title'   => 'Certifications',
		'slug'    => 'certifications',
		'parent'  => $company_id,
		'content' => salman_fill_interior_hero(
			salman_build_content( array( 'interior-hero', 'certifications-list', 'cta-band', 'site-footer' ) ),
			'Certifications',
			'Compliance',
			'Certifications &amp; Registration',
			'Company registration and statutory documentation held by SALMAN Solusi Rekacipta.',
			// Child of Company.
			array( array( 'Company', '/company/' ) )
		),
		'order'   => 1,
	)
);

// ---------------------------------------------------------------------------
// 3. Top-level pages.
// ---------------------------------------------------------------------------
WP_CLI::log( 'Building top-level pages...' );

$home_id = salman_upsert_page(
	array(
		'title'   => 'Home',
		'slug'    => 'home',
		'content' => salman_build_content( array( 'home-hero', 'trust-bar', 'home-about', 'home-capabilities', 'home-projects', 'home-clients', 'cta-band', 'site-footer' ) ),
		'order'   => 0,
	)
);

salman_upsert_page(
	array(
		'title'   => 'Projects',
		'slug'    => 'projects',
		'content' => salman_fill_interior_hero(
			salman_build_content( array( 'interior-hero', 'projects-grid', 'projects-table', 'cta-band', 'site-footer' ) ),
			'Projects',
			'Selected work',
			'Projects',
			'A selection of the studies, designs and assessments we have delivered for oil and gas operators and engineering contractors.',
			// Top-level page: Home / Projects.
			array()
		),
		'order'   => 3,
	)
);

salman_upsert_page(
	array(
		'title'   => 'Contact',
		'slug'    => 'contact',
		'content' => salman_fill_interior_hero(
			salman_build_content( array( 'interior-hero', 'contact-details', 'cta-band', 'site-footer' ) ),
			'Contact',
			'Get in touch',
			'Contact us',
			'Speak with our engineering team about your project, study or facility modification requirements.',
			// Top-level page: Home / Contact.
			array()
		),
		'order'   => 4,
	)
);

// ---------------------------------------------------------------------------
// 4. Make Home the static front page.
// ---------------------------------------------------------------------------
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home_id );
WP_CLI::success( sprintf( 'Home set as front page (#%d).', $home_id ) );

WP_CLI::success( 'All pages built.' );
