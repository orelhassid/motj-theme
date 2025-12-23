<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-12 bg-white rounded-lg shadow-md overflow-hidden' ); ?>>
	
<!--	--><?php //motj_theme_post_thumbnail(); ?>

	<div class="p-6">
		<header class="entry-header mb-4">
			<?php
			if ( is_singular() ) :
				the_title( '<h1 class="entry-title text-3xl lg:text-4xl font-bold text-gray-900 mb-4">', '</h1>' );
			else :
				the_title( '<h2 class="entry-title text-2xl lg:text-3xl font-bold text-gray-900 mb-4"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="no-underline hover:text-primary-600 transition-colors duration-200">', '</a></h2>' );
			endif;

			if ( 'post' === get_post_type() ) :
				?>
				<div class="entry-meta flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-4">
					<?php
//					motj_theme_posted_on();
//					motj_theme_posted_by();
					?>
				</div><!-- .entry-meta -->
			<?php endif; ?>
		</header><!-- .entry-header -->

		<div class="entry-content prose prose-lg max-w-none">
			<?php
			if ( is_singular() ) {
				the_content(
					sprintf(
						wp_kses(
							/* translators: %s: Name of current post. Only visible to screen readers */
							__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'motj-theme' ),
							array(
								'span' => array(
									'class' => array(),
								),
							)
						),
						wp_kses_post( get_the_title() )
					)
				);

				wp_link_pages(
					array(
						'before' => '<div class="page-links mt-6 p-4 bg-gray-50 rounded-lg">' . esc_html__( 'Pages:', 'motj-theme' ),
						'after'  => '</div>',
						'link_before' => '<span class="inline-block px-3 py-1 mx-1 bg-white border border-gray-300 rounded hover:bg-primary-50 hover:border-primary-300 transition-colors duration-200">',
						'link_after'  => '</span>',
					)
				);
			} else {
				the_excerpt();
			}
			?>
		</div><!-- .entry-content -->

		<?php if ( ! is_singular() ) : ?>
			<div class="entry-footer mt-6 pt-4 border-t border-gray-200">
				<a href="<?php echo esc_url( get_permalink() ); ?>" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium transition-colors duration-200">
					<?php esc_html_e( 'Read More', 'motj-theme' ); ?>
					<svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
					</svg>
				</a>
			</div><!-- .entry-footer -->
		<?php endif; ?>

		<?php if ( is_singular() ) : ?>
			<footer class="entry-footer mt-8 pt-6 border-t border-gray-200">
				<?php motj_theme_entry_footer(); ?>
			</footer><!-- .entry-footer -->
		<?php endif; ?>
	</div><!-- .p-6 -->

</article><!-- #post-<?php the_ID(); ?> -->

<?php
// Display post navigation on single posts
if ( is_singular( 'post' ) ) {
	motj_theme_posts_navigation();
}

// If comments are open or we have at least one comment, load up the comment template.
if ( is_singular() && ( comments_open() || get_comments_number() ) ) {
	?>
	<div class="comments-wrapper bg-white rounded-lg shadow-md p-6 mt-8">
		<?php comments_template(); ?>
	</div>
	<?php
}
?>