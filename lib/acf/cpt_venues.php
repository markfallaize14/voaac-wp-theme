<?php
function acf_add_field_group__venues() {

    acf_add_local_field_group(array(
        'key' => 'group_venue_info',
        'title' => 'Venue Info',
        'fields' => array(
			array (
				'key' => 'field__venue__airship_tab',
				'label' => 'Airship',
				'type' => 'tab'
			),
            array(
                'key' => 'field__venue__airship_unit_id',
                'label' => 'Airship Unit ID',
                'name' => 'airship_unit_id',
                'type' => 'text',
            ),
            array(
                'key' => 'field__venue__airship_group_id',
                'label' => 'Airship Group ID',
                'name' => 'airship_group_id',
                'type' => 'text',
            ),

            array (
				'key' => 'field__venue__seven_rooms_tab',
				'label' => 'Seven Rooms',
				'type' => 'tab'
			),
            array(
                'key' => 'field__venue__seven_rooms_id',
                'label' => 'Seven Rooms ID',
                'name' => 'seven_rooms_id',
                'type' => 'text',
            ),
            array (
				'key' => 'field__venue__location_tab',
				'label' => 'Location',
				'type' => 'tab'
			),
            array(
                'key' => 'field__venue__location_lat',
                'label' => 'Latitude',
                'name' => 'location_lat',
                'type' => 'text',
            ),
            array(
                'key' => 'field__venue__location_lng',
                'label' => 'Longitude',
                'name' => 'location_lng',
                'type' => 'text',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_type',
                    'operator' => '==',
                    'value' => 'venues',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'seamless',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => array(
            0 => 'the_content',
            1 => 'featured_image',
        ),
        'active' => true,
        'description' => '',
    ));
}
add_action('acf/init', 'acf_add_field_group__venues');