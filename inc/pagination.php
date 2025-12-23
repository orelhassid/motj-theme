<?php
/**
 * Custom pagination for this theme
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'motj_theme_pagination' ) ) {
	/**
	 * Display navigation to next/previous set of posts when applicable.
	 *
	 * @param string $nav_id The ID for the nav element.
	 */
	function motj_theme_pagination( $nav_id = 'posts-navigation' ) {
		// Don't print empty markup if there's only one page.
		if ( $GLOBALS['wp_query']->max_num_pages < 2 ) {
			return;
		}

		$paged        = get_query_var( 'paged' ) ? intval( get_query_var( 'paged' ) ) : 1;
		$pagenum_link = html_entity_decode( get_pagenum_link() );
		$query_args   = array();
		$url_parts    = explode( '?', $pagenum_link );

		if ( isset( $url_parts[1] ) ) {
			wp_parse_str( $url_parts[1], $query_args );
		}

		$pagenum_link = remove_query_arg( array_keys( $query_args ), $pagenum_link );
		$pagenum_link = trailingslashit( $pagenum_link ) . '%_%';

		$format  = $GLOBALS['wp_rewrite']->using_index_permalinks() && ! strpos( $pagenum_link, 'index.php' ) ? 'index.php/' : '';
		$format .= $GLOBALS['wp_rewrite']->using_permalinks() ? user_trailingslashit( 'page/%#%', 'paged' ) : '?paged=%#%';

		// Set up paginated links.
		$links = paginate_links(
			array(
				'base'      => $pagenum_link,
				'format'    => $format,
				'total'     => $GLOBALS['wp_query']->max_num_pages,
				'current'   => $paged,
				'mid_size'  => 1,
				'add_args'  => array_map( 'urlencode', $query_args ),
				'prev_text' => __( '&larr; Previous', 'motj-theme' ),
				'next_text' => __( 'Next &rarr;', 'motj-theme' ),
				'type'      => 'array',
			)
		);

		if ( $links ) :
			?>
			<nav id="<?php echo esc_attr( $nav_id ); ?>" class="pagination-wrapper" role="navigation" aria-label="<?php esc_attr_e( 'Posts navigation', 'motj-theme' ); ?>">
				<div class="container mx-auto px-4">
					<div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6">
						<div class="flex flex-1 justify-between sm:hidden">
							<?php
							$prev_link = get_previous_posts_link( __( 'Previous', 'motj-theme' ) );
							$next_link = get_next_posts_link( __( 'Next', 'motj-theme' ) );
							?>
							<?php if ( $prev_link ) : ?>
								<div class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
									<?php echo $prev_link; ?>
								</div>
							<?php endif; ?>
							<?php if ( $next_link ) : ?>
								<div class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
									<?php echo $next_link; ?>
								</div>
							<?php endif; ?>
						</div>
						<div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
							<div>
								<p class="text-sm text-gray-700">
									<?php
									printf(
										/* translators: 1: current page number, 2: total number of pages */
										__( 'Page %1$s of %2$s', 'motj-theme' ),
										'<span class="font-medium">' . $paged . '</span>',
										'<span class="font-medium">' . $GLOBALS['wp_query']->max_num_pages . '</span>'
									);
									?>
								</p>
							</div>
							<div>
								<nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
									<?php
									foreach ( $links as $link ) {
										$link = str_replace( 'page-numbers', 'relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0', $link );
										$link = str_replace( 'current', 'relative z-10 inline-flex items-center bg-primary-600 px-4 py-2 text-sm font-semibold text-white focus:z-20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600', $link );
										$link = str_replace( 'prev', 'relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0', $link );
										$link = str_replace( 'next', 'relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0', $link );
										echo $link;
									}
									?>
								</nav>
							</div>
						</div>
					</div>
				</div>
			</nav>
			<?php
		endif;
	}
}

if ( ! function_exists( 'motj_theme_posts_navigation' ) ) {
	/**
	 * Display navigation to next/previous post when applicable.
	 */
	function motj_theme_posts_navigation() {
		$prev_post = get_previous_post();
		$next_post = get_next_post();

		if ( ! $prev_post && ! $next_post ) {
			return;
		}
		?>
		<nav class="post-navigation container mx-auto px-4 py-8" role="navigation" aria-label="<?php esc_attr_e( 'Post navigation', 'motj-theme' ); ?>">
			<div class="flex justify-between items-center border-t border-gray-200 pt-8">
				<?php if ( $prev_post ) : ?>
					<div class="flex-1 min-w-0">
						<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="group flex items-center text-sm font-medium text-gray-500 hover:text-gray-700">
							<svg class="mr-2 h-5 w-5 text-gray-400 group-hover:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
								<path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd"/>
							</svg>
							<span class="truncate"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
						</a>
					</div>
				<?php endif; ?>

				<?php if ( $next_post ) : ?>
					<div class="flex-1 min-w-0 text-right">
						<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="group flex items-center justify-end text-sm font-medium text-gray-500 hover:text-gray-700">
							<span class="truncate"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
							<svg class="ml-2 h-5 w-5 text-gray-400 group-hover:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
								<path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
							</svg>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</nav>
		<?php
	}
}