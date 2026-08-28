<?php

function create_post_type_venues() {
  register_post_type('venues', array(
    'labels' => array(
      'name' => __('Venues'),
      'singular_name' => __('Venue'),
      'add_new' => 'Add New',
      'all_items' => 'All Venues',
      'add_new_item' => 'Add Venue',
      'edit_item' => 'Edit Venue',
      'new_item' => 'New Venue',
      'view_item' => 'View Venue',
      'search_items' => 'Search Venues',
      'not_found' => 'No Venues found',
      'not_found_in_trash' => 'No Venues found in trash',
    ),
    'public' => true,
    'hierarchical' => false,
    'has_archive' => true,
    'menu_icon' => 'dashicons-location-alt',
    'supports' => array('title', 'editor', 'revisions', 'thumbnail', 'page-attributes'),
    'rewrite' => array('slug' => 'venues'),
    'show_in_rest' => true
    )
  );
}
add_action('init', 'create_post_type_venues');

// Order venues alphabetically
function order_venues_alphabetically($query) {
  if (!is_admin() && $query->is_main_query() && is_post_type_archive('venues')) {
    $query->set('orderby', 'title');
    $query->set('order', 'ASC');
  }
}
add_action('pre_get_posts', 'order_venues_alphabetically');
