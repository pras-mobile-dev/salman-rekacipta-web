<?php
/**
 * Title: Interior hero with breadcrumb
 * Slug: salman-engineering/interior-hero
 * Categories: salman-engineering
 * Description: Compact navy hero for interior pages, with a breadcrumb above the title.
 * Keywords: hero, breadcrumb, service, header
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"lock":{"remove":true,"move":true},"tagName":"section","className":"ae-interior-hero","layout":{"type":"default"}} -->
<section class="wp-block-group ae-interior-hero">
	<!-- wp:html -->
	<div class="ae-hero__scrim"></div>
	<!-- /wp:html -->

	<!-- wp:group {"className":"ae-container","layout":{"type":"default"}} -->
	<div class="wp-block-group ae-container">
		<!-- wp:group {"className":"ae-interior-hero__inner","layout":{"type":"default"}} -->
		<div class="wp-block-group ae-interior-hero__inner">

			<!-- wp:paragraph {"className":"ae-breadcrumb"} -->
			<p class="ae-breadcrumb">
				<a href="/">Home</a>
				<span class="ae-breadcrumb__sep">/</span>
				<span class="ae-breadcrumb__parent"><a href="/services/">Services</a></span>
				<span class="ae-breadcrumb__sep">/</span>
				<span class="ae-breadcrumb__current">Service name</span>
			</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"ae-eyebrow"} -->
			<p class="ae-eyebrow">Engineering Service</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"className":"ae-interior-hero__title"} -->
			<h1 class="wp-block-heading ae-interior-hero__title">Service title goes here</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"ae-interior-hero__lede"} -->
			<p class="ae-interior-hero__lede">One or two sentences describing what this service delivers and for whom. Replace this with the client's own wording.</p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
