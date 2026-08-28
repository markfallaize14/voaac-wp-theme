<?php

function acf_add_block__venues_cpt() {

    if( function_exists('acf_register_block_type') ) {
		acf_register_block_type(array(
            'name'              => 'venues_cpt',
            'title'             => __('Venues'),
            'description'       => __('Display a grid of venues.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/venues_cpt.php',
            'category'          => 'voaac',
            'keywords'          => array('venues', 'restaurants', 'location'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/venues-cpt.jpg',
					],
				),
			),
            'supports' 			=> array(
				'multiple' => false,
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__venues_cpt');

function acf_add_field_group__venues_cpt() {
	
	acf_add_local_field_group(array(
		'key' => 'group_venues_cpt',
		'title' => 'Venues',
		'fields' => array (
            array (
				'key' => 'field_venues_cpt_show_geolocation',
				'label' => 'Show Geolocation',
				'name' => 'venues_cpt_show_geolocation',
				'type' => 'radio',
				'choices' => array(
					'show_geolocation' => 'Show Geolocation',
					'hide_geolocation' => 'Hide Geolocation'
				),
				'default_value' => 'show_geolocation',
			),
            array(
                'key' => 'field_venues_cpt_choose_venues',
                'label' => 'Choose Venues',
                'name' => 'venues_cpt_choose_venues',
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
                    0 => 'venues',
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
					'value' => 'acf/venues-cpt',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__venues_cpt');