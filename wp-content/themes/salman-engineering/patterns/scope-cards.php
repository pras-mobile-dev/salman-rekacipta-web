<?php
/**
 * Title: Scope of work — six cards
 * Slug: salman-engineering/scope-cards
 * Categories: salman-engineering
 * Description: Six numbered work-package cards in a three-column grid.
 * Keywords: scope, cards, services, deliverables, grid
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section ae-section--subtle ae-reveal","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section ae-section--subtle ae-reveal">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:paragraph {"className":"ae-eyebrow"} -->
		<p class="ae-eyebrow">Scope of work</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"ae-section-title"} -->
		<h2 class="wp-block-heading ae-section-title">What we deliver</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"ae-section-lede"} -->
		<p class="ae-section-lede">Six work packages covering the full delivery cycle.</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"ae-card-grid","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-card-grid">

			<?php
			// Six identical cards. Kept as a loop so the markup cannot drift
			// between cards, and so adding a seventh later is a one-line change.
			$salman_scope_titles = array(
				'Design Basis & Data Review',
				'Technical Screening & Analysis',
				'Multidisciplinary Engineering',
				'Safety & Reliability Review',
				'Cost & Schedule Input',
				'Deliverable Package Issue',
			);

			foreach ( $salman_scope_titles as $salman_i => $salman_title ) :
				$salman_num = str_pad( (string) ( $salman_i + 1 ), 2, '0', STR_PAD_LEFT );
				?>
				<!-- wp:group {"className":"ae-card","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-card">
					<!-- wp:group {"className":"ae-card__band","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-card__band">
						<!-- wp:paragraph -->
						<p>Scope <?php echo esc_html( $salman_num ); ?></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->

					<!-- wp:group {"className":"ae-card__body","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-card__body">
						<!-- wp:heading {"level":3,"className":"ae-card__title"} -->
						<h3 class="wp-block-heading ae-card__title"><?php echo esc_html( $salman_title ); ?></h3>
						<!-- /wp:heading -->

						<!-- wp:paragraph {"className":"ae-card__text"} -->
						<p class="ae-card__text">Tailored engineering deliverable aligned with facility requirements and project stage.</p>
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
