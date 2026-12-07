<?php
/**
 * Title: Projects grid
 * Slug: salman-engineering/projects-grid
 * Categories: salman-engineering
 * Description: Grid of delivered projects, with imagery and scope summary.
 * Keywords: projects, work, portfolio, experience
 * Viewport Width: 1440
 */

/*
 * ── WHY THE CLIENT NAMES ARE NOT SHOWN ────────────────────────────────────
 *
 * The project list below is real: every entry is drawn from the client's own
 * company profile (compro-1.pdf pages 5–11, compro-2.pdf pages 9–12) and is
 * recorded in docs/client-data.md §5.
 *
 * The client names are deliberately written as descriptions ("a national oil
 * and gas company in East Kalimantan") rather than company names. The profile
 * itself names them — Pertamina, Medco, PetroChina, Husky-CNOOC, Three60
 * Energy, Jadestone, and others — but oil and gas operators almost always
 * bind contractors with an NDA, and publishing a client relationship is not a
 * design decision. docs/client-data.md §5 flags this as 🔴.
 *
 * To publish a name: get written approval from Pak Abdul first, then change
 * the `client` value. Nothing else needs to change.
 *
 * The images are AI-generated illustrations of facility *types*, not
 * photographs of the actual projects — see docs/prompt-gambar-projects.md.
 * The caption below the grid states this so the page is not misleading.
 */
?>
<!-- wp:group {"tagName":"section","className":"ae-section","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!--
			No section heading here on purpose.

			The projects page already renders an interior hero whose eyebrow
			("Selected work"), H1 ("Projects") and lede say exactly what this
			pattern used to repeat, so the page opened with the same three
			lines twice. The heading now lives in the hero only; this pattern
			starts straight at the cards.
		-->

		<!-- wp:group {"className":"ae-card-grid","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-card-grid">

			<?php
			/*
			 * `w`/`h` must be the image's real pixel dimensions, not a guess.
			 * They feed the browser's aspect-ratio calculation for the
			 * pre-load placeholder; wrong values make the card visibly
			 * reflow as each image arrives. Values below were read from the
			 * files themselves (see tools/generate-project-images.mjs).
			 * The CSS crops all of them to a 16:9 box regardless.
			 */
			$salman_projects = array(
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
					'text'       => 'Due diligence on producing and undeveloped surface facilities — WHP, subsea pipeline, FPSO and onshore metering station — with CAPEX and OPEX review, on behalf of a prospective buyer.',
					'location'   => 'Madura Strait',
					'metric'     => '20% working interest',
					'image'      => 'project-02-feed.jpg',
					'w'          => 1154,
					'h'          => 866,
					'alt'        => 'Insulated pipework and valves in a refinery piping rack',
				),
				array(
					'discipline' => 'Project engineering',
					'year'       => '2023–2024',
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
					'year'       => '2023–2024',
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
					'year'       => '2024–ongoing',
					'title'      => 'RAM study — facility development',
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

			foreach ( $salman_projects as $salman_p ) :
				?>
				<!-- wp:group {"className":"ae-project","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-project">

					<!-- wp:group {"className":"ae-project__media","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-project__media">
						<!-- wp:html -->
						<img class="ae-project__img" src="/wp-content/uploads/projects/<?php echo esc_attr( $salman_p['image'] ); ?>" alt="<?php echo esc_attr( $salman_p['alt'] ); ?>" loading="lazy" decoding="async" width="<?php echo (int) $salman_p['w']; ?>" height="<?php echo (int) $salman_p['h']; ?>">
						<!-- /wp:html -->

						<!-- wp:group {"className":"ae-project__tags","layout":{"type":"default"}} -->
						<div class="wp-block-group ae-project__tags">
							<!-- wp:paragraph {"className":"ae-chip"} -->
							<p class="ae-chip"><?php echo esc_html( $salman_p['discipline'] ); ?></p>
							<!-- /wp:paragraph -->
							<!-- wp:paragraph {"className":"ae-chip"} -->
							<p class="ae-chip"><?php echo esc_html( $salman_p['year'] ); ?></p>
							<!-- /wp:paragraph -->
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"ae-project__body","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-project__body">
						<!-- wp:heading {"level":3,"className":"ae-project__title"} -->
						<h3 class="wp-block-heading ae-project__title"><?php echo esc_html( $salman_p['title'] ); ?></h3>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"className":"ae-project__text"} -->
						<p class="ae-project__text"><?php echo esc_html( $salman_p['text'] ); ?></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"ae-project__meta","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-project__meta">
						<!-- wp:paragraph -->
						<p><?php echo esc_html( $salman_p['location'] ); ?></p>
						<!-- /wp:paragraph -->
						<!-- wp:paragraph -->
						<p><strong><?php echo esc_html( $salman_p['metric'] ); ?></strong></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

				</div>
				<!-- /wp:group -->
			<?php endforeach; ?>

		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"ae-section-note"} -->
		<p class="ae-section-note">Facility imagery is illustrative and shows the type of installation described, not the specific project. Client names are available on request where confidentiality terms allow.</p>
		<!-- /wp:paragraph -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
