<?php
/**
 * Title: Home clients and partners
 * Slug: salman-engineering/home-clients
 * Categories: salman-engineering
 * Description: Auto-playing carousel with arrow controls showcasing all 18 client, partner, and facility owner logos.
 * Keywords: clients, partners, facility owners, logos, carousel, home
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section ae-section--subtle ae-reveal","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section ae-section--subtle ae-reveal">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:html -->
		<?php
		$salman_client_logos = array(
			array( 'file' => 'pertamina.png', 'alt' => 'Pertamina', 'w' => 400, 'h' => 109 ),
			array( 'file' => 'pertamina-mahakam.png', 'alt' => 'Pertamina Hulu Mahakam', 'w' => 499, 'h' => 151 ),
			array( 'file' => 'pertamina-hulu-energi.png', 'alt' => 'Pertamina Hulu Energi', 'w' => 2400, 'h' => 540 ),
			array( 'file' => 'medco.png', 'alt' => 'MedcoEnergi', 'w' => 599, 'h' => 113 ),
			array( 'file' => 'petrochina.png', 'alt' => 'PetroChina', 'w' => 221, 'h' => 232 ),
			array( 'file' => 'hcml.png', 'alt' => 'HCML — Husky-CNOOC Madura Limited', 'w' => 293, 'h' => 165 ),
			array( 'file' => 'ophir.png', 'alt' => 'Ophir Energy', 'w' => 363, 'h' => 197 ),
			array( 'file' => 'jadestone.svg', 'alt' => 'Jadestone Energy', 'w' => 270, 'h' => 66 ),
			array( 'file' => 'mubadala.png', 'alt' => 'Mubadala Energy', 'w' => 320, 'h' => 110 ),
			array( 'file' => 'bsp.png', 'alt' => 'PT. Bumi Siak Pusako', 'w' => 600, 'h' => 350 ),
			array( 'file' => 'three60.png', 'alt' => 'Three60 Energy', 'w' => 538, 'h' => 150 ),
			array( 'file' => 'singgar-mulia.png', 'alt' => 'PT. Singgar Mulia Engineering Consultants', 'w' => 666, 'h' => 165 ),
			array( 'file' => 'sena.png', 'alt' => 'SENA — PT Solusi Energy Nusantara', 'w' => 296, 'h' => 294 ),
			array( 'file' => 'biru.png', 'alt' => 'PT. Bina Rekacipta Utama (BIRU)', 'w' => 200, 'h' => 193 ),
			array( 'file' => 'dago-energi.png', 'alt' => 'PT. Dago Energi Nusantara', 'w' => 700, 'h' => 240 ),
			array( 'file' => 'tiga-inti-pilar.png', 'alt' => 'PT Tiga Inti Pilar Engineering Services Consultant', 'w' => 492, 'h' => 314 ),
			array( 'file' => 'metito.png', 'alt' => 'Metito', 'w' => 338, 'h' => 306 ),
			array( 'file' => 'altus.png', 'alt' => 'Altus Logistics Indonesia', 'w' => 320, 'h' => 300 ),
		);
		?>
		<div class="ae-clients-head">
			<div class="ae-clients-head__text">
				<p class="ae-eyebrow">Track Record</p>
				<h2 class="wp-block-heading ae-section-title">Our Clients &amp; Partners</h2>
			</div>
			<div class="ae-clients-nav" aria-label="Clients carousel controls">
				<button type="button" class="ae-clients-arrow" data-dir="prev" aria-label="Previous clients">&larr;</button>
				<button type="button" class="ae-clients-arrow" data-dir="next" aria-label="Next clients">&rarr;</button>
			</div>
		</div>

		<div class="ae-clients-carousel" data-ae-carousel>
			<div class="ae-clients-track">
				<?php foreach ( $salman_client_logos as $salman_item ) : ?>
					<div class="ae-client-tile">
						<img src="/wp-content/uploads/clients/<?php echo esc_attr( $salman_item['file'] ); ?>" alt="<?php echo esc_attr( $salman_item['alt'] ); ?>" width="<?php echo (int) $salman_item['w']; ?>" height="<?php echo (int) $salman_item['h']; ?>" loading="lazy" decoding="async">
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<!-- /wp:html -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
