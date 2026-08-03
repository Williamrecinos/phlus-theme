<?php /** Site footer. @package Phlus */ ?>
<footer class="site-footer">
	<div class="container">
		<div class="site-footer__top">
			<a class="brand brand--light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="brand__mark" aria-hidden="true"><span></span><span></span></span>
				<span class="brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ?: 'Phlus' ); ?></span>
			</a>
			<p><?php esc_html_e( 'Building thoughtful companies for modern work.', 'phlus' ); ?></p>
		</div>
		<div class="site-footer__bottom">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'Phlus' ); ?>.</p>
			<div class="site-footer__links"><a href="#company"><?php esc_html_e( 'Company', 'phlus' ); ?></a><a href="#leadership"><?php esc_html_e( 'Leadership', 'phlus' ); ?></a><a href="https://ptospace.com/" target="_blank" rel="noopener noreferrer">PTOspace ↗</a></div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
