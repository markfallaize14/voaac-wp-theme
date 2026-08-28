<?php

function acf_add_block__blog_posts() {

    if( function_exists('acf_register_block_type') ) {
		acf_register_block_type(array(
            'name'              => 'blog_posts',
            'title'             => __('Posts'),
            'description'       => __('Display a grid of blog posts.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/blog_posts.php',
            'category'          => 'voaac',
            'keywords'          => array('blog', 'posts', 'news'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/blog-posts.jpg',
					],
				),
			),
            'supports' 			=> array(
				'multiple' => false,
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__blog_posts');

function acf_add_field_group__blog_posts() {
	
	acf_add_local_field_group(array(
		'key' => 'group_blog_posts',
		'title' => 'Blog Posts',
		'fields' => array (
            array(
                'key' => 'field_blog_posts_choose_posts',
                'label' => 'Choose posts',
                'name' => 'blog_posts_choose_posts',
                'type' => 'relationship',
                'instructions' => '',
                'required' => 1,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'return_format' => 'object',
                'post_type' => array(
                    0 => 'post',
                ),
                'taxonomy' => array(
                ),
                'filters' => array(
                    0 => 'search',
                ),
                'max' => '',
                'min' => 0,
                'elements' => array(
                    0 => 'post_type',
                ),
            ),
		),
		'location' => array (
			array (
				array (
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/blog-posts',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__blog_posts');