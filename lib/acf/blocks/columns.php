<?php

function acf_add_block__columns() {

    if( function_exists('acf_register_block_type') ) {
		acf_register_block_type(array(
            'name'              => 'columns',
            'title'             => __('Columns'),
            'description'       => __('Display a row of promo column CTAs.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/columns.php',
            'category'          => 'voaac',
            'keywords'          => array('promo', 'columns', 'cta'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/columns.jpg',
					],
				),
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__columns');

function acf_add_field_group__columns() {
	
	acf_add_local_field_group(array(
		'key' => 'group_columns',
		'title' => 'Columns',
		'fields' => array (
			array (
				'key' => 'field_columns_heading',
				'label' => 'Heading',
				'name' => 'columns_heading',
				'type' => 'text'
            ),
			array (
				'key' => 'field_columns_column_number',
				'label' => 'Number of Columns',
				'name' => 'columns_column_number',
				'type' => 'radio',
				'choices' => array(
					'2' => '2',
					'3' => '3'
				),
			),
			array (
				'key' => 'field_columns_column_1',
				'label' => 'Column 1',
				'name' => 'columns_column_1',
				'type' => 'group',
				'sub_fields' => array(
					array (
						'key' => 'field_columns_column_1_background_type',
						'label' => 'Background Type',
						'name' => 'columns_column_1_background_type',
						'type' => 'select',
						'choices' => array(
							'image' => 'Image',
							'video' => 'Video'
						),
						'default_value' => 'image',
					),
					array (
						'key' => 'field_columns_column_1_background_image',
						'label' => 'Background Image',
						'name' => 'columns_column_1_background_image',
						'type' => 'image',
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_columns_column_1_background_type',
									'operator' => '==',
									'value' => 'image',
								),
							),
						),
					),
					array (
						'key' => 'field_columns_column_1_background_video',
						'label' => 'Background Video',
						'name' => 'columns_column_1_background_video',
						'type' => 'group',
						'sub_fields' => array(
							array (
								'key' => 'field_columns_column_1_background_video_file',
								'label' => 'Video File',
								'name' => 'columns_column_1_background_video_file',
								'type' => 'file',
							),
							array (
								'key' => 'field_columns_column_1_background_video_poster',
								'label' => 'Poster Image',
								'name' => 'columns_column_1_background_video_poster',
								'type' => 'image',
							),
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_columns_column_1_background_type',
									'operator' => '==',
									'value' => 'video',
								),
							),
						),
					),
					array (
						'key' => 'field_columns_column_1_background_alignment',
						'label' => 'Background Alignment',
						'name' => 'columns_column_1_background_alignment',
						'type' => 'group',
						'wrapper' => array (
							'width' => '50%',
							'class' => '',
							'id' => '',
						),
						'sub_fields' => array(
							array (
								'key' => 'field_columns_column_1_background_halign',
								'label' => 'Horizontal Alignment',
								'name' => 'columns_column_1_background_halign',
								'type' => 'radio',
								'choices' => array(
									'left' => 'Left',
									'center' => 'Center',
									'right' => 'Right'
								),
							),
							array (
								'key' => 'field_columns_column_1_background_valign',
								'label' => 'Vertical Alignment',
								'name' => 'columns_column_1_background_valign',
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
						'key' => 'field_columns_column_1_style_type',
						'label' => 'Style Type',
						'name' => 'columns_column_1_style_type',
						'type' => 'radio',
						'choices' => array(
							'solid' => 'Solid',
							'overlay' => 'Overlay',
						),
						'default_value' => 'overlay',
					),
					array (
						'key' => 'field_columns_column_1_overlay_height',
						'label' => 'Hero Overlay Height',
						'name' => 'columns_column_1_overlay_height',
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
									'field' => 'field_columns_column_1_style_type',
									'operator' => '==',
									'value' => 'overlay',
								),
							),
						),
					),
					array (
						'key' => 'field_columns_column_1_style_colour',
						'label' => 'Style Colour',
						'name' => 'columns_column_1_style_colour',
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
						'key' => 'field_columns_column_1_valign',
						'label' => 'Vertical Alignment',
						'name' => 'columns_column_1_valign',
						'type' => 'radio',
						'choices' => array(
							'cta-align-top' => 'Top',
							'cta-align-middle' => 'Middle',
							'cta-align-bottom' => 'Bottom'
						),
						'default_value' => 'cta-align-middle',
					),
					array (
						'key' => 'field_columns_column_1_halign',
						'label' => 'Horizontal Alignment',
						'name' => 'columns_column_1_halign',
						'type' => 'radio',
						'choices' => array(
							'cta-align-left' => 'Left',
							'cta-align-center' => 'Center',
							'cta-align-right' => 'Right'
						),
						'default_value' => 'cta-align-center',
					),
					array (
						'key' => 'field_columns_column_1_style',
						'label' => 'Style',
						'name' => 'columns_column_1_style',
						'type' => 'select',
						'choices' => array(
							'cta-style-transparent-dark' => 'Transparent Background / Dark Text',
							'cta-style-transparent-light' => 'Transparent Background / Light Text'
						),
					),
					array (
						'key' => 'field_columns_column_1_heading',
						'label' => 'Heading',
						'name' => 'columns_column_1_heading',
						'type' => 'text'
					),
					array (
						'key' => 'field_columns_column_1_text',
						'label' => 'Text',
						'name' => 'columns_column_1_text',
						'type' => 'textarea',
						'default_value' => 'Text',
					),
					array (
						'key' => 'field_columns_column_1_link',
						'label' => 'Link',
						'name' => 'columns_column_1_link',
						'type' => 'text',
						'default_value' => '/',
					),
					array (
						'key' => 'field_columns_column_1_link_text',
						'label' => 'Link Text',
						'name' => 'columns_column_1_link_text',
						'type' => 'text',
						'default_value' => 'Click Here',
					),
					array (
						'key' => 'field_columns_column_1_link_target',
						'label' => 'Link Target',
						'name' => 'columns_column_1_link_target',
						'type' => 'radio',
						'choices' => array(
							'_self' => 'Same Window / Tab',
							'_blank' => 'New Window / Tab'
						),
						'default_value' => '_self',
					),
				),
            ),
			array (
				'key' => 'field_columns_column_2',
				'label' => 'Column 2',
				'name' => 'columns_column_2',
				'type' => 'group',
				'sub_fields' => array(
					array (
						'key' => 'field_columns_column_2_background_type',
						'label' => 'Background Type',
						'name' => 'columns_column_2_background_type',
						'type' => 'select',
						'choices' => array(
							'image' => 'Image',
							'video' => 'Video'
						),
						'default_value' => 'image',
					),
					array (
						'key' => 'field_columns_column_2_background_image',
						'label' => 'Background Image',
						'name' => 'columns_column_2_background_image',
						'type' => 'image',
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_columns_column_2_background_type',
									'operator' => '==',
									'value' => 'image',
								),
							),
						),
					),
					array (
						'key' => 'field_columns_column_2_background_video',
						'label' => 'Background Video',
						'name' => 'columns_column_2_background_video',
						'type' => 'group',
						'sub_fields' => array(
							array (
								'key' => 'field_columns_column_2_background_video_file',
								'label' => 'Video File',
								'name' => 'columns_column_2_background_video_file',
								'type' => 'file',
							),
							array (
								'key' => 'field_columns_column_2_background_video_poster',
								'label' => 'Poster Image',
								'name' => 'columns_column_2_background_video_poster',
								'type' => 'image',
							),
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_columns_column_2_background_type',
									'operator' => '==',
									'value' => 'video',
								),
							),
						),
					),
					array (
						'key' => 'field_columns_column_2_background_alignment',
						'label' => 'Background Alignment',
						'name' => 'columns_column_2_background_alignment',
						'type' => 'group',
						'wrapper' => array (
							'width' => '50%',
							'class' => '',
							'id' => '',
						),
						'sub_fields' => array(
							array (
								'key' => 'field_columns_column_2_background_halign',
								'label' => 'Horizontal Alignment',
								'name' => 'columns_column_2_background_halign',
								'type' => 'radio',
								'choices' => array(
									'left' => 'Left',
									'center' => 'Center',
									'right' => 'Right'
								),
							),
							array (
								'key' => 'field_columns_column_2_background_valign',
								'label' => 'Vertical Alignment',
								'name' => 'columns_column_2_background_valign',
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
						'key' => 'field_columns_column_2_style_type',
						'label' => 'Style Type',
						'name' => 'columns_column_2_style_type',
						'type' => 'radio',
						'choices' => array(
							'solid' => 'Solid',
							'overlay' => 'Overlay',
						),
						'default_value' => 'overlay',
					),
					array (
						'key' => 'field_columns_column_2_overlay_height',
						'label' => 'Hero Overlay Height',
						'name' => 'columns_column_2_overlay_height',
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
									'field' => 'field_columns_column_2_style_type',
									'operator' => '==',
									'value' => 'overlay',
								),
							),
						),
					),
					array (
						'key' => 'field_columns_column_2_style_colour',
						'label' => 'Style Colour',
						'name' => 'columns_column_2_style_colour',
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
						'key' => 'field_columns_column_2_valign',
						'label' => 'Vertical Alignment',
						'name' => 'columns_column_2_valign',
						'type' => 'radio',
						'choices' => array(
							'cta-align-top' => 'Top',
							'cta-align-middle' => 'Middle',
							'cta-align-bottom' => 'Bottom'
						),
						'default_value' => 'cta-align-middle',
					),
					array (
						'key' => 'field_columns_column_2_halign',
						'label' => 'Horizontal Alignment',
						'name' => 'columns_column_2_halign',
						'type' => 'radio',
						'choices' => array(
							'cta-align-left' => 'Left',
							'cta-align-center' => 'Center',
							'cta-align-right' => 'Right'
						),
						'default_value' => 'cta-align-center',
					),
					array (
						'key' => 'field_columns_column_2_style',
						'label' => 'Style',
						'name' => 'columns_column_2_style',
						'type' => 'select',
						'choices' => array(
							'cta-style-transparent-dark' => 'Transparent Background / Dark Text',
							'cta-style-transparent-light' => 'Transparent Background / Light Text'
						),
					),
					array (
						'key' => 'field_columns_column_2_heading',
						'label' => 'Heading',
						'name' => 'columns_column_2_heading',
						'type' => 'text'
					),
					array (
						'key' => 'field_columns_column_2_text',
						'label' => 'Text',
						'name' => 'columns_column_2_text',
						'type' => 'textarea',
						'default_value' => 'Text',
					),
					array (
						'key' => 'field_columns_column_2_link',
						'label' => 'Link',
						'name' => 'columns_column_2_link',
						'type' => 'text',
						'default_value' => '/',
					),
					array (
						'key' => 'field_columns_column_2_link_text',
						'label' => 'Link Text',
						'name' => 'columns_column_2_link_text',
						'type' => 'text',
						'default_value' => 'Click Here',
					),
					array (
						'key' => 'field_columns_column_2_link_target',
						'label' => 'Link Target',
						'name' => 'columns_column_2_link_target',
						'type' => 'radio',
						'choices' => array(
							'_self' => 'Same Window / Tab',
							'_blank' => 'New Window / Tab'
						),
						'default_value' => '_self',
					),
				),
            ),
			array (
				'key' => 'field_columns_column_3',
				'label' => 'Column 3',
				'name' => 'columns_column_3',
				'type' => 'group',
				'sub_fields' => array(
					array (
						'key' => 'field_columns_column_3_background_type',
						'label' => 'Background Type',
						'name' => 'columns_column_3_background_type',
						'type' => 'select',
						'choices' => array(
							'image' => 'Image',
							'video' => 'Video'
						),
						'default_value' => 'image',
					),
					array (
						'key' => 'field_columns_column_3_background_image',
						'label' => 'Background Image',
						'name' => 'columns_column_3_background_image',
						'type' => 'image',
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_columns_column_3_background_type',
									'operator' => '==',
									'value' => 'image',
								),
							),
						),
					),
					array (
						'key' => 'field_columns_column_3_background_video',
						'label' => 'Background Video',
						'name' => 'columns_column_3_background_video',
						'type' => 'group',
						'sub_fields' => array(
							array (
								'key' => 'field_columns_column_3_background_video_file',
								'label' => 'Video File',
								'name' => 'columns_column_3_background_video_file',
								'type' => 'file',
							),
							array (
								'key' => 'field_columns_column_3_background_video_poster',
								'label' => 'Poster Image',
								'name' => 'columns_column_3_background_video_poster',
								'type' => 'image',
							),
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_columns_column_3_background_type',
									'operator' => '==',
									'value' => 'video',
								),
							),
						),
					),
					array (
						'key' => 'field_columns_column_3_background_alignment',
						'label' => 'Background Alignment',
						'name' => 'columns_column_3_background_alignment',
						'type' => 'group',
						'wrapper' => array (
							'width' => '50%',
							'class' => '',
							'id' => '',
						),
						'sub_fields' => array(
							array (
								'key' => 'field_columns_column_3_background_halign',
								'label' => 'Horizontal Alignment',
								'name' => 'columns_column_3_background_halign',
								'type' => 'radio',
								'choices' => array(
									'left' => 'Left',
									'center' => 'Center',
									'right' => 'Right'
								),
							),
							array (
								'key' => 'field_columns_column_3_background_valign',
								'label' => 'Vertical Alignment',
								'name' => 'columns_column_3_background_valign',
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
						'key' => 'field_columns_column_3_style_type',
						'label' => 'Style Type',
						'name' => 'columns_column_3_style_type',
						'type' => 'radio',
						'choices' => array(
							'solid' => 'Solid',
							'overlay' => 'Overlay',
						),
						'default_value' => 'overlay',
					),
					array (
						'key' => 'field_columns_column_3_overlay_height',
						'label' => 'Hero Overlay Height',
						'name' => 'columns_column_3_overlay_height',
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
									'field' => 'field_columns_column_3_style_type',
									'operator' => '==',
									'value' => 'overlay',
								),
							),
						),
					),
					array (
						'key' => 'field_columns_column_3_style_colour',
						'label' => 'Style Colour',
						'name' => 'columns_column_3_style_colour',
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
						'key' => 'field_columns_column_3_valign',
						'label' => 'Vertical Alignment',
						'name' => 'columns_column_3_valign',
						'type' => 'radio',
						'choices' => array(
							'cta-align-top' => 'Top',
							'cta-align-middle' => 'Middle',
							'cta-align-bottom' => 'Bottom'
						),
						'default_value' => 'cta-align-middle',
					),
					array (
						'key' => 'field_columns_column_3_halign',
						'label' => 'Horizontal Alignment',
						'name' => 'columns_column_3_halign',
						'type' => 'radio',
						'choices' => array(
							'cta-align-left' => 'Left',
							'cta-align-center' => 'Center',
							'cta-align-right' => 'Right'
						),
						'default_value' => 'cta-align-center',
					),
					array (
						'key' => 'field_columns_column_3_style',
						'label' => 'Style',
						'name' => 'columns_column_3_style',
						'type' => 'select',
						'choices' => array(
							'cta-style-transparent-dark' => 'Transparent Background / Dark Text',
							'cta-style-transparent-light' => 'Transparent Background / Light Text'
						),
					),
					array (
						'key' => 'field_columns_column_3_heading',
						'label' => 'Heading',
						'name' => 'columns_column_3_heading',
						'type' => 'text'
					),
					array (
						'key' => 'field_columns_column_3_text',
						'label' => 'Text',
						'name' => 'columns_column_3_text',
						'type' => 'textarea',
						'default_value' => 'Text',
					),
					array (
						'key' => 'field_columns_column_3_link',
						'label' => 'Link',
						'name' => 'columns_column_3_link',
						'type' => 'text',
						'default_value' => '/',
					),
					array (
						'key' => 'field_columns_column_3_link_text',
						'label' => 'Link Text',
						'name' => 'columns_column_3_link_text',
						'type' => 'text',
						'default_value' => 'Click Here',
					),
					array (
						'key' => 'field_columns_column_3_link_target',
						'label' => 'Link Target',
						'name' => 'columns_column_3_link_target',
						'type' => 'radio',
						'choices' => array(
							'_self' => 'Same Window / Tab',
							'_blank' => 'New Window / Tab'
						),
						'default_value' => '_self',
					),
				),
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_columns_column_number',
							'operator' => '==',
							'value' => '3',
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
					'value' => 'acf/columns',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__columns');