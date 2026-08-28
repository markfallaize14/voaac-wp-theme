<?php

function create_post_type_menus() {
  register_post_type('menus', array(
    'labels' => array(
      'name' => __('Menus'),
      'singular_name' => __('Menu'),
      'add_new' => 'Add New',
      'all_items' => 'All Menus',
      'add_new_item' => 'Add Menu',
      'edit_item' => 'Edit Menu',
      'new_item' => 'New Menu',
      'view_item' => 'View Menu',
      'search_items' => 'Search Menus',
      'not_found' => 'No Menus found',
      'not_found_in_trash' => 'No Menus found in trash',
    ),
    'public' => true,
    'hierarchical' => true,
    'has_archive' => false,
    'menu_icon' => 'dashicons-beer',
    'supports' => array('title', 'editor', 'revisions', 'thumbnail', 'page-attributes'),
    'rewrite' => array('slug' => 'menus'),
    'show_in_rest' => true
    )
  );
}
add_action('init', 'create_post_type_menus');

// Add columns to menus CPT backend
function add_columns($columns) {
    $columns['backend_name'] = 'Backend Name';
    $columns['venue'] = 'Venue';

    return $columns;
}
add_filter('manage_edit-menus_columns', 'add_columns');

// Get column data
function get_column_data($columns, $id) {
    global $post;
    switch ($columns) {
        case 'backend_name':
            echo get_field('field__menu__backend_name', $post->ID);
            break;
        case 'venue':
            $venue = get_field('field__menu__choose_venues', $post->ID);
            echo $venue[0]->post_title;
            break;
        default:
            break;
    }
}
add_action('manage_menus_posts_custom_column', 'get_column_data', 10, 2);

// Register columns as sortable
function register_sortable_columns($columns) {
    $columns['backend_name'] = 'backend_name';
    //$columns['venue'] = 'venue';

    return $columns;
}
add_filter('manage_edit-menus_sortable_columns', 'register_sortable_columns');

// Define column orderby
function add_column_orderby($vars) {
    if (isset($vars['orderby'])) {
        if ($vars['orderby'] == 'backend_name') {
            $vars = array_merge($vars, array(
                'meta_key' => 'backend_name',
                'orderby' => 'backend_name'
            ));
        } else if ($vars['orderby'] == 'venue') {
            $vars = array_merge($vars, array(
                'meta_key' => 'venue',
                'orderby' => 'venue'
            ));
        }
    }

    return $vars;
}
add_filter('request', 'add_column_orderby');
