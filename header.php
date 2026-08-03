<?php /** Site header. @package Phlus */ ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/favicon.svg' ); ?>" type="image/svg+xml">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'phlus' ); ?></a>
<header class="site-header" data-site-header>
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> home">
			<span class="brand__mark" aria-hidden="true"><span></span><span></span></span>
			<span class="brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Phlus' ); ?></span>
		</a>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" data-nav-toggle>
			<span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'phlus' ); ?></span>
			<span></span><span></span>
		</button>
		<nav id="primary-navigation" class="primary-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'phlus' ); ?>" data-primary-nav>
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'primary-nav__list', 'fallback_cb' => false ) ); ?>
			<?php else : ?>
				<ul class="primary-nav__list">
					<li><a href="<?php echo esc_url( home_url( '/#company' ) ); ?>"><?php esc_html_e( 'Company', 'phlus' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#ptospace' ) ); ?>"><?php esc_html_e( 'PTOspace', 'phlus' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#leadership' ) ); ?>"><?php esc_html_e( 'Leadership', 'phlus' ); ?></a></li>
				</ul>
			<?php endif; ?>
			<a class="button button--small button--dark" href="https://ptospace.com/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Explore PTOspace', 'phlus' ); ?><span aria-hidden="true">↗</span></a>
		</nav>
	</div>
</header>
