<?php
// https://developer.wordpress.org/block-editor/reference-guides/core-blocks/

// Create custom block category for ACF blocks & put it first in the editor
function add_custom_block_category($categories) {
    return array_merge(
        array(
            array(
                'slug' => 'voaac',
                'title' => __('VOAAC Blocks', 'voaac'),
            ),
        ),
        $categories
    );
}
add_filter('block_categories', 'add_custom_block_category', 10, 2);

// Add wrapper elements to WP core blocks
function wrap_core_wp_blocks($block_content, $block) {
	$core_blocks = array(
		'core/heading',
		'core/paragraph',
		'core/quote',
		'contact-form-7/contact-form-selector',
		'core/media-text',
		'sbi/sbi-feed-block'
	);

	if (in_array($block['blockName'], $core_blocks)) {
		$content  = '<div class="section-content">';
		$content .= '<div class="container">';
		$content .= '<div class="row">';
		$content .= '<div class="col ' . str_replace('/','-',$block['blockName']) . '">';
		$content .= $block_content;
		$content .= '</div>';
		$content .= '</div>';
		$content .= '</div>';
		$content .= '</div>';

        return $content;
    }

    return $block_content;
}
add_filter('render_block', 'wrap_core_wp_blocks', 10, 2);

// Console log all gutenberg blocks on the site
// Use this to show block names if you need to add a new block to wrap_core_wp_blocks()
// Comment / uncomment add_action to use
function console_log_wp_blocks() {
	$args = [
		'numberposts'   => -1,
		'post_type'     => ['post','page','venues','menus','events']
	];
	$get_posts = get_posts($args);
	$site_blocks = [];

	foreach($get_posts as $post){
		if (has_blocks($post->post_content)) {
			$blocks = parse_blocks($post->post_content);

			foreach($blocks as $block) {
				if(!in_array($block['blockName'], $site_blocks)) $site_blocks[] = $block['blockName'];
			}
		}
	}

	$js = json_encode($site_blocks);

	echo '<script>console.log(' . $js . ');</script>';
}
//add_action('wp_loaded', 'console_log_wp_blocks');