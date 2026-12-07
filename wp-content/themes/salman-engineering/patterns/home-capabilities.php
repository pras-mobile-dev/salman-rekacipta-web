<?php
/**
 * Title: Home core capabilities
 * Slug: salman-engineering/home-capabilities
 * Categories: salman-engineering
 * Description: Four core engineering capability pillars in a balanced 2x2 grid for the homepage.
 * Keywords: capabilities, services, home, expertise
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section ae-section--subtle ae-reveal","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section ae-section--subtle ae-reveal">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:paragraph {"className":"ae-eyebrow"} -->
		<p class="ae-eyebrow">Capabilities</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"ae-section-title"} -->
		<h2 class="wp-block-heading ae-section-title">Engineering Services</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"ae-section-lede"} -->
		<p class="ae-section-lede">Four core practice areas covering the surface-facility lifecycle, from early viability screening to plant modification and commissioning.</p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"ae-card-grid ae-card-grid--2","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-card-grid ae-card-grid--2">

			<?php
			$salman_pillars = array(
				array(
					'n'     => '01',
					'group' => 'Front-End',
					'title' => 'Feasibility Study, Pre-FEED & FEED',
					'url'   => '/services/feasibility-study/',
					'text'  => 'Technical and commercial viability, concept selection, and FEED packages covering wellhead, flowlines, processing plants, metering stations, and export facilities.',
				),
				array(
					'n'     => '02',
					'group' => 'Design',
					'title' => 'Basic & Detailed Engineering Design',
					'url'   => '/services/detailed-engineering/',
					'text'  => 'Multi-discipline engineering deliverables across process, piping, instrument, electrical, and corrosion & material disciplines for onshore and offshore assets.',
				),
				array(
					'n'     => '03',
					'group' => 'Operations',
					'title' => 'Operation Support & Speciality Studies',
					'url'   => '/services/operation-support/',
					'text'  => 'Turnaround work packages, existing facility modifications, HYSYS process simulation, RAM reliability studies, and AACE-classified cost estimates.',
				),
				array(
					'n'     => '04',
					'group' => 'Execution',
					'title' => 'Field Engineering, Commissioning & Staffing',
					'url'   => '/services/commissioning/',
					'text'  => 'Integrated field execution planning, HSSE procedures, pre-commissioning check sheets, handover methodology, and specialist engineering secondment.',
				),
			);

			foreach ( $salman_pillars as $salman_p ) :
				?>
				<!-- wp:group {"className":"ae-card ae-card--link","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-card ae-card--link">
					<!-- wp:group {"className":"ae-card__band","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-card__band">
						<!-- wp:paragraph --><p>Area <?php echo esc_html( $salman_p['n'] ); ?></p><!-- /wp:paragraph -->
						<!-- wp:paragraph --><p><?php echo esc_html( $salman_p['group'] ); ?></p><!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
					<!-- wp:group {"className":"ae-card__body","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-card__body">
						<!-- wp:heading {"level":3,"className":"ae-card__title"} -->
						<h3 class="wp-block-heading ae-card__title"><?php echo esc_html( $salman_p['title'] ); ?></h3>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"className":"ae-card__text"} -->
						<p class="ae-card__text"><?php echo esc_html( $salman_p['text'] ); ?></p>
						<!-- /wp:paragraph -->
						<!-- wp:paragraph {"className":"ae-card__footer"} -->
						<p class="ae-card__footer"><a class="ae-card__link" href="<?php echo esc_url( $salman_p['url'] ); ?>">Explore capability</a></p>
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
			<p><a class="ae-section__link" href="/services/">View all 9 engineering services &rarr;</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
