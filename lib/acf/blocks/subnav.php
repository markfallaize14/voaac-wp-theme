<?php

function acf_add_block__subnav() {

    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'subnav',
            'title'             => __('Subnav'),
            'description'       => __('Output a subnav menu block.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/subnav.php',
            'category'          => 'voaac',
            'keywords'          => array('subnav', 'navigation', 'nav'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/subnav.jpg',
					],
				),
			),
			'supports' 			=> array(
				'multiple' => false,
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__subnav');

function acf_add_field_group__subnav() {
	
	acf_add_local_field_group(array(
		'key' => 'group_subnav',
		'title' => 'Subnav',
		'fields' => array (
			array(
				'key' => 'field_subnav_nav_items',
				'label' => 'Nav Items',
				'name' => 'subnav_nav_items',
				'type' => 'repeater',
				'instructions' => '',
				'required' => 1,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'collapsed' => '',
				'layout' => 'block',
				'button_label' => 'Add Nav Item',
				'sub_fields' => array(
					array(
						'key' => 'field_subnav_nav_item',
						'label' => 'Nav Item',
						'name' => 'subnav_nav_item',
						'type' => 'link',
						'required' => 1,
					),
				),
			),
		),
		'location' => array (
			array (
				array (
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/subnav',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__subnav');