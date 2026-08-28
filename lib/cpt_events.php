<?php

function create_post_type_events() {
  register_post_type('events', array(
    'labels' => array(
      'name' => __('Events'),
      'singular_name' => __('Event'),
      'add_new' => 'Add New',
      'all_items' => 'All Events',
      'add_new_item' => 'Add Event',
      'edit_item' => 'Edit Event',
      'new_item' => 'New Event',
      'view_item' => 'View Event',
      'search_items' => 'Search Events',
      'not_found' => 'No Events found',
      'not_found_in_trash' => 'No Events found in trash',
    ),
    'public' => true,
    'hierarchical' => true,
    'has_archive' => true,
    'menu_icon' => 'dashicons-calendar-alt',
    'supports' => array('title', 'editor', 'revisions', 'thumbnail', 'page-attributes'),
    'rewrite' => array('slug' => 'events'),
    'show_in_rest' => true
    )
  );
}
add_action('init', 'create_post_type_events');