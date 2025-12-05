<?php
/**
 * Main template file.
 *
 * @package RinsrCustomTemplate
 */

get_header();
?>

<main id="primary" class="site-main" style="max-width: 960px; margin: 0 auto; padding: 2rem 1rem;">
	<h1 style="font-size: 2.25rem; margin-bottom: 1.5rem;">Rinsr Custom Template</h1>

	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid #e5e5e5;">
				<h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">
					<a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit;">
						<?php the_title(); ?>
					</a>
				</h2>
				<div class="entry-meta" style="font-size: 0.875rem; color: #666; margin-bottom: 0.75rem;">
					<?php echo get_the_date(); ?>
				</div>
				<div class="entry-summary">
					<?php the_excerpt(); ?>
				</div>
			</article>
		<?php endwhile; ?>

		<div class="pagination" style="display: flex; justify-content: space-between; gap: 1rem; margin-top: 2rem;">
			<div><?php next_posts_link( '&larr; Older posts' ); ?></div>
			<div><?php previous_posts_link( 'Newer posts &rarr;' ); ?></div>
		</div>
	<?php else : ?>
		<p>No posts found.</p>
	<?php endif; ?>
</main>

<?php
get_footer();


