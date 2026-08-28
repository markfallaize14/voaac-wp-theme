<?php

// Add ACF Options Page
if( function_exists('acf_add_options_page') ) {

	acf_add_options_page(array(
		'page_title' 	=> 'Theme General Options',
		'menu_title'	=> 'Theme Options',
		'menu_slug' 	=> 'theme-options',
		'capability'	=> 'edit_posts',
		'redirect'		=> false
	));

}

// Create ACF Theme Options Fields
function acf_add_field_group__theme_options() {

	acf_add_local_field_group(array(
		'key' => 'group_theme_options',
		'title' => 'Theme Options',
		'fields' => array (
			array (
				'key' => 'field_theme_options_social_tab',
				'label' => 'Social',
				'name' => '',
				'type' => 'tab',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array (
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'placement' => 'top',
				'endpoint' => 0,
			),
            array (
				'key' => 'field_theme_options_social_facebook',
				'label' => 'Facebook',
				'name' => 'theme_options_social_facebook',
				'type' => 'text',
            ),
            array (
				'key' => 'field_theme_options_social_instagram',
				'label' => 'Instagram',
				'name' => 'theme_options_social_instagram',
				'type' => 'text',
            ),
			array (
				'key' => 'field_theme_options_footer_tab',
				'label' => 'Footer',
				'name' => '',
				'type' => 'tab',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array (
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'placement' => 'top',
				'endpoint' => 0,
			),
            array (
				'key' => 'field_theme_options_footer_strapline',
				'label' => 'Strapline',
				'name' => 'theme_options_footer_strapline',
				'type' => 'text',
            ),
            array (
				'key' => 'field_theme_options_footer_copyright',
				'label' => 'Copyright',
				'name' => 'theme_options_footer_copyright',
				'type' => 'text',
            ),
			array (
				'key' => 'field_theme_options_airship_tab',
				'label' => 'Airship',
				'name' => '',
				'type' => 'tab',
				'instructions' => '',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array (
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'placement' => 'top',
				'endpoint' => 0,
			),
			array (
				'key' => 'field_theme_options_airship_account_id',
				'label' => 'Airship Account ID',
				'name' => 'theme_options_airship_account_id',
				'type' => 'text',
            ),
            array (
				'key' => 'field_theme_options_airship_access_token',
				'label' => 'Airship Access Token',
				'name' => 'theme_options_airship_access_token',
				'type' => 'textarea',
            ),
            array (
				'key' => 'field_theme_options_airship_cf7_id',
				'label' => 'Contact Form 7 ID',
				'instructions' => 'Which CF7 form should be synced to Airship. Can use comma-separated here.',
				'name' => 'theme_options_airship_cf7_id',
				'type' => 'text',
            ),
			array (
				'key' => 'field_theme_options_tracking_scripts_tab',
				'label' => 'Tracking Scripts',
				'name' => '',
				'type' => 'tab',
				'instructions' => 'Add tracking pixel scripts below',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array (
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'placement' => 'top',
				'endpoint' => 0,
			),
			array (
				'key' => 'field_theme_options_tracking_scripts_group',
				'label' => 'Pixels',
				'name' => 'theme_options_tracking_scripts_group',
				'type' => 'group',
				'wrapper' => array (
					'width' => '50%',
					'class' => '',
					'id' => '',
				),
				'sub_fields' => array(
					array (
						'key' => 'field_theme_options_tracking_scripts_facebook',
						'label' => 'Facebook Pixel',
						'name' => 'theme_options_tracking_scripts_facebook',
						'type' => 'textarea',
					),
					array (
						'key' => 'field_theme_options_tracking_scripts_gtm',
						'label' => 'Google Tag Manager',
						'name' => 'theme_options_tracking_scripts_gtm',
						'type' => 'textarea',
					),
				),
			),
			array (
				'key' => 'field_theme_options_google_maps_tab',
				'label' => 'Google Maps API',
				'name' => '',
				'type' => 'tab',
				'instructions' => 'Add Google Maps API keys below',
				'required' => 0,
				'conditional_logic' => 0,
				'wrapper' => array (
					'width' => '',
					'class' => '',
					'id' => '',
				),
				'placement' => 'top',
				'endpoint' => 0,
			),
			array (
				'key' => 'field_theme_options_google_maps_api_key',
				'label' => 'Maps API Key',
				'name' => 'theme_options_google_maps_api_key',
				'type' => 'text',
            ),
		),
		'location' => array (
			array (
				array (
					'param' => 'options_page',
					'operator' => '==',
					'value' => 'theme-options',
				),
			),
		),
		'menu_order' => 0,
	));

}
add_action('acf/init', 'acf_add_field_group__theme_options');

// Add page header type field
if( function_exists('acf_add_local_field_group') ):

    acf_add_local_field_group(array(
        'key' => 'group_page_settings',
        'title' => 'Page Settings',
        'fields' => array (
            array (
                'key' => 'field_page_settings_header_background_type',
                'label' => 'Header Type',
                'name' => 'page_settings_header_background_type',
                'type' => 'radio',
                'choices' => array(
					'default-header' => 'Default (Black)',
					'transparent-header' => 'Transparent',
				),
				'default_value' => 'default-header',
            )
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'post',
                ),
            ),
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'page',
                ),
            ),
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'venues',
                ),
            ),
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'events',
                ),
            ),
        ),
    ));
    
endif;