<?php
/**
 * Title: Certifications and registration
 * Slug: salman-engineering/certifications-list
 * Categories: salman-engineering
 * Description: Company registration and statutory documents, plus industry registrations.
 * Keywords: certifications, registration, legal, compliance, licences
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-section","layout":{"type":"default"}} -->
<section class="wp-block-group ae-section">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:paragraph {"className":"ae-eyebrow"} -->
		<p class="ae-eyebrow">Registration &amp; compliance</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"ae-section-title"} -->
		<h2 class="wp-block-heading ae-section-title">Company documentation</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"ae-section-lede"} -->
		<p class="ae-section-lede">Statutory registration and industry documents held by the company. Only items confirmed by the client are listed &mdash; nothing here is claimed on the company's behalf.</p>
		<!-- /wp:paragraph -->

		<?php
		// Only documents that actually appear in the client's company profile.
		// No ISO / ASME / API certification is listed, because none is
		// mentioned in the source material.
		$salman_docs = array(
			array( 'title' => 'Akta Pendirian Perusahaan', 'text' => 'Deed of Establishment No. 30 (13 Nov 2019, Notary Otty Hari Chandra Ubayani, SH) and Amendment Deed No. 22 (21 Jul 2022, Notary Ira Koesoemawati, S.H.).' ),
			array( 'title' => 'Nomor Induk Berusaha (NIB)', 'text' => 'NIB 9120119280124 (PMDN). Registered KBLI: 71102 (Engineering &amp; Technical Consulting), 71201, 71204, 72102, and 74909.' ),
			array( 'title' => 'SK KemHumHAM', 'text' => 'Ministry of Law &amp; Human Rights Decrees AHU-0061790.AH.01.01.TAHUN 2019 and AHU-0061826.AH.01.01.TAHUN 2022.' ),
			array( 'title' => 'Tax Registration (NPWP &amp; PKP)', 'text' => 'NPWP 93.524.389.9-016.000 and Taxable Entrepreneur Confirmation (PKP) No. S-1421PKP/WPJ.30/KP.0803/2019.' ),
			array( 'title' => 'Surat Izin Usaha (SIUP)', 'text' => 'Commercial business licence issued for PT. Salman Solusi Rekacipta under KBLI 71102.' ),
			array( 'title' => 'Izin Lokasi', 'text' => 'Location permit issued 2 December 2019.' ),
		);
		?>

		<!-- wp:group {"className":"ae-card-grid","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-card-grid">
			<?php foreach ( $salman_docs as $salman_doc ) : ?>
				<!-- wp:group {"className":"ae-card","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-card">
					<!-- wp:group {"className":"ae-card__body","layout":{"type":"default"}} -->
					<div class="wp-block-group ae-card__body">
						<!-- wp:heading {"level":3,"className":"ae-card__title"} -->
						<h3 class="wp-block-heading ae-card__title"><?php echo esc_html( $salman_doc['title'] ); ?></h3>
						<!-- /wp:heading -->
						<!-- wp:paragraph {"className":"ae-card__text"} -->
						<p class="ae-card__text"><?php echo esc_html( $salman_doc['text'] ); ?></p>
						<!-- /wp:paragraph -->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"ae-card-grid ae-card-grid--2","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"default"}} -->
		<div class="wp-block-group ae-card-grid ae-card-grid--2" style="margin-top:2.5rem">

			<!-- wp:group {"className":"ae-card","layout":{"type":"default"}} -->
			<div class="wp-block-group ae-card">
				<!-- wp:group {"className":"ae-card__band","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-card__band">
					<!-- wp:paragraph --><p>Industry registration</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"className":"ae-card__body","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-card__body">
					<!-- wp:heading {"level":3,"className":"ae-card__title"} -->
					<h3 class="wp-block-heading ae-card__title">SPDA &mdash; SKK Migas (38711/OPHIR INDONESIA/2020)</h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"className":"ae-card__text"} -->
					<p class="ae-card__text">Registered in the SKK Migas supplier and service company database for upstream oil and gas activities (via Ophir Energy Indonesia).</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:group {"className":"ae-card","layout":{"type":"default"}} -->
			<div class="wp-block-group ae-card">
				<!-- wp:group {"className":"ae-card__band","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-card__band">
					<!-- wp:paragraph --><p>Personnel certification</p><!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<!-- wp:group {"className":"ae-card__body","layout":{"type":"default"}} -->
				<div class="wp-block-group ae-card__body">
					<!-- wp:heading {"level":3,"className":"ae-card__title"} -->
					<h3 class="wp-block-heading ae-card__title">Certified TKDN Verification</h3>
					<!-- /wp:heading -->
					<!-- wp:paragraph {"className":"ae-card__text"} -->
					<p class="ae-card__text">Personnel certified in National Local Content (TKDN) assessment and verification.</p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
