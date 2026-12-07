<?php
/**
 * Title: Site footer
 * Slug: salman-engineering/site-footer
 * Categories: salman-engineering
 * Description: Navy footer with company summary, navigation, contact details and legal line.
 * Keywords: footer, contact, navigation, legal
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"footer","className":"ae-footer","layout":{"type":"default"}} -->
<footer class="wp-block-group ae-footer">
	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">

		<!-- wp:columns {"className":"ae-footer__cols"} -->
		<div class="wp-block-columns ae-footer__cols">

			<!-- wp:column {"width":"40%"} -->
			<div class="wp-block-column" style="flex-basis:40%">
				<!-- wp:paragraph {"className":"ae-footer__brand"} -->
				<p class="ae-footer__brand">SALMAN Solusi Rekacipta</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"ae-footer__about"} -->
				<p class="ae-footer__about">PT. Salman Solusi Rekacipta &mdash; engineering design and consulting for oil &amp; gas, petrochemical, industrial plant, and residential complex sectors.</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"width":"30%"} -->
			<div class="wp-block-column" style="flex-basis:30%">
				<!-- wp:paragraph {"className":"ae-footer__heading"} -->
				<p class="ae-footer__heading">Navigation</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"ae-footer__links"} -->
				<p class="ae-footer__links">
					<a href="/company/">Company</a><br>
					<a href="/services/">Services</a><br>
					<a href="/projects/">Projects</a><br>
					<a href="/contact/">Contact</a>
				</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"width":"30%"} -->
			<div class="wp-block-column" style="flex-basis:30%">
				<!-- wp:paragraph {"className":"ae-footer__heading"} -->
				<p class="ae-footer__heading">Contact</p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph {"className":"ae-footer__links"} -->
				<p class="ae-footer__links">
					The CEO Building, 12th Floor<br>
					Jl. TB Simatupang Kav. 18C<br>
					Cilandak, Jakarta Selatan 12430<br>
					<a href="tel:+622122867088">+62 21 2286 7088</a><br>
					<a href="mailto:contact@salman-rekacipta.co.id">contact@salman-rekacipta.co.id</a>
				</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->

		</div>
		<!-- /wp:columns -->

		<!-- wp:group {"className":"ae-footer__legal","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-footer__legal">
			<!-- wp:paragraph -->
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> PT. Salman Solusi Rekacipta. All rights reserved.</p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p>Jakarta, Indonesia</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</footer>
<!-- /wp:group -->
