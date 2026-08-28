<?php

function acf_add_block__decorated_heading() {

    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'decorated_heading',
            'title'             => __('Decorated Heading'),
            'description'       => __('Output a decorated heading block.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/decorated_heading.php',
            'category'          => 'voaac',
            'keywords'          => array('heading','decorated'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/decorated-heading.jpg',
					],
				),
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__decorated_heading');

function acf_add_field_group__decorated_heading() {
	
	acf_add_local_field_group(array(
		'key' => 'group_decorated_heading',
		'title' => 'Heading',
		'fields' => array (
			array (
				'key' => 'field_decorated_heading_tag',
				'label' => 'Heading Tag',
				'name' => 'decorated_heading_tag',
				'type' => 'radio',
				'choices' => array(
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4'
				),
				'default_value' => 'h2',
			),
			array (
				'key' => 'field_decorated_heading_h1_type',
				'label' => 'H1 Type',
				'name' => 'decorated_heading_h1_type',
				'type' => 'radio',
				'choices' => array(
					'page_title' => 'Page Title',
					'custom' => 'Custom',
				),
				'default_value' => 'page_title',
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_decorated_heading_tag',
							'operator' => '==',
							'value' => 'h1',
						),
					),
				),
			),
			array (
				'key' => 'field_decorated_heading_h1_custom_text',
				'label' => 'H1 Custom Text',
				'name' => 'decorated_heading_h1_custom_text',
				'type' => 'text',
				'default_value' => 'Heading',
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_decorated_heading_h1_type',
							'operator' => '==',
							'value' => 'custom',
						),
					),
				),
			),
			array (
				'key' => 'field_decorated_heading_text',
				'label' => 'Heading Text',
				'name' => 'decorated_heading_text',
				'type' => 'text',
				'default_value' => 'Heading',
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_decorated_heading_tag',
							'operator' => '!=',
							'value' => 'h1',
						),
					),
				),
			),
		),
		'location' => array (
			array (
				array (
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/decorated-heading',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__decorated_heading');