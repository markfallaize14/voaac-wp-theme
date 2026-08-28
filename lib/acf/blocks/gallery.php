<?php

function acf_add_block__gallery() {

    if( function_exists('acf_register_block_type') ) {
		acf_register_block_type(array(
            'name'              => 'gallery',
            'title'             => __('Gallery'),
            'description'       => __('Display a gallery of images.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/gallery.php',
            'category'          => 'voaac',
            'keywords'          => array('gallery', 'images', 'photos'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/gallery.jpg',
					],
				),
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__gallery');

function acf_add_field_group__gallery() {
	
	acf_add_local_field_group(array(
		'key' => 'group_gallery',
		'title' => 'Gallery',
		'fields' => array (
			array (
				'key' => 'field_gallery_heading',
				'label' => 'Heading',
				'name' => 'gallery_heading',
				'type' => 'text',
				'default_value' => 'Gallery'
            ),
			array (
				'key' => 'field_gallery_column_number',
				'label' => 'Number of Columns',
				'name' => 'gallery_column_number',
				'type' => 'radio',
				'choices' => array(
					'2' => '2',
					'3' => '3'
				),
			),
			array (
				'key' => 'field_gallery_column_1',
				'label' => 'Column 1',
				'name' => 'gallery_column_1',
				'type' => 'group',
				'sub_fields' => array(
					array (
						'key' => 'field_gallery_column_1_image_number',
						'label' => 'Number of Images',
						'name' => 'gallery_column_1_image_number',
						'type' => 'radio',
						'choices' => array(
							'1' => '1',
							'2' => '2'
						),
					),
					array (
						'key' => 'field_gallery_column_1_image_layout',
						'label' => 'Image Layout',
						'name' => 'gallery_column_1_image_layout',
						'type' => 'radio',
						'choices' => array(
							'equal-height' => 'Equal Height',
							'top-60-bottom-40' => 'Top 60% / Bottom 40%',
							'top-40-bottom-60' => 'Top 40% / Bottom 60%'
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_gallery_column_1_image_number',
									'operator' => '==',
									'value' => '2',
								),
							),
						),
					),
					array (
						'key' => 'field_gallery_column_1_image_1',
						'label' => 'Image 1',
						'name' => 'gallery_column_1_image_1',
						'type' => 'group',
						'sub_fields' => array(
							array(
								'key' => 'field_gallery_column_1_image_1_image',
								'label' => 'Image',
								'name' => 'gallery_column_1_image_1_image',
								'type' => 'image',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
							),
							array (
								'key' => 'field_gallery_column_1_image_1_alignment',
								'label' => 'Alignment',
								'name' => 'gallery_column_1_image_1_alignment',
								'type' => 'group',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
								'sub_fields' => array(
									array (
										'key' => 'field_gallery_column_1_image_1_halign',
										'label' => 'Horizontal Alignment',
										'name' => 'gallery_column_1_image_1_halign',
										'type' => 'radio',
										'choices' => array(
											'left' => 'Left',
											'center' => 'Center',
											'right' => 'Right'
										),
									),
									array (
										'key' => 'field_gallery_column_1_image_1_valign',
										'label' => 'Vertical Alignment',
										'name' => 'gallery_column_1_image_1_valign',
										'type' => 'radio',
										'choices' => array(
											'top' => 'Top',
											'center' => 'Middle',
											'bottom' => 'Bottom'
										),
									),
								),
							),
						),
					),
					array (
						'key' => 'field_gallery_column_1_image_2',
						'label' => 'Image 2',
						'name' => 'gallery_column_1_image_2',
						'type' => 'group',
						'sub_fields' => array(
							array(
								'key' => 'field_gallery_column_1_image_2_image',
								'label' => 'Image',
								'name' => 'gallery_column_1_image_2_image',
								'type' => 'image',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
							),
							array (
								'key' => 'field_gallery_column_1_image_2_alignment',
								'label' => 'Alignment',
								'name' => 'gallery_column_1_image_2_alignment',
								'type' => 'group',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
								'sub_fields' => array(
									array (
										'key' => 'field_gallery_column_1_image_2_halign',
										'label' => 'Horizontal Alignment',
										'name' => 'gallery_column_1_image_2_halign',
										'type' => 'radio',
										'choices' => array(
											'left' => 'Left',
											'center' => 'Center',
											'right' => 'Right'
										),
									),
									array (
										'key' => 'field_gallery_column_1_image_2_valign',
										'label' => 'Vertical Alignment',
										'name' => 'gallery_column_1_image_2_valign',
										'type' => 'radio',
										'choices' => array(
											'top' => 'Top',
											'center' => 'Middle',
											'bottom' => 'Bottom'
										),
									),
								),
							),
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_gallery_column_1_image_number',
									'operator' => '==',
									'value' => '2',
								),
							),
						),
					),
				),
            ),
			array (
				'key' => 'field_gallery_column_2',
				'label' => 'Column 2',
				'name' => 'gallery_column_2',
				'type' => 'group',
				'sub_fields' => array(
					array (
						'key' => 'field_gallery_column_2_image_number',
						'label' => 'Number of Images',
						'name' => 'gallery_column_2_image_number',
						'type' => 'radio',
						'choices' => array(
							'1' => '1',
							'2' => '2'
						),
					),
					array (
						'key' => 'field_gallery_column_2_image_layout',
						'label' => 'Image Layout',
						'name' => 'gallery_column_2_image_layout',
						'type' => 'radio',
						'choices' => array(
							'equal-height' => 'Equal Height',
							'top-60-bottom-40' => 'Top 60% / Bottom 40%',
							'top-40-bottom-60' => 'Top 40% / Bottom 60%'
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_gallery_column_2_image_number',
									'operator' => '==',
									'value' => '2',
								),
							),
						),
					),
					array (
						'key' => 'field_gallery_column_2_image_1',
						'label' => 'Image 1',
						'name' => 'gallery_column_2_image_1',
						'type' => 'group',
						'sub_fields' => array(
							array(
								'key' => 'field_gallery_column_2_image_1_image',
								'label' => 'Image',
								'name' => 'gallery_column_2_image_1_image',
								'type' => 'image',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
							),
							array (
								'key' => 'field_gallery_column_2_image_1_alignment',
								'label' => 'Alignment',
								'name' => 'gallery_column_2_image_1_alignment',
								'type' => 'group',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
								'sub_fields' => array(
									array (
										'key' => 'field_gallery_column_2_image_1_halign',
										'label' => 'Horizontal Alignment',
										'name' => 'gallery_column_2_image_1_halign',
										'type' => 'radio',
										'choices' => array(
											'left' => 'Left',
											'center' => 'Center',
											'right' => 'Right'
										),
									),
									array (
										'key' => 'field_gallery_column_2_image_1_valign',
										'label' => 'Vertical Alignment',
										'name' => 'gallery_column_2_image_1_valign',
										'type' => 'radio',
										'choices' => array(
											'top' => 'Top',
											'center' => 'Middle',
											'bottom' => 'Bottom'
										),
									),
								),
							),
						),
					),
					array (
						'key' => 'field_gallery_column_2_image_2',
						'label' => 'Image 2',
						'name' => 'gallery_column_2_image_2',
						'type' => 'group',
						'sub_fields' => array(
							array(
								'key' => 'field_gallery_column_2_image_2_image',
								'label' => 'Image',
								'name' => 'gallery_column_2_image_2_image',
								'type' => 'image',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
							),
							array (
								'key' => 'field_gallery_column_2_image_2_alignment',
								'label' => 'Alignment',
								'name' => 'gallery_column_2_image_2_alignment',
								'type' => 'group',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
								'sub_fields' => array(
									array (
										'key' => 'field_gallery_column_2_image_2_halign',
										'label' => 'Horizontal Alignment',
										'name' => 'gallery_column_2_image_2_halign',
										'type' => 'radio',
										'choices' => array(
											'left' => 'Left',
											'center' => 'Center',
											'right' => 'Right'
										),
									),
									array (
										'key' => 'field_gallery_column_2_image_2_valign',
										'label' => 'Vertical Alignment',
										'name' => 'gallery_column_2_image_2_valign',
										'type' => 'radio',
										'choices' => array(
											'top' => 'Top',
											'center' => 'Middle',
											'bottom' => 'Bottom'
										),
									),
								),
							),
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_gallery_column_2_image_number',
									'operator' => '==',
									'value' => '2',
								),
							),
						),
					),
				),
            ),
			array (
				'key' => 'field_gallery_column_3',
				'label' => 'Column 1',
				'name' => 'gallery_column_3',
				'type' => 'group',
				'sub_fields' => array(
					array (
						'key' => 'field_gallery_column_3_image_number',
						'label' => 'Number of Images',
						'name' => 'gallery_column_3_image_number',
						'type' => 'radio',
						'choices' => array(
							'1' => '1',
							'2' => '2'
						),
					),
					array (
						'key' => 'field_gallery_column_3_image_layout',
						'label' => 'Image Layout',
						'name' => 'gallery_column_3_image_layout',
						'type' => 'radio',
						'choices' => array(
							'equal-height' => 'Equal Height',
							'top-60-bottom-40' => 'Top 60% / Bottom 40%',
							'top-40-bottom-60' => 'Top 40% / Bottom 60%'
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_gallery_column_3_image_number',
									'operator' => '==',
									'value' => '2',
								),
							),
						),
					),
					array (
						'key' => 'field_gallery_column_3_image_1',
						'label' => 'Image 1',
						'name' => 'gallery_column_3_image_1',
						'type' => 'group',
						'sub_fields' => array(
							array(
								'key' => 'field_gallery_column_3_image_1_image',
								'label' => 'Image',
								'name' => 'gallery_column_3_image_1_image',
								'type' => 'image',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
							),
							array (
								'key' => 'field_gallery_column_3_image_1_alignment',
								'label' => 'Alignment',
								'name' => 'gallery_column_3_image_1_alignment',
								'type' => 'group',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
								'sub_fields' => array(
									array (
										'key' => 'field_gallery_column_3_image_1_halign',
										'label' => 'Horizontal Alignment',
										'name' => 'gallery_column_3_image_1_halign',
										'type' => 'radio',
										'choices' => array(
											'left' => 'Left',
											'center' => 'Center',
											'right' => 'Right'
										),
									),
									array (
										'key' => 'field_gallery_column_3_image_1_valign',
										'label' => 'Vertical Alignment',
										'name' => 'gallery_column_3_image_1_valign',
										'type' => 'radio',
										'choices' => array(
											'top' => 'Top',
											'center' => 'Middle',
											'bottom' => 'Bottom'
										),
									),
								),
							),
						),
					),
					array (
						'key' => 'field_gallery_column_3_image_2',
						'label' => 'Image 2',
						'name' => 'gallery_column_3_image_2',
						'type' => 'group',
						'sub_fields' => array(
							array(
								'key' => 'field_gallery_column_3_image_2_image',
								'label' => 'Image',
								'name' => 'gallery_column_3_image_2_image',
								'type' => 'image',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
							),
							array (
								'key' => 'field_gallery_column_3_image_2_alignment',
								'label' => 'Alignment',
								'name' => 'gallery_column_3_image_2_alignment',
								'type' => 'group',
								'wrapper' => array (
									'width' => '50%',
									'class' => '',
									'id' => '',
								),
								'sub_fields' => array(
									array (
										'key' => 'field_gallery_column_3_image_2_halign',
										'label' => 'Horizontal Alignment',
										'name' => 'gallery_column_3_image_2_halign',
										'type' => 'radio',
										'choices' => array(
											'left' => 'Left',
											'center' => 'Center',
											'right' => 'Right'
										),
									),
									array (
										'key' => 'field_gallery_column_3_image_2_valign',
										'label' => 'Vertical Alignment',
										'name' => 'gallery_column_3_image_2_valign',
										'type' => 'radio',
										'choices' => array(
											'top' => 'Top',
											'center' => 'Middle',
											'bottom' => 'Bottom'
										),
									),
								),
							),
						),
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_gallery_column_3_image_number',
									'operator' => '==',
									'value' => '2',
								),
							),
						),
					),
				),
				'conditional_logic' => array (
					array (
						array (
							'field' => 'field_gallery_column_number',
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
					'value' => 'acf/gallery',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__gallery');