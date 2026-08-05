<?php
/** Front-page landing experience. @package Phlus */
$asset = static function ( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
};
$leaders = array(
	array( 'image' => 'images/william.png', 'name' => 'William Recinos', 'role' => __( 'Chairman of the Board', 'phlus' ) ),
	array( 'image' => 'images/alexander.png', 'name' => 'Alexander Newman', 'role' => __( 'Board Member', 'phlus' ) ),
	array( 'image' => 'images/thor.png', 'name' => 'Thor E. Ford', 'role' => __( 'Board Member', 'phlus' ) ),
);
get_header();
?>
<main id="main" class="site-main">
	<section class="hero" aria-labelledby="hero-title">
		<div class="hero__media" aria-hidden="true">
			<video autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( $asset( 'images/hero_4.png' ) ); ?>" data-hero-video>
				<source src="<?php echo esc_url( $asset( 'videos/video_4.mp4' ) ); ?>" type="video/mp4">
			</video>
		</div>
		<div class="hero__veil"></div>
		<div class="container hero__content">
			<p class="eyebrow eyebrow--light reveal">Phlus / Parent company of PTOspace</p>
			<h1 id="hero-title" class="reveal reveal--delay-1"><?php esc_html_e( 'Better work starts with better systems.', 'phlus' ); ?></h1>
			<p class="hero__lede reveal reveal--delay-2"><?php esc_html_e( 'We build focused technology companies that turn complicated workplace processes into calm, human experiences.', 'phlus' ); ?></p>
			<div class="hero__actions reveal reveal--delay-3">
				<a class="button button--light" href="#ptospace"><?php esc_html_e( 'Meet PTOspace', 'phlus' ); ?><span aria-hidden="true">↓</span></a>
				<a class="text-link text-link--light" href="#company"><?php esc_html_e( 'Our point of view', 'phlus' ); ?></a>
			</div>
		</div>
		<button class="media-control" type="button" aria-label="<?php esc_attr_e( 'Pause background video', 'phlus' ); ?>" data-video-toggle><span class="media-control__pause" aria-hidden="true"></span></button>
	</section>

	<section id="company" class="manifesto section section--cream">
		<div class="container manifesto__grid">
			<div><p class="eyebrow">01 / Why Phlus</p></div>
			<div>
				<h2 class="display-title" data-reveal><?php esc_html_e( 'The tools people rely on every day should feel remarkably simple.', 'phlus' ); ?></h2>
				<div class="manifesto__copy" data-reveal>
					<p><?php esc_html_e( 'Phlus exists to create and support companies that remove friction from work. We combine clear strategy, durable technology, and considered design to solve ordinary problems exceptionally well.', 'phlus' ); ?></p>
					<p><?php esc_html_e( 'Our first company, PTOspace, is rethinking how teams manage time away—because a healthier relationship with work begins with making room for life.', 'phlus' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<section id="ptospace" class="product section">
		<div class="container">
			<div class="section-heading" data-reveal>
				<div><p class="eyebrow">02 / Our company</p><h2>PTOspace</h2></div>
				<p><?php esc_html_e( 'Time off, thoughtfully organized.', 'phlus' ); ?></p>
			</div>
			<div class="product-stage">
				<div class="product-stage__copy" data-reveal>
					<img class="product-logo" src="<?php echo esc_url( $asset( 'images/ptospace.png' ) ); ?>" alt="" width="84" height="84" loading="lazy">
					<h3><?php esc_html_e( 'Leave management that gives everyone clarity.', 'phlus' ); ?></h3>
					<p><?php esc_html_e( 'PTOspace brings requests, balances, calendars, and team visibility together in one beautiful place—so people spend less time administering time off and more time taking it.', 'phlus' ); ?></p>
					<a class="button button--dark" href="https://ptospace.com/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Visit PTOspace', 'phlus' ); ?><span aria-hidden="true">↗</span></a>
				</div>
				<div class="product-stage__visual" data-reveal>
					<div class="product-stage__glow"></div>
					<img src="<?php echo esc_url( $asset( 'images/ptospace-preview.png' ) ); ?>" alt="<?php esc_attr_e( 'PTOspace leave management dashboard', 'phlus' ); ?>" width="1260" height="2736" loading="lazy" decoding="async">
				</div>
			</div>
		</div>
	</section>

	<section class="principles section section--ink">
		<div class="container">
			<div class="section-heading section-heading--light" data-reveal><div><p class="eyebrow eyebrow--light">03 / How we build</p><h2><?php esc_html_e( 'Principles with staying power.', 'phlus' ); ?></h2></div></div>
			<div class="principles__grid">
				<article class="principle" data-reveal><span>01</span><h3><?php esc_html_e( 'Start with the human problem.', 'phlus' ); ?></h3><p><?php esc_html_e( 'Technology matters when it gives people time, confidence, and control.', 'phlus' ); ?></p></article>
				<article class="principle" data-reveal><span>02</span><h3><?php esc_html_e( 'Make complexity disappear.', 'phlus' ); ?></h3><p><?php esc_html_e( 'We do the hard work underneath so the experience above feels effortless.', 'phlus' ); ?></p></article>
				<article class="principle" data-reveal><span>03</span><h3><?php esc_html_e( 'Build for the long view.', 'phlus' ); ?></h3><p><?php esc_html_e( 'Durable companies earn trust through focus, craft, and continuous care.', 'phlus' ); ?></p></article>
			</div>
		</div>
	</section>

	<section class="story section section--cream">
		<div class="container story__grid">
			<div class="story__image" data-reveal><img src="<?php echo esc_url( $asset( 'images/hero_0.png' ) ); ?>" alt="<?php esc_attr_e( 'Colleagues collaborating around a table', 'phlus' ); ?>" width="1280" height="854" loading="lazy" decoding="async"></div>
			<div class="story__copy" data-reveal><p class="eyebrow">04 / Our ambition</p><h2><?php esc_html_e( 'A small company with a clear horizon.', 'phlus' ); ?></h2><p><?php esc_html_e( 'We believe focused teams can create outsized change. Phlus provides the direction and foundation for ideas that deserve to become enduring businesses.', 'phlus' ); ?></p><a class="text-link" href="#leadership"><?php esc_html_e( 'Meet our leadership', 'phlus' ); ?><span aria-hidden="true">↓</span></a></div>
		</div>
	</section>

	<section id="leadership" class="leadership section">
		<div class="container">
			<div class="section-heading" data-reveal><div><p class="eyebrow">05 / Governance</p><h2><?php esc_html_e( 'Board of directors', 'phlus' ); ?></h2></div><p><?php esc_html_e( 'Experience and perspective guiding what comes next.', 'phlus' ); ?></p></div>
			<div class="leadership__grid">
				<?php foreach ( $leaders as $leader ) : ?>
					<article class="leader" data-reveal>
						<div class="leader__portrait"><img src="<?php echo esc_url( $asset( $leader['image'] ) ); ?>" alt="<?php echo esc_attr( $leader['name'] ); ?>" width="300" height="300" loading="lazy" decoding="async"></div>
						<h3><?php echo esc_html( $leader['name'] ); ?></h3><p><?php echo esc_html( $leader['role'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="closing">
		<div class="closing__media"><img src="<?php echo esc_url( $asset( 'images/hero_4.png' ) ); ?>" alt="" width="1620" height="1080" loading="lazy"></div>
		<div class="closing__veil"></div>
		<div class="container closing__content" data-reveal><p class="eyebrow eyebrow--light">Work, improved</p><h2><?php esc_html_e( 'See what we’re building.', 'phlus' ); ?></h2><a class="button button--light" href="https://ptospace.com/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Explore PTOspace', 'phlus' ); ?><span aria-hidden="true">↗</span></a></div>
	</section>
</main>
<?php get_footer(); ?>
