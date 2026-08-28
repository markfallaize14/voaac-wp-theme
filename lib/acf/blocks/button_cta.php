<?php

function acf_add_block__button_cta() {

    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'button_cta',
            'title'             => __('Button CTA'),
            'description'       => __('Output a full width button CTA block.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/button_cta.php',
            'category'          => 'voaac',
            'keywords'          => array('button', 'cta'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/button-cta.jpg',
					],
				),
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__button_cta');

function acf_add_field_group__button_cta() {
	
	acf_add_local_field_group(array(
		'key' => 'group_button_cta',
		'title' => 'Button CTA',
		'fields' => array (
			array (
				'key' => 'field_button_cta_link',
				'label' => 'Link',
				'name' => 'button_cta_link',
				'type' => 'text',
				'default_value' => '/',
            ),
			array (
				'key' => 'field_button_cta_link_text',
				'label' => 'Link Text',
				'name' => 'button_cta_link_text',
				'type' => 'text',
				'default_value' => 'CTA',
            ),
			array (
				'key' => 'field_button_cta_link_target',
				'label' => 'Link Target',
				'name' => 'button_cta_link_target',
				'type' => 'radio',
				'choices' => array(
					'_self' => 'Same Window / Tab',
					'_blank' => 'New Window / Tab'
				),
				'default_value' => '_self',
            )
		),
		'location' => array (
			array (
				array (
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/button-cta',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__button_cta');