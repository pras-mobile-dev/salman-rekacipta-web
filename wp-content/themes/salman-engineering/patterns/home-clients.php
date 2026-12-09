<?php
/**
 * Title: Home clients and partners
 * Slug: salman-engineering/home-clients
 * Categories: salman-engineering
 * Description: Text list of client, partner, and facility owner names without logos.
 * Keywords: clients, partners, facility owners, home
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section ae-section--subtle ae-reveal","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section ae-section--subtle ae-reveal">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:html -->
		<?php
		$salman_client_groups = array(
			array(
				'tag'   => '01 / National & PSCs',
				'count' => '6 Operators',
				'title' => 'National &amp; PSC Operators',
				'items' => array(
					'Pertamina',
					'Pertamina Hulu Mahakam',
					'Pertamina Hulu Energi',
					'MedcoEnergi',
					'PetroChina',
					'PT. Bumi Siak Pusako',
				),
			),
			array(
				'tag'   => '02 / Regional & Utilities',
				'count' => '6 Companies',
				'title' => 'Energy, Water &amp; Logistics',
				'items' => array(
					'HCML — Husky-CNOOC Madura Limited',
					'Ophir Energy',
					'Jadestone Energy',
					'Mubadala Energy',
					'Metito',
					'Altus Logistics Indonesia',
				),
			),
			array(
				'tag'   => '03 / Partners',
				'count' => '6 Firms',
				'title' => 'Engineering &amp; Consulting Partners',
				'items' => array(
					'Three60 Energy',
					'PT. Singgar Mulia Engineering Consultants',
					'SENA — PT Solusi Energy Nusantara',
					'PT. Bina Rekacipta Utama (BIRU)',
					'PT. Dago Energi Nusantara',
					'PT Tiga Inti Pilar Engineering Services Consultant',
				),
			),
		);
		?>
		<div class="ae-clients-head">
			<div class="ae-clients-head__text">
				<p class="ae-eyebrow">Track Record</p>
				<h2 class="wp-block-heading ae-section-title">Our Clients &amp; Partners</h2>
			</div>
		</div>

		<div class="ae-card-grid">
			<?php foreach ( $salman_client_groups as $salman_group ) : ?>
				<div class="ae-card">
					<div class="ae-card__band">
						<span><?php echo esc_html( $salman_group['tag'] ); ?></span>
						<span><?php echo esc_html( $salman_group['count'] ); ?></span>
					</div>
					<div class="ae-card__body">
						<h3 class="ae-card__title"><?php echo $salman_group['title']; ?></h3>
						<ul class="ae-card__list">
							<?php foreach ( $salman_group['items'] as $salman_item ) : ?>
								<li><?php echo esc_html( $salman_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<!-- /wp:html -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
