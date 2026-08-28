<?php

function acf_add_block__carousel() {

    if( function_exists('acf_register_block_type') ) {
		acf_register_block_type(array(
            'name'              => 'carousel',
            'title'             => __('Carousel'),
            'description'       => __('Display a row of promo column CTAs.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/carousel.php',
            'category'          => 'voaac',
            'keywords'          => array('promo', 'columns', 'cta'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/carousel.jpg',
					],
				),
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__carousel');

function acf_add_field_group__carousel() {
	
	acf_add_local_field_group(array(
		'key' => 'group_carousel',
		'title' => 'Carousel',
		'fields' => array (
			array (
				'key' => 'field_carousel_heading',
				'label' => 'Heading',
				'name' => 'carousel_heading',
				'type' => 'text',
				'default_value' => 'Carousel'
            ),
			array(
				'key' => 'field_carousel_columns',
				'label' => 'Columns',
				'name' => 'carousel_columns',
				'type' => 'repeater',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array(
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'collapsed' => '',
				'layout' => 'block',
				'button_label' => '',
				'min' => 3,
				'sub_fields' => array(
					array (
						'key' => 'field_carousel_columns_background_type',
						'label' => 'Background Type',
						'name' => 'carousel_columns_background_type',
						'type' => 'select',
						'choices' => array(
							'image' => 'Image',
							'video' => 'Video'
						),
						'default_value' => 'image',
					),
					array (
						'key' => 'field_carousel_columns_background_image',
						'label' => 'Background Image',
						'name' => 'carousel_columns_background_image',
						'type' => 'image',
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_carousel_columns_background_type',
									'operator' => '==',
									'value' => 'image',
								),
							),
						),
					),
					array (
						'key' => 'field_carousel_columns_background_video',
						'label' => 'Background Video',
						'name' => 'carousel_columns_background_video',
						'type' => 'group',
						'sub_fields' => array(
							array (
								'key' => 'field_carousel_columns_background_video_file',
								'label' => 'Video File',
								'name' => 'carousel_columns_background_video_file',
								'type' => 'file',
							),
							array (
								'key' => 'field_carousel_columns_background_video_poster',
								'label' => 'Poster Image',
								'name' => 'carousel_columns_background_video_poster',
								'type' => 'image',
							),
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_carousel_columns_background_type',
									'operator' => '==',
									'value' => 'video',
								),
							),
						),
					),
					array (
						'key' => 'field_carousel_columns_background_alignment',
						'label' => 'Background Alignment',
						'name' => 'carousel_columns_background_alignment',
						'type' => 'group',
						'wrapper' => array (
							'width' => '50%',
							'class' => '',
							'id' => '',
						),
						'sub_fields' => array(
							array (
								'key' => 'field_carousel_columns_background_halign',
								'label' => 'Horizontal Alignment',
								'name' => 'carousel_columns_background_halign',
								'type' => 'radio',
								'choices' => array(
									'left' => 'Left',
									'center' => 'Center',
									'right' => 'Right'
								),
							),
							array (
								'key' => 'field_carousel_columns_background_valign',
								'label' => 'Vertical Alignment',
								'name' => 'carousel_columns_background_valign',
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
						'key' => 'field_carousel_columns_style_type',
						'label' => 'Style Type',
						'name' => 'carousel_columns_style_type',
						'type' => 'radio',
						'choices' => array(
							'solid' => 'Solid',
							'overlay' => 'Overlay',
						),
						'default_value' => 'overlay',
					),
					array (
						'key' => 'field_carousel_columns_overlay_height',
						'label' => 'Hero Overlay Height',
						'name' => 'carousel_columns_overlay_height',
						'type' => 'radio',
						'choices' => array(
							'overlay-25' => '25%',
							'overlay-50' => '50%',
							'overlay-75' => '75%',
							'overlay-100' => '100%',
						),
						'default_value' => 'overlay-50',
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_carousel_columns_style_type',
									'operator' => '==',
									'value' => 'overlay',
								),
							),
						),
					),
					array (
						'key' => 'field_carousel_columns_style_colour',
						'label' => 'Style Colour',
						'name' => 'carousel_columns_style_colour',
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
						'key' => 'field_carousel_columns_valign',
						'label' => 'Vertical Alignment',
						'name' => 'carousel_columns_valign',
						'type' => 'radio',
						'choices' => array(
							'cta-align-top' => 'Top',
							'cta-align-middle' => 'Middle',
							'cta-align-bottom' => 'Bottom'
						),
						'default_value' => 'cta-align-middle',
					),
					array (
						'key' => 'field_carousel_columns_halign',
						'label' => 'Horizontal Alignment',
						'name' => 'carousel_columns_halign',
						'type' => 'radio',
						'choices' => array(
							'cta-align-left' => 'Left',
							'cta-align-center' => 'Center',
							'cta-align-right' => 'Right'
						),
						'default_value' => 'cta-align-center',
					),
					array (
						'key' => 'field_carousel_columns_style',
						'label' => 'Style',
						'name' => 'carousel_columns_style',
						'type' => 'select',
						'choices' => array(
							'cta-style-transparent-dark' => 'Transparent Background / Dark Text',
							'cta-style-transparent-light' => 'Transparent Background / Light Text'
						),
					),
					array (
						'key' => 'field_carousel_columns_heading',
						'label' => 'Heading',
						'name' => 'carousel_columns_heading',
						'type' => 'text'
					),
					array (
						'key' => 'field_carousel_columns_text',
						'label' => 'Text',
						'name' => 'carousel_columns_text',
						'type' => 'textarea',
						'default_value' => 'Text',
					),
					array (
						'key' => 'field_carousel_columns_link',
						'label' => 'Link',
						'name' => 'carousel_columns_link',
						'type' => 'text',
						'default_value' => '/',
					),
					array (
						'key' => 'field_carousel_columns_link_text',
						'label' => 'Link Text',
						'name' => 'carousel_columns_link_text',
						'type' => 'text',
						'default_value' => 'Click Here',
					),
					array (
						'key' => 'field_carousel_columns_link_target',
						'label' => 'Link Target',
						'name' => 'carousel_columns_link_target',
						'type' => 'radio',
						'choices' => array(
							'_self' => 'Same Window / Tab',
							'_blank' => 'New Window / Tab'
						),
						'default_value' => '_self',
					),
				),
            ),
		),
		'location' => array (
			array (
				array (
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/carousel',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__carousel');