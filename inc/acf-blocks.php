<?php

add_action( 'acf/init', function() {
	if ( function_exists( 'acf_register_block_type' ) ) {
		$blocks = array_filter(glob(get_stylesheet_directory() . '/template-parts/blocks/*'), 'is_dir');

		foreach ( $blocks as $block ) {
			$block_json = $block . '/block.json';
			if ( file_exists( $block_json ) ) {
				register_block_type( $block );
			}
		}
	}
} );


// Register Custom Block Category
add_filter( 'block_categories_all' , function( $categories ) {

	// Adding a new category.
	$categories[] = array(
		'slug'  => 'motj-blocks',
		'title' => __( 'MOTJ Blocks', 'motj' ), // Translators: MOTJ Blocks.
	);

	return $categories;
} );
