<?php
/**
 * Title: Services index grid
 * Slug: salman-engineering/services-index
 * Categories: salman-engineering
 * Description: Grid of service cards linking to each service page. Nine by default.
 * Keywords: services, index, grid, list, capabilities
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section ae-reveal\","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section ae-reveal\">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:paragraph {"className":"ae-eyebrow"} -->
		<p class="ae-eyebrow">Capabilities</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"ae-section-title"} -->
		<h2 class="wp-block-heading ae-section-title">Engineering services</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"ae-section-lede"} -->
		<p class="ae-section-lede">Multidisciplinary engineering design and consulting across the full asset surface-facility life cycle.</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"ae-card-grid","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-card-grid">

			<?php
			// Services are limited to what the client's own company profile
			// actually describes. Four services that appeared in an earlier draft
			// (PIMS, SIMS, Platform Re-Qualification, Risk Assessment) were
			// REMOVED on 2026-12-01 because they appear nowhere in the source
			// material — they had been carried over from a competitor's site,
			// which the project brief explicitly forbids.
			//
			// Sources in the client profile: "Our Expertise" sections covering
			// Feasibility Study, Engineering Design, Operation Support,
			// Construction & Pre-operation Support, and Speciality Study.
			//
			// Titles and URLs must stay in step with the actual pages.
			$salman_services = array(
				array( 'n' => '01', 'group' => 'Concept & FEED', 'title' => 'Feasibility Study', 'url' => '/services/feasibility-study/', 'text' => 'Technical and commercial viability assessment covering reservoirs, wellhead, flowline, gathering systems, processing plant and export facilities.' ),
				array( 'n' => '02', 'group' => 'Concept & FEED', 'title' => 'Pre-FEED & Conceptual Study', 'url' => '/services/pre-feed/', 'text' => 'Concept selection and development options screening for greenfield and brownfield facilities, including de-bottlenecking and production optimisation.' ),
				array( 'n' => '03', 'group' => 'Concept & FEED', 'title' => 'Front-End Engineering Design (FEED)', 'url' => '/services/front-end-engineering-design/', 'text' => 'Definition of technical requirements and identification of main cost drivers to establish a firm basis for detailed design and execution.' ),
				array( 'n' => '04', 'group' => 'Detailed Engineering', 'title' => 'Basic & Detailed Engineering Design', 'url' => '/services/detailed-engineering/', 'text' => 'Multi-discipline basic and detailed engineering design covering onshore and offshore production and processing facilities.' ),
				array( 'n' => '05', 'group' => 'Operations', 'title' => 'Operation Support & Facility Modification', 'url' => '/services/operation-support/', 'text' => 'Engineering support for turnaround activities, existing facility modification, red-marked up drawings and scope definition.' ),
				array( 'n' => '06', 'group' => 'Operations', 'title' => 'Speciality Study & Technical Assessment', 'url' => '/services/speciality-study/', 'text' => 'Reliability, Availability and Maintainability (RAM) studies and process simulation to validate facility improvement ideas before committing capital.' ),
				array( 'n' => '07', 'group' => 'Construction', 'title' => 'Field Engineering Support', 'url' => '/services/field-engineering/', 'text' => 'Integrated planning and road maps covering work sequence, methodology and manpower planning, with HSSE procedures for field personnel.' ),
				array( 'n' => '08', 'group' => 'Construction', 'title' => 'Pre-Commissioning & Commissioning Support', 'url' => '/services/commissioning/', 'text' => 'Customised pre-commissioning planning, completion monitoring, handover methodology and facility performance rating.' ),
				array( 'n' => '09', 'group' => 'Expertise', 'title' => 'Engineering Expertise & Staffing', 'url' => '/services/oil-gas-expertise/', 'text' => 'Specialist engineering personnel across process, instrument, electrical, piping and corrosion disciplines, available to client project teams.' ),
			);

			foreach ( $salman_services as $salman_s ) :
				?>
				<!-- wp:group {"className":"ae-card ae-card--link","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-card ae-card--link">
					<!-- wp:group {"className":"ae-card__band","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-card__band">
						<!-- wp:paragraph --><p>Service <?php echo esc_html( $salman_s['n'] ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph --><p><?php echo esc_html( $salman_s['group'] ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
					<!-- wp:group {"className":"ae-card__body","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-card__body">
						<!-- wp:heading {"level":3,"className":"ae-card__title"} -->
						<h3 class="wp-block-heading ae-card__title"><?php echo esc_html( $salman_s['title'] ); ?></h3>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"className":"ae-card__text"} -->
						<p class="ae-card__text"><?php echo esc_html( $salman_s['text'] ); ?></p>
						<!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"ae-card__footer"} -->
						<p class="ae-card__footer"><a class="ae-card__link" href="<?php echo esc_url( $salman_s['url'] ); ?>">View service</a></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			<?php endforeach; ?>

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
