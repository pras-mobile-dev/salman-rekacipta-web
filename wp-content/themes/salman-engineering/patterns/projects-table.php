<?php
/**
 * Title: Projects table
 * Slug: salman-engineering/projects-table
 * Categories: salman-engineering
 * Description: Full project experience table, mirroring the client's company profile.
 * Keywords: projects, track record, experience, table
 * Viewport Width: 1440
 */

/*
 * ── SOURCE OF THIS TABLE ──────────────────────────────────────────────────
 *
 * Every row is taken verbatim from the client's own company profile
 * (compro-1.pdf pages 5–11; compro-2.pdf pages 9–12), as extracted into
 * docs/compro-1.md and docs/compro-2.md. Nothing here is invented or
 * inferred beyond splitting the source sentences into columns.
 *
 * Client names are shown. This is the client's own published document, and
 * the reference site (biru-eng.com/project-biru/) shows the same field the
 * same way. Revisions to naming are handled later, per the project owner.
 *
 * Columns deliberately mirror the reference site's "PROJECT EXPERIENCES"
 * table so the page reads as familiar to anyone comparing the two.
 */
?>
<!-- wp:group {"tagName":"section","className":"ae-section","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!--
			The page's interior hero already carries the page-level eyebrow,
			H1 and lede. Repeating them here made the top of the page say the
			same thing twice, so this section is reduced to a single H2 that
			names what the table is — the full record, as opposed to the six
			highlighted cards above it.
		-->
		<!-- wp:heading {"className":"ae-section-title"} -->
		<h2 class="wp-block-heading ae-section-title">Full project record</h2>
		<!-- /wp:heading -->

		<!-- wp:html -->
		<div class="ae-table-wrap">
			<table class="ae-table">
				<caption class="ae-table__caption">Project experience &mdash; SALMAN Solusi Rekacipta</caption>
				<thead>
					<tr>
						<th scope="col">Project</th>
						<th scope="col">Scope of work</th>
						<th scope="col">Type</th>
						<th scope="col">Location</th>
						<th scope="col">Client</th>
						<th scope="col">Period</th>
					</tr>
				</thead>
				<tbody>

				<?php
				$salman_rows = array(
					array(
						'project'  => 'Process engineering facility study',
						'scope'    => 'Study of an existing gas production facility to identify process hazards including hydrate formation, using Hysys simulation.',
						'type'     => 'Facility study',
						'location' => 'East Kalimantan',
						'client'   => 'Gas plant operator',
						'period'   => '2 months',
					),
					array(
						'project'  => 'Facility lead project engineering',
						'scope'    => 'Lead project engineering support for a national engineering company running parallel projects under a blanket service contract.',
						'type'     => 'Project engineering',
						'location' => 'Indonesia',
						'client'   => 'National engineering company',
						'period'   => '&mdash;',
					),
					array(
						'project'  => 'HAZOP / HAZID process safety study',
						'scope'    => 'Process safety study for integration of a facility development into an existing facility, executed on site.',
						'type'     => 'Process safety',
						'location' => 'South Sumatra',
						'client'   => 'Facility operator',
						'period'   => '&mdash;',
					),
					array(
						'project'  => 'Basic engineering design &mdash; water treatment injection plant',
						'scope'    => 'BED/FEED for a mature field water treatment and injection facility handling produced fluid above 70% water cut, with disposal well reinjection.',
						'type'     => 'Basic engineering',
						'location' => 'South Sumatra',
						'client'   => 'Mature field operator',
						'period'   => '&mdash;',
					),
					array(
						'project'  => 'Constructability study &mdash; existing gas plant modification',
						'scope'    => 'Assessment of hot work and lifting hazards, and SIMOPS production interference risk, for a major modification to an operating gas plant.',
						'type'     => 'Constructability',
						'location' => 'Indonesia',
						'client'   => 'Gas plant operator',
						'period'   => '&mdash;',
					),
					array(
						'project'  => 'Flowline erosion assessment and material selection',
						'scope'    => 'Review of existing flowline material against erosion-corrosion, validating material selection against actual fluid composition and conditions.',
						'type'     => 'Integrity',
						'location' => 'Indonesia',
						'client'   => 'Facility operator',
						'period'   => '&mdash;',
					),
					array(
						'project'  => 'Contract engineering assistance',
						'scope'    => 'Contract management service supporting a national engineering company during contract execution.',
						'type'     => 'Contract support',
						'location' => 'Jakarta',
						'client'   => 'National engineering company',
						'period'   => '&mdash;',
					),
					array(
						'project'  => 'NGL / LPG extraction feasibility study',
						'scope'    => 'Feasibility study supporting an energy company in initiating a downstream business opportunity.',
						'type'     => 'Feasibility study',
						'location' => 'Indonesia',
						'client'   => 'Energy company',
						'period'   => '&mdash;',
					),
					array(
						'project'  => 'National local content (TKDN) assessment',
						'scope'    => 'TKDN assessment and verification, delivered as manpower support under a local content verification contract.',
						'type'     => 'Verification',
						'location' => 'Jakarta',
						'client'   => 'Altus Logistics Service Indonesia',
						'period'   => '2020',
					),
					array(
						'project'  => 'Madura Strait PSC acquisition due diligence',
						'scope'    => 'Surface facility due diligence covering BD Field WHP, subsea pipeline, FPSO and onshore metering station, plus undeveloped MDA/MBH/MDK and MAC facilities. Includes CAPEX and OPEX review.',
						'type'     => 'Due diligence',
						'location' => 'Madura Strait',
						'client'   => 'Prime Petroleum Pte Ltd via Three60 Energy',
						'period'   => 'Jan 2021',
					),
					array(
						'project'  => 'FEED &mdash; solar panel installation',
						'scope'    => 'Front end engineering design for solar panel installation on an offshore platform, including vendor document review.',
						'type'     => 'FEED',
						'location' => 'Sampang',
						'client'   => 'Medco Sampang Pty Ltd',
						'period'   => 'Ongoing',
					),
					array(
						'project'  => 'Engineering turnaround &amp; plant performance review',
						'scope'    => 'Mentoring for engineering turnaround, surface facility development and plant performance desktop review, as part of routine maintenance and production improvement.',
						'type'     => 'Operation support',
						'location' => 'Jambi Merang',
						'client'   => 'Pertamina Hulu Energi (PHE) Jambi Merang',
						'period'   => 'Ongoing',
					),
					array(
						'project'  => 'Facility cost estimate engineering',
						'scope'    => 'Integrated cost estimate system for surface facility budget proposals, using AACE guideline classification with capacity factored, equipment factored, parametric, judgment and analogue methods.',
						'type'     => 'Cost engineering',
						'location' => 'Jakarta',
						'client'   => 'Medco E&amp;P Indonesia',
						'period'   => 'Ongoing',
					),
					array(
						'project'  => 'Pipe stress engineering design &mdash; offshore platform tie-in',
						'scope'    => 'Pipe stress engineering design for offshore platform tie-in and modification of existing MWPN and WPN3 pipelines.',
						'type'     => 'Detailed engineering',
						'location' => 'Mahakam',
						'client'   => 'Pertamina Hulu Mahakam AOI',
						'period'   => 'Dec 2021 &ndash; Aug 2022',
					),
					array(
						'project'  => 'Pre-FEED &mdash; metering station facility',
						'scope'    => 'Pre-front end engineering design for a metering station facility.',
						'type'     => 'Pre-FEED',
						'location' => 'Sakernan',
						'client'   => 'PetroChina',
						'period'   => 'Jan 2022 &ndash; Apr 2022',
					),
					array(
						'project'  => 'Offshore platform booster compressor installation study',
						'scope'    => 'Installation study for a booster compressor on an offshore platform.',
						'type'     => 'Installation study',
						'location' => 'West Madura Offshore',
						'client'   => 'PHE WMO (PHE32)',
						'period'   => 'Nov 2021 &ndash; Feb 2022',
					),
					array(
						'project'  => 'Pipe rack calculation &mdash; coal fired steam power plant',
						'scope'    => 'Structural pipe rack calculation for a 2x50 MW coal fired steam power plant.',
						'type'     => 'Structural',
						'location' => 'Palu',
						'client'   => 'Metito',
						'period'   => 'Aug 2022',
					),
					array(
						'project'  => 'Surface facility reliability (RAM) &amp; development cost evaluation',
						'scope'    => 'Reliability, availability and maintainability assessment, project plan development and cost evaluation for the KBD Repsol Sakakemang surface facility.',
						'type'     => 'RAM study',
						'location' => 'Sakakemang',
						'client'   => 'Three60 Energy',
						'period'   => 'Aug 2022',
					),
					array(
						'project'  => 'Conceptual study &mdash; offshore gas compressor re-start',
						'scope'    => 'Conceptual study to re-start an offshore platform gas compressor using a mobile CNG tube skid as alternate fuel gas supply.',
						'type'     => 'Conceptual study',
						'location' => 'Ruby Field',
						'client'   => 'Mubadala',
						'period'   => '2022',
					),
					array(
						'project'  => 'Flare improvement &mdash; existing facility',
						'scope'    => 'Flare system improvement works on an existing production facility.',
						'type'     => 'Facility modification',
						'location' => 'Jene',
						'client'   => 'Medco E&amp;P Indonesia',
						'period'   => 'May 2022 &ndash; May 2023',
					),
					array(
						'project'  => 'FEED study &mdash; offshore gas compressor re-start with RAM',
						'scope'    => 'Front end engineering design for offshore platform gas compressor re-start using mobile CNG tube skid, including reliability (RAM) assessment.',
						'type'     => 'FEED',
						'location' => 'Ruby Field',
						'client'   => 'Mubadala',
						'period'   => '2022',
					),
					array(
						'project'  => 'Wastewater treatment (IPAL) engineering design',
						'scope'    => 'Engineering design for an instalasi pengolahan air limbah (wastewater treatment facility) at Kerendan Gas, Bangkanai Station.',
						'type'     => 'Detailed engineering',
						'location' => 'Bangkanai',
						'client'   => 'Kerendan Gas',
						'period'   => 'May 2022 &ndash; Jun 2022',
					),
					array(
						'project'  => 'Camar offshore field facility &amp; RAM assessment',
						'scope'    => 'Facility and reliability (RAM) assessment including cost evaluation, as part of Block Acquisition due diligence for Bawean PSC.',
						'type'     => 'RAM study',
						'location' => 'Bawean PSC',
						'client'   => 'Block acquisition team',
						'period'   => 'Oct &ndash; Dec 2022',
					),
					array(
						'project'  => 'Condensate evacuation &amp; logistics feasibility study',
						'scope'    => 'Feasibility and design study covering storage, pumping, metering, pipeline, trucking operations, SPOB/barging and marine terminal jetty.',
						'type'     => 'Feasibility study',
						'location' => 'Indonesia',
						'client'   => 'Jadestone Energy',
						'period'   => 'Sep 2022 &ndash; Feb 2023',
					),
					array(
						'project'  => 'Canal parapet normalisation study &amp; mapping survey',
						'scope'    => 'Engineering design documents, methodology and cost estimate for work execution planning, delivered as part of a CSR programme.',
						'type'     => 'Study &amp; survey',
						'location' => 'Indonesia',
						'client'   => 'Jadestone Energy',
						'period'   => 'Mar 2023 &ndash; May 2023',
					),
					array(
						'project'  => 'Akatara project engineering services support',
						'scope'    => 'Project engineering services support including conceptual study phase II for gas development.',
						'type'     => 'Project engineering',
						'location' => 'Indonesia',
						'client'   => 'Jadestone Energy',
						'period'   => 'Mar 2023 &ndash; Mar 2024',
					),
					array(
						'project'  => 'Crude oil conceptual study',
						'scope'    => 'Conceptual study for crude oil development, delivered as part of the Indosentra TIS Petroleum team.',
						'type'     => 'Conceptual study',
						'location' => 'Riau',
						'client'   => 'Bumi Siak Pusako (BSP)',
						'period'   => 'Nov 2023 &ndash; Feb 2024',
					),
					array(
						'project'  => 'RAM study &mdash; facility development',
						'scope'    => 'Reliability, availability and maintainability study supporting facility development.',
						'type'     => 'RAM study',
						'location' => 'Indonesia',
						'client'   => 'Berkah Tiung',
						'period'   => 'May 2024 &ndash; ongoing',
					),
				);

				foreach ( $salman_rows as $salman_r ) :
					?>
					<tr>
						<th scope="row" data-label="Project"><?php echo esc_html( wp_strip_all_tags( html_entity_decode( $salman_r['project'], ENT_QUOTES, 'UTF-8' ) ) ); ?></th>
						<td data-label="Scope of work"><?php echo esc_html( wp_strip_all_tags( html_entity_decode( $salman_r['scope'], ENT_QUOTES, 'UTF-8' ) ) ); ?></td>
						<td data-label="Type"><?php echo esc_html( $salman_r['type'] ); ?></td>
						<td data-label="Location"><?php echo esc_html( $salman_r['location'] ); ?></td>
						<td data-label="Client"><?php echo esc_html( $salman_r['client'] ); ?></td>
						<td data-label="Period"><?php echo esc_html( wp_strip_all_tags( html_entity_decode( $salman_r['period'], ENT_QUOTES, 'UTF-8' ) ) ); ?></td>
					</tr>
				<?php endforeach; ?>

				</tbody>
			</table>
		</div>
		<!-- /wp:html -->

		<!-- wp:paragraph {"className":"ae-section-note"} -->
		<p class="ae-section-note">Project references are drawn from the SALMAN Solusi Rekacipta company profile. Certain engagements were delivered as part of a wider project team or under a client's framework agreement.</p>
		<!-- /wp:paragraph -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
