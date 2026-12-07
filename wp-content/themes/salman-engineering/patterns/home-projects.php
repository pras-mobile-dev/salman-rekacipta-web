<?php
/**
 * Title: Home featured projects
 * Slug: salman-engineering/home-projects
 * Categories: salman-engineering
 * Description: Three representative project highlights in a single balanced row for the homepage.
 * Keywords: projects, featured, home, track record
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section ae-reveal","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section ae-reveal">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:paragraph {"className":"ae-eyebrow"} -->
		<p class="ae-eyebrow">Selected work</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"ae-section-title"} -->
		<h2 class="wp-block-heading ae-section-title">Our Projects</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"ae-section-lede"} -->
		<p class="ae-section-lede">Representative studies and facility engineering assignments from our company track record.</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"ae-card-grid","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-card-grid">

			<?php
			$salman_featured = array(
				array(
					'discipline' => 'Feasibility study',
					'year'       => '2024',
					'title'      => 'NGL / LPG extraction feasibility study',
					'text'       => 'Downstream business opportunity assessment covering feed gas composition, extraction options, and preliminary economics.',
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
					'text'       => 'Surface facility due diligence covering BD Field WHP, subsea pipeline, FPSO, onshore metering station, and CAPEX/OPEX review.',
					'location'   => 'Madura Strait',
					'metric'     => '20% working interest',
					'image'      => 'project-02-feed.jpg',
					'w'          => 1154,
					'h'          => 866,
					'alt'        => 'Insulated pipework and valves in a refinery piping rack',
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
			);

			foreach ( $salman_featured as $salman_p ) :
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

		<!-- wp:group {"className":"ae-section__footer","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-section__footer">
			<!-- wp:paragraph -->
			<p><a class="ae-section__link" href="/projects/">View full 28-project track record &rarr;</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
