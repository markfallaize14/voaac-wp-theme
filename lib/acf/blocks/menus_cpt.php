<?php

function acf_add_block__menus_cpt() {

    if( function_exists('acf_register_block_type') ) {
		acf_register_block_type(array(
            'name'              => 'menus_cpt',
            'title'             => __('Menus'),
            'description'       => __('Display food and drink menus.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/menus_cpt.php',
            'category'          => 'voaac',
            'keywords'          => array('menus', 'food', 'drink'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/menus-cpt.jpg',
					],
				),
			),
            'supports' 			=> array(
				'multiple' => false,
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__menus_cpt');

function acf_add_field_group__menus_cpt() {
	
	acf_add_local_field_group(array(
		'key' => 'group_menus_cpt',
		'title' => 'Menus',
		'fields' => array (
            array(
                'key' => 'field_menus_cpt_choose_menus',
                'label' => 'Choose Menus',
                'name' => 'menus_cpt_choose_menus',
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
                    0 => 'menus',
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
					'value' => 'acf/menus-cpt',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__menus_cpt');