<?php

function acf_add_block__hero() {

    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'hero',
            'title'             => __('Hero'),
            'description'       => __('Output a full width hero image with a left, center or right aligned call to action.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/hero.php',
            'category'          => 'voaac',
            'keywords'          => array('cta', 'hero'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/hero.jpg',
					],
				),
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__hero');

function acf_add_field_group__hero() {
	
	acf_add_local_field_group(array(
		'key' => 'group_hero',
		'title' => 'Hero',
		'fields' => array (
			array (
				'key' => 'field_hero_background_type',
				'label' => 'Background Type',
				'name' => 'hero_background_type',
				'type' => 'select',
				'choices' => array(
					'image' => 'Image',
					'video' => 'Video'
				),
				'default_value' => 'image',
            ),
			array (
				'key' => 'field_hero_background_image',
				'label' => 'Desktop Background Image',
				'name' => 'hero_background_image',
				'type' => 'image',
				'instructions' => 'Recommended: 1920x1080px',
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_hero_background_type',
							'operator' => '==',
							'value' => 'image',
						),
					),
				),
            ),
			array (
				'key' => 'field_hero_mobile_background_image',
				'label' => 'Mobile Background Image',
				'name' => 'hero_mobile_background_image',
				'type' => 'image',
				'instructions' => 'Recommended: 1000x1000px',
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_hero_background_type',
							'operator' => '==',
							'value' => 'image',
						),
					),
				),
            ),
			array (
				'key' => 'field_hero_background_video',
				'label' => 'Desktop Background Video',
				'name' => 'hero_background_video',
				'type' => 'group',
				'instructions' => 'Recommended: 1920x1080px',
				'sub_fields' => array(
					array (
						'key' => 'field_hero_background_video_file',
						'label' => 'Video File',
						'name' => 'hero_background_video_file',
						'type' => 'file',
					),
					array (
						'key' => 'field_hero_background_video_poster',
						'label' => 'Poster Image',
						'name' => 'hero_background_video_poster',
						'type' => 'image',
					),
				),
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_hero_background_type',
							'operator' => '==',
							'value' => 'video',
						),
					),
				),
            ),
			array (
				'key' => 'field_hero_mobile_background_video',
				'label' => 'Mobile Background Video',
				'name' => 'hero_mobile_background_video',
				'type' => 'group',
				'instructions' => 'Recommended: 1000x1000px',
				'sub_fields' => array(
					array (
						'key' => 'field_hero_mobile_background_video_file',
						'label' => 'Video File',
						'name' => 'hero_mobile_background_video_file',
						'type' => 'file',
					),
					array (
						'key' => 'field_hero_mobile_background_video_poster',
						'label' => 'Poster Image',
						'name' => 'hero_mobile_background_video_poster',
						'type' => 'image',
					),
				),
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_hero_background_type',
							'operator' => '==',
							'value' => 'video',
						),
					),
				),
            ),
			array (
				'key' => 'field_hero_background_alignment',
				'label' => 'Background Alignment',
				'name' => 'hero_background_alignment',
				'type' => 'group',
				'wrapper' => array (
					'width' => '50%',
					'class' => '',
					'id' => '',
				),
				'sub_fields' => array(
					array (
						'key' => 'field_hero_background_halign',
						'label' => 'Horizontal Alignment',
						'name' => 'hero_background_halign',
						'type' => 'radio',
						'choices' => array(
							'left' => 'Left',
							'center' => 'Center',
							'right' => 'Right'
						),
					),
					array (
						'key' => 'field_hero_background_valign',
						'label' => 'Vertical Alignment',
						'name' => 'hero_background_valign',
						'type' => 'radio',
						'choices' => array(
							'top' => 'Top',
							'center' => 'Middle',
							'bottom' => 'Bottom'
						),
					),
				),
			),
			array (
				'key' => 'field_hero_height',
				'label' => 'Hero Height',
				'name' => 'hero_height',
				'type' => 'radio',
				'choices' => array(
					'default' => 'Default',
					'height-50' => '50%',
					'height-75' => '75%',
					'height-100' => '100%',
				),
				'default_value' => 'default',
            ),
			array (
				'key' => 'field_hero_valign',
				'label' => 'Vertical Alignment',
				'name' => 'hero_valign',
				'type' => 'radio',
				'choices' => array(
					'cta-align-top' => 'Top',
					'cta-align-middle' => 'Middle',
					'cta-align-bottom' => 'Bottom'
				),
				'default_value' => 'cta-align-middle',
            ),
			array (
				'key' => 'field_hero_halign',
				'label' => 'Horizontal Alignment',
				'name' => 'hero_halign',
				'type' => 'radio',
				'choices' => array(
					'cta-align-left' => 'Left',
					'cta-align-center' => 'Center',
					'cta-align-right' => 'Right'
				),
				'default_value' => 'cta-align-center',
            ),
			array (
				'key' => 'field_hero_style',
				'label' => 'Overlay Style',
				'name' => 'hero_style',
				'type' => 'radio',
				'choices' => array(
					'cta-style-transparent-dark' => 'Dark Text',
					'cta-style-transparent-light' => 'Light Text'
				),
            ),
			array (
				'key' => 'field_hero_overlay',
				'label' => 'Overlay Background',
				'name' => 'hero_overlay',
				'type' => 'radio',
				'choices' => array(
					'none' => 'None',
					'colour001' => 'Brand Colour 1',
					'colour002' => 'Brand Colour 2',
					'colour003' => 'Brand Colour 3',
					'colour004' => 'Brand Colour 4',
					'colour005' => 'Brand Colour 5',
				),
				'default_value' => 'none',
            ),
			array (
				'key' => 'field_hero_overlay_height',
				'label' => 'Hero Overlay Height',
				'name' => 'hero_overlay_height',
				'type' => 'radio',
				'choices' => array(
					'overlay-25' => '25%',
					'overlay-50' => '50%',
					'overlay-75' => '75%',
					'overlay-100' => '100%',
				),
				'default_value' => 'overlay-50',
            ),
			array (
				'key' => 'field_hero_image',
				'label' => 'Image',
				'name' => 'hero_image',
				'type' => 'image',
            ),
			array (
				'key' => 'field_hero_image_desktop_size',
				'label' => 'Image Desktop Size',
				'name' => 'hero_image_desktop_size',
				'type' => 'radio',
				'choices' => array(
					'small' => 'Small',
					'medium' => 'Medium',
					'large' => 'Large',
				),
				'default_value' => 'medium',
            ),
			array (
				'key' => 'field_hero_image_mobile_size',
				'label' => 'Image Mobile Size',
				'name' => 'hero_image_mobile_size',
				'type' => 'radio',
				'choices' => array(
					'small' => 'Small',
					'medium' => 'Medium',
					'large' => 'Large',
				),
				'default_value' => 'medium',
            ),
			array (
				'key' => 'field_hero_heading_type',
				'label' => 'Heading Type',
				'name' => 'hero_heading_type',
				'type' => 'radio',
				'choices' => array(
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
				),
				'default_value' => 'h2',
            ),
			array (
				'key' => 'field_hero_heading_h1_type',
				'label' => 'H1 Type',
				'name' => 'hero_heading_h1_type',
				'type' => 'radio',
				'choices' => array(
					'page_title' => 'Page Title',
					'custom' => 'Custom',
				),
				'default_value' => 'page_title',
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_hero_heading_type',
							'operator' => '==',
							'value' => 'h1',
						),
					),
				),
			),
			array (
				'key' => 'field_hero_heading_h1_custom_text',
				'label' => 'H1 Custom Text',
				'name' => 'hero_heading_h1_custom_text',
				'type' => 'text',
				'default_value' => 'Heading',
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_hero_heading_h1_type',
							'operator' => '==',
							'value' => 'custom',
						),
					),
				),
			),
			array (
				'key' => 'field_hero_heading',
				'label' => 'Heading',
				'name' => 'hero_heading',
				'type' => 'text',
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_hero_heading_type',
							'operator' => '!=',
							'value' => 'h1',
						),
					),
				),
				'default_value' => 'Heading',
            ),
			array (
				'key' => 'field_hero_text',
				'label' => 'Text',
				'name' => 'hero_text',
				'type' => 'textarea',
				'default_value' => 'Text',
            ),
			array (
				'key' => 'field_hero_link',
				'label' => 'Link',
				'name' => 'hero_link',
				'type' => 'text',
				'default_value' => '/',
            ),
			array (
				'key' => 'field_hero_link_text',
				'label' => 'Link Text',
				'name' => 'hero_link_text',
				'type' => 'text',
				'default_value' => 'Click Here',
            ),
			array (
				'key' => 'field_hero_link_target',
				'label' => 'Link Target',
				'name' => 'hero_link_target',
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
					'value' => 'acf/hero',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__hero');