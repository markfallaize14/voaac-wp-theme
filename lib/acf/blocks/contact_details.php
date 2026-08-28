<?php

function acf_add_block__contact_details() {

    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'contact_details',
            'title'             => __('Contact Details'),
            'description'       => __('Output a full width block with contact information and opening times.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/contact_details.php',
            'category'          => 'voaac',
            'keywords'          => array('contact', 'opening', 'hours', 'map'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/contact-details.jpg',
					],
				),
			),
			'supports' 			=> array(
				'multiple' => false,
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__contact_details');

function acf_add_field_group__contact_details() {
	
	acf_add_local_field_group(array(
		'key' => 'group_contact_details',
		'title' => 'Contact Details',
		'fields' => array (
			array (
				'key' => 'field_contact_details_heading',
				'label' => 'Contact Heading',
				'name' => 'contact_details_heading',
				'type' => 'text',
            ),
			array (
				'key' => 'field_contact_details_opening_hours',
				'label' => 'Opening Hours',
				'name' => 'contact_details_opening_hours',
				'type' => 'group',
				'sub_fields' => array(
					array(
						'key' => 'field_contact_details_opening_hours_monday',
						'label' => 'Monday',
						'name' => 'contact_details_opening_hours_monday',
						'type' => 'radio',
						'choices' => array(
							'open' => 'Open',
							'closed' => 'Closed'
						),
						'default_value' => 'closed',
					),
					array(
						'key' => 'field_contact_details_opening_hours_monday_opening_time',
						'label' => 'Opening Time',
						'name' => 'contact_details_opening_hours_monday_opening_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_monday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_monday_closing_time',
						'label' => 'Closing Time',
						'name' => 'contact_details_opening_hours_monday_closing_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_monday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_tuesday',
						'label' => 'Tuesday',
						'name' => 'contact_details_opening_hours_tuesday',
						'type' => 'radio',
						'choices' => array(
							'open' => 'Open',
							'closed' => 'Closed'
						),
						'default_value' => 'closed',
					),
					array(
						'key' => 'field_contact_details_opening_hours_tuesday_opening_time',
						'label' => 'Opening Time',
						'name' => 'contact_details_opening_hours_tuesday_opening_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_tuesday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_tuesday_closing_time',
						'label' => 'Closing Time',
						'name' => 'contact_details_opening_hours_tuesday_closing_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_tuesday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_wednesday',
						'label' => 'Wednesday',
						'name' => 'contact_details_opening_hours_wednesday',
						'type' => 'radio',
						'choices' => array(
							'open' => 'Open',
							'closed' => 'Closed'
						),
						'default_value' => 'closed',
					),
					array(
						'key' => 'field_contact_details_opening_hours_wednesday_opening_time',
						'label' => 'Opening Time',
						'name' => 'contact_details_opening_hours_wednesday_opening_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_wednesday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_wednesday_closing_time',
						'label' => 'Closing Time',
						'name' => 'contact_details_opening_hours_wednesday_closing_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_wednesday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_thursday',
						'label' => 'Thursday',
						'name' => 'contact_details_opening_hours_thursday',
						'type' => 'radio',
						'choices' => array(
							'open' => 'Open',
							'closed' => 'Closed'
						),
						'default_value' => 'closed',
					),
					array(
						'key' => 'field_contact_details_opening_hours_thursday_opening_time',
						'label' => 'Opening Time',
						'name' => 'contact_details_opening_hours_thursday_opening_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_thursday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_thursday_closing_time',
						'label' => 'Closing Time',
						'name' => 'contact_details_opening_hours_thursday_closing_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_thursday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_friday',
						'label' => 'Friday',
						'name' => 'contact_details_opening_hours_friday',
						'type' => 'radio',
						'choices' => array(
							'open' => 'Open',
							'closed' => 'Closed'
						),
						'default_value' => 'closed',
					),
					array(
						'key' => 'field_contact_details_opening_hours_friday_opening_time',
						'label' => 'Opening Time',
						'name' => 'contact_details_opening_hours_friday_opening_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_friday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_friday_closing_time',
						'label' => 'Closing Time',
						'name' => 'contact_details_opening_hours_friday_closing_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_friday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_saturday',
						'label' => 'Saturday',
						'name' => 'contact_details_opening_hours_saturday',
						'type' => 'radio',
						'choices' => array(
							'open' => 'Open',
							'closed' => 'Closed'
						),
						'default_value' => 'closed',
					),
					array(
						'key' => 'field_contact_details_opening_hours_saturday_opening_time',
						'label' => 'Opening Time',
						'name' => 'contact_details_opening_hours_saturday_opening_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_saturday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_saturday_closing_time',
						'label' => 'Closing Time',
						'name' => 'contact_details_opening_hours_saturday_closing_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_saturday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_sunday',
						'label' => 'Sunday',
						'name' => 'contact_details_opening_hours_sunday',
						'type' => 'radio',
						'choices' => array(
							'open' => 'Open',
							'closed' => 'Closed'
						),
						'default_value' => 'closed',
					),
					array(
						'key' => 'field_contact_details_opening_hours_sunday_opening_time',
						'label' => 'Opening Time',
						'name' => 'contact_details_opening_hours_sunday_opening_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_sunday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
					array(
						'key' => 'field_contact_details_opening_hours_sunday_closing_time',
						'label' => 'Closing Time',
						'name' => 'contact_details_opening_hours_sunday_closing_time',
						'type' => 'time_picker',
						'instructions' => '',
						'required' => 1,
						'conditional_logic' => array (
							array (
								array (
									'field' => 'field_contact_details_opening_hours_sunday',
									'operator' => '==',
									'value' => 'open',
								),
							),
						),
						'wrapper' => array(
							'width' => '',
							'class' => '',
							'id' => '',
						),
						'display_format' => 'g:i a',
						'return_format' => 'g:i a',
					),
				),
			),
			array (
				'key' => 'field_contact_details_map',
				'label' => 'Map',
				'name' => 'contact_details_map',
				'type' => 'group',
				'instructions' => 'Map location is now defined by the address fields below.',
				'sub_fields' => array(
					array(
						'key' => 'field_contact_details_map_show_map',
						'label' => 'Show / Hide Map',
						'name' => 'contact_details_map_show_map',
						'type' => 'radio',
						'choices' => array(
							'show' => 'Show',
							'hide' => 'Hide'
						),
						'default_value' => 'show',
					),
				)
			),
			array (
				'key' => 'field_contact_details_address',
				'label' => 'Address',
				'name' => 'contact_details_address',
				'type' => 'group',
				'sub_fields' => array(
					array(
						'key' => 'field_contact_details_address_address_1',
						'label' => 'Address 1',
						'name' => 'contact_details_address_address_1',
						'type' => 'text',
						'default_value' => 'Address 1',
					),
					array(
						'key' => 'field_contact_details_address_address_2',
						'label' => 'Address 2',
						'name' => 'contact_details_address_address_2',
						'type' => 'text',
					),
					array(
						'key' => 'field_contact_details_address_town_city',
						'label' => 'Town / City',
						'name' => 'contact_details_address_town_city',
						'type' => 'text',
						'default_value' => 'Town / City',
					),
					array(
						'key' => 'field_contact_details_address_county',
						'label' => 'County',
						'name' => 'contact_details_address_county',
						'type' => 'text',
					),
					array(
						'key' => 'field_contact_details_address_postcode',
						'label' => 'Postcode',
						'name' => 'contact_details_address_postcode',
						'type' => 'text',
						'default_value' => 'Postcode',
					),
					array(
						'key' => 'field_contact_details_address_telephone',
						'label' => 'Telephone',
						'name' => 'contact_details_address_telephone',
						'type' => 'text',
						'default_value' => 'Telephone',
					),
					array(
						'key' => 'field_contact_details_address_email',
						'label' => 'Email',
						'name' => 'contact_details_address_email',
						'type' => 'text',
						'default_value' => 'email@voaac.co.uk',
					),
				),
			),
		),
		'location' => array (
			array (
				array (
					'param' => 'block',
					'operator' => '==',
					'value' => 'acf/contact-details',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__contact_details');