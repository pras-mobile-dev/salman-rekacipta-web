<?php
/**
 * Title: Related services
 * Slug: salman-engineering/related-services
 * Categories: salman-engineering
 * Description: Three cross-links to complementary services. Used at the foot of a service page.
 * Keywords: services, related, cross-link, internal links
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section ae-reveal","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section ae-reveal">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:paragraph {"className":"ae-eyebrow"} -->
		<p class="ae-eyebrow">Related services</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"ae-section-title"} -->
		<h2 class="wp-block-heading ae-section-title">Complementary capabilities</h2>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"ae-card-grid","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-card-grid">

			<?php
			// Cross-links. Titles and URLs must match real service pages so the
			// internal linking actually helps SEO rather than pointing at 404s.
			//
			// Updated 2026-12-01: SIMS and Risk Assessment removed — neither
			// appears in the client's own company profile.
			$salman_related = array(
				array( 'title' => 'Speciality Study & Technical Assessment', 'url' => '/services/speciality-study/', 'text' => 'Reliability, Availability and Maintainability studies and process simulation to validate facility improvement options.' ),
				array( 'title' => 'Operation Support & Facility Modification', 'url' => '/services/operation-support/', 'text' => 'Engineering support for turnaround activities, red-marked up drawings and existing facility modification.' ),
				array( 'title' => 'Basic & Detailed Engineering Design', 'url' => '/services/detailed-engineering/', 'text' => 'Multi-discipline design packages covering onshore and offshore production and processing facilities.' ),
			);

			foreach ( $salman_related as $salman_r ) :
				?>
				<!-- wp:group {"className":"ae-card ae-card--link","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-card ae-card--link">
					<!-- wp:group {"className":"ae-card__body","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-card__body">
						<!-- wp:heading {"level":3,"className":"ae-card__title"} -->
						<h3 class="wp-block-heading ae-card__title"><?php echo esc_html( $salman_r['title'] ); ?></h3>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"className":"ae-card__text"} -->
						<p class="ae-card__text"><?php echo esc_html( $salman_r['text'] ); ?></p>
						<!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"ae-card__footer"} -->
						<p class="ae-card__footer"><a class="ae-card__link" href="<?php echo esc_url( $salman_r['url'] ); ?>">View service</a></p>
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
