<?php
/** Fallback template. @package Phlus */
get_header();
?>
<main id="main" class="site-main prose-shell">
	<div class="container container--narrow">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class(); ?>>
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<h1><?php esc_html_e( 'Nothing found', 'phlus' ); ?></h1>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>
