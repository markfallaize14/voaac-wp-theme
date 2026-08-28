<?php

function acf_add_block__events_cpt() {

    if( function_exists('acf_register_block_type') ) {
		acf_register_block_type(array(
            'name'              => 'events_cpt',
            'title'             => __('Events'),
            'description'       => __('Display a grid of events.'),
            'render_template'   => get_theme_file_path().'/template-parts/blocks/events_cpt.php',
            'category'          => 'voaac',
            'keywords'          => array('events', 'functions'),
			'example'         	=> array(
				'attributes' => array(
					'data' => [
						'_is_preview' => 'true',
						'_preview_url' => get_template_directory_uri().'/assets/images/blocks/events-cpt.jpg',
					],
				),
			),
            'supports' 			=> array(
				'multiple' => false,
			),
        ));
    }
}
add_action('acf/init', 'acf_add_block__events_cpt');

function acf_add_field_group__events_cpt() {
	
	acf_add_local_field_group(array(
		'key' => 'group_events_cpt',
		'title' => 'Venues',
		'fields' => array (
            array(
                'key' => 'field_events_cpt_choose_events',
                'label' => 'Choose Events',
                'name' => 'events_cpt_choose_events',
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
                    0 => 'events',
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
					'value' => 'acf/events-cpt',
				),
			),
		),
	));
	
}
add_action('acf/init', 'acf_add_field_group__events_cpt');