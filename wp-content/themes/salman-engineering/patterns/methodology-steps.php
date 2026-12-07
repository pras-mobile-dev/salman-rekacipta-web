<?php
/**
 * Title: Methodology — four steps
 * Slug: salman-engineering/methodology-steps
 * Categories: salman-engineering
 * Description: Four numbered stages in a horizontal strip.
 * Keywords: methodology, process, steps, stages
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section ae-reveal","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section ae-reveal">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:paragraph {"className":"ae-eyebrow"} -->
		<p class="ae-eyebrow">Methodology</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"ae-section-title"} -->
		<h2 class="wp-block-heading ae-section-title">How the work is executed</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"ae-section-lede"} -->
		<p class="ae-section-lede">Four stages, from initial data gathering through to follow-up monitoring.</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"ae-steps","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-steps">

			<?php
			// Generic delivery stages, not service-specific. "Risk Assessment" was
			// replaced with "Concept & Options Screening" because the former read
			// as a productised service the client does not offer.
			$salman_stages = array(
				array( 'title' => 'Data Gathering', 'text' => 'Collect field characteristics, fluid data, as-built drawings, and operating records.' ),
				array( 'title' => 'Concept &amp; Options Screening', 'text' => 'Evaluate technical alternatives against facility constraints and project objectives.' ),
				array( 'title' => 'Engineering Evaluation', 'text' => 'Execute multidisciplinary calculations, simulations, and design deliverables.' ),
				array( 'title' => 'Delivery &amp; Handover', 'text' => 'Issue verified packages, work methodologies, and follow-on execution support.' ),
			);

			foreach ( $salman_stages as $salman_i => $salman_stage ) :
				$salman_num = str_pad( (string) ( $salman_i + 1 ), 2, '0', STR_PAD_LEFT );
				?>
				<!-- wp:group {"className":"ae-step","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-step">
					<!-- wp:paragraph {"className":"ae-step__num"} -->
					<p class="ae-step__num"><?php echo esc_html( $salman_num ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"className":"ae-step__label"} -->
					<p class="ae-step__label">Stage <?php echo esc_html( $salman_num ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:heading {"level":3,"className":"ae-step__title"} -->
					<h3 class="wp-block-heading ae-step__title"><?php echo $salman_stage['title']; ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"className":"ae-step__text"} -->
					<p class="ae-step__text"><?php echo $salman_stage['text']; ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			<?php endforeach; ?>

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
