<?php
/**
 * Custom Comments file
 *
 * @package MOTJ_Theme
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'motj_theme_comment' ) ) {
	/**
	 * Template for comments and pingbacks.
	 *
	 * @param object $comment Comment object.
	 * @param array  $args    Comment arguments.
	 * @param int    $depth   Comment depth.
	 */
	function motj_theme_comment( $comment, $args, $depth ) {
		$GLOBALS['comment'] = $comment;
		extract( $args, EXTR_SKIP );

		if ( 'div' === $tag ) {
			$tag       = 'div';
			$add_below = 'comment';
		} else {
			$tag       = 'li';
			$add_below = 'div-comment';
		}
		?>
		<<?php echo $tag; ?> <?php comment_class( empty( $args['has_children'] ) ? '' : 'parent' ); ?> id="comment-<?php comment_ID(); ?>">
		<?php if ( 'div' !== $tag ) : ?>
			<div id="div-comment-<?php comment_ID(); ?>" class="comment-body bg-gray-50 rounded-lg p-4 mb-4">
		<?php endif; ?>
		
		<div class="comment-author vcard flex items-start space-x-3">
			<?php if ( $args['avatar_size'] !== 0 ) : ?>
				<div class="flex-shrink-0">
					<?php echo get_avatar( $comment, $args['avatar_size'], '', '', array( 'class' => 'rounded-full' ) ); ?>
				</div>
			<?php endif; ?>
			
			<div class="flex-1 min-w-0">
				<div class="text-sm">
					<span class="font-medium text-gray-900">
						<?php printf( __( '%s', 'motj-theme' ), get_comment_author_link() ); ?>
					</span>
				</div>
				
				<div class="mt-1 text-sm text-gray-500">
					<time datetime="<?php comment_time( 'c' ); ?>">
						<?php
						/* translators: 1: date, 2: time */
						printf( __( '%1$s at %2$s', 'motj-theme' ), get_comment_date(), get_comment_time() );
						?>
					</time>
					<?php edit_comment_link( __( '(Edit)', 'motj-theme' ), '  ', '' ); ?>
				</div>
				
				<?php if ( $comment->comment_approved === '0' ) : ?>
					<div class="comment-awaiting-moderation mt-2 p-2 bg-yellow-100 border border-yellow-300 rounded text-sm text-yellow-800">
						<?php _e( 'Your comment is awaiting moderation.', 'motj-theme' ); ?>
					</div>
				<?php endif; ?>
				
				<div class="comment-content mt-3 text-gray-700">
					<?php comment_text(); ?>
				</div>
				
				<div class="reply mt-3">
					<?php
					comment_reply_link(
						array_merge(
							$args,
							array(
								'add_below' => $add_below,
								'depth'     => $depth,
								'max_depth' => $args['max_depth'],
								'class'     => 'text-sm text-primary-600 hover:text-primary-700 font-medium',
							)
						)
					);
					?>
				</div>
			</div>
		</div>
		
		<?php if ( 'div' !== $tag ) : ?>
			</div>
		<?php endif; ?>
		<?php
	}
}