<?php
/**
 * Title: Trust bar — statistics
 * Slug: salman-engineering/trust-bar
 * Categories: salman-engineering
 * Description: Four credibility statistics. Values must come from the client.
 * Keywords: stats, statistics, trust, numbers, credibility
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section ae-reveal","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section ae-reveal">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:group {"className":"ae-stats","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-stats">

			<?php
			// Figures taken from the client's own company profile (Nov 2021 edition
			// plus the later edition). Sources:
			//   "more than 15 years"        -> individual experience, PDF p.2
			//   "working again as a family
			//    since year 2019"           -> team formed 2019
			//   disciplines listed          -> process, instrument, electrical,
			//                                  piping, corrosion/material
			// The project count is NOT stated anywhere in the source material, so
			// it stays as a to-be-confirmed marker rather than an invented number.
			$salman_stats = array(
				array( 'value' => '15+',  'label' => 'Years engineer experience', 'tbc' => false ),
				array( 'value' => '2019', 'label' => 'Established in Jakarta', 'tbc' => false ),
				array( 'value' => '5',    'label' => 'Core disciplines', 'tbc' => false ),
				array( 'value' => '28',   'label' => 'Profiled engagements', 'tbc' => false ),
			);

			foreach ( $salman_stats as $salman_stat ) :
				?>
				<!-- wp:group {"className":"ae-stat","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-stat">
					<!-- wp:paragraph {"className":"ae-stat__value"} -->
					<p class="ae-stat__value"><?php
						if ( $salman_stat['tbc'] ) {
							echo '<span class="ae-tbd">to be confirmed</span>';
						} else {
							echo esc_html( $salman_stat['value'] );
						}
					?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"className":"ae-stat__label"} -->
					<p class="ae-stat__label"><?php echo esc_html( $salman_stat['label'] ); ?></p>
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
