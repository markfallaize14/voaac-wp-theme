<?php

function acf_add_block__social_icons() {

    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'social_icons',
            'title'             => __('Social Icons'),
            'description'       => __('Output a social icons block.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/social_icons.php',
            'category'          => 'voaac',
            'keywords'          => array('social', 'icons'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/social-icons.jpg',
					],
				),
			),
			'supports' 			=> array(
				'multiple' => false,
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__social_icons');

function acf_add_field_group__social_icons() {
	
	acf_add_local_field_group(array(
		'key' => 'group_social_icons',
		'title' => 'Social Icons',
		'fields' => array (
			array (
				'key' => 'field_social_icons_icon_alignment',
				'label' => 'Align Icons',
				'name' => 'social_icons_icon_alignment',
				'type' => 'radio',
				'choices' => array(
					'left' => 'Left',
					'center' => 'Center',
					'right' => 'Right'
				),
				'default_value' => 'center',
			),
			array (
				'key' => 'field_social_icons_show_labels',
				'label' => 'Show Labels',
				'name' => 'social_icons_show_labels',
				'type' => 'radio',
				'choices' => array(
					'show' => 'Show',
					'hide' => 'Hide'
				),
				'default_value' => 'show',
			),
			array(
				'key' => 'field_social_icons_icon_items',
				'label' => 'Social Icon',
				'name' => 'social_icons_icon_items',
				'type' => 'repeater',
				'instructions' => '',
				'required' => 1,
				'conditional_logic' => 0,
				'min' => 1,
				'max' => 3,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'collapsed' => '',
				'layout' => 'block',
				'button_label' => 'Add Social Icon',
				'sub_fields' => array(
					array (
						'key' => 'field_social_icons_icon_type',
						'label' => 'Choose Icon',
						'name' => 'social_icons_icon_type',
						'type' => 'radio',
						'choices' => array(
							'facebook' => 'Facebook',
							'instagram' => 'Instagram',
							'twitter' => 'Twitter'
						),
					),
					array(
						'key' => 'field_social_icons_icon_link',
						'label' => 'URL',
						'name' => 'social_icons_icon_link',
						'type' => 'text',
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
					'value' => 'acf/social-icons',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__social_icons');