<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>

<section class="no-results not-found bg-white rounded-lg shadow-md p-8 text-center">
	<header class="page-header mb-6">
		<h1 class="page-title text-3xl lg:text-4xl font-bold text-gray-900 mb-4">
			<?php esc_html_e( 'Nothing here', 'motj-theme' ); ?>
		</h1>
	</header><!-- .page-header -->

	<div class="page-content prose prose-lg max-w-none mx-auto">
		<?php
		if ( is_home() && current_user_can( 'publish_posts' ) ) :

			printf(
				'<p class="text-gray-600 mb-6">' . wp_kses(
					/* translators: 1: link to WP admin new post page. */
					__( 'Ready to publish your first post? <a href="%1$s" class="text-primary-600 hover:text-primary-700 font-medium">Get started here</a>.', 'motj-theme' ),
					array(
						'a' => array(
							'href'  => array(),
							'class' => array(),
						),
					)
				) . '</p>',
				esc_url( admin_url( 'post-new.php' ) )
			);

		elseif ( is_search() ) :
			?>

			<p class="text-gray-600 mb-6">
				<?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'motj-theme' ); ?>
			</p>

			<div class="search-form-wrapper max-w-md mx-auto">
				<?php get_search_form(); ?>
			</div>

			<?php
		else :
			?>

			<p class="text-gray-600 mb-6">
				<?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'motj-theme' ); ?>
			</p>

			<div class="search-form-wrapper max-w-md mx-auto">
				<?php get_search_form(); ?>
			</div>

			<?php
		endif;
		?>

		<!-- Additional helpful links -->
		<div class="helpful-links mt-8 pt-6 border-t border-gray-200">
			<h3 class="text-lg font-semibold text-gray-900 mb-4">
				<?php esc_html_e( 'You might want to try:', 'motj-theme' ); ?>
			</h3>
			
			<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
				<div class="helpful-link">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200 no-underline">
						<svg class="w-5 h-5 text-primary-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
						</svg>
						<div>
							<div class="font-medium text-gray-900"><?php esc_html_e( 'Go to Homepage', 'motj-theme' ); ?></div>
							<div class="text-sm text-gray-600"><?php esc_html_e( 'Start from the beginning', 'motj-theme' ); ?></div>
						</div>
					</a>
				</div>

				<?php if ( has_nav_menu( 'primary' ) ) : ?>
					<div class="helpful-link">
						<a href="#" onclick="document.querySelector('.main-navigation').scrollIntoView(); return false;" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200 no-underline">
							<svg class="w-5 h-5 text-primary-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
							</svg>
							<div>
								<div class="font-medium text-gray-900"><?php esc_html_e( 'Browse Menu', 'motj-theme' ); ?></div>
								<div class="text-sm text-gray-600"><?php esc_html_e( 'Explore our navigation', 'motj-theme' ); ?></div>
							</div>
						</a>
					</div>
				<?php endif; ?>

				<?php
				// Get recent posts
				$recent_posts = wp_get_recent_posts( array( 'numberposts' => 1 ) );
				if ( ! empty( $recent_posts ) ) :
					$recent_post = $recent_posts[0];
					?>
					<div class="helpful-link">
						<a href="<?php echo esc_url( get_permalink( $recent_post['ID'] ) ); ?>" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200 no-underline">
							<svg class="w-5 h-5 text-primary-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
							</svg>
							<div>
								<div class="font-medium text-gray-900"><?php esc_html_e( 'Latest Post', 'motj-theme' ); ?></div>
								<div class="text-sm text-gray-600"><?php echo esc_html( wp_trim_words( $recent_post['post_title'], 6 ) ); ?></div>
							</div>
						</a>
					</div>
				<?php endif; ?>

				<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
					<div class="helpful-link">
						<a href="#secondary" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200 no-underline">
							<svg class="w-5 h-5 text-primary-600 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
							</svg>
							<div>
								<div class="font-medium text-gray-900"><?php esc_html_e( 'Check Sidebar', 'motj-theme' ); ?></div>
								<div class="text-sm text-gray-600"><?php esc_html_e( 'Additional resources', 'motj-theme' ); ?></div>
							</div>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div><!-- .helpful-links -->

	</div><!-- .page-content -->
</section><!-- .no-results -->