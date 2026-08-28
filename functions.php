<?php

// Add theme supports
add_theme_support( 'title-tag' );
add_theme_support( 'post-thumbnails' );

// Add custom image sizes
add_image_size('container', 1320, 742, false);
add_image_size('hero', 1920, 1080, false);
add_image_size('mobile-hero', 800, 800, false);

// Register primary navigation
register_nav_menus( array(
    'primary' => __( 'Primary Menu', 'voaac' ),
    'secondary' => __( 'Secondary Menu', 'voaac' ),
    'footer1' => __( 'Footer 1', 'voaac' ),
    'footer2' => __( 'Footer 2', 'voaac' ),
    'footer3' => __( 'Footer 3', 'voaac' ),
) );

// Show all Menu / Venue CPT items on archive
function show_all_archive_cpt($query) {
    if ( ! is_admin() && $query->is_main_query() ) {
        if (is_post_type_archive('menus') || is_post_type_archive('venues')) {
            $query->set('posts_per_page', -1 );
        }
    }
}
add_action('pre_get_posts', 'show_all_archive_cpt');

// Lib
require_once 'lib/cf7_airship.php';
require_once 'lib/nav_walker.php';
require_once 'lib/pagination.php';
require_once 'lib/cpt_venues.php';
require_once 'lib/cpt_events.php';
require_once 'lib/cpt_menus.php';
require_once 'lib/core_blocks.php';
require_once 'lib/acf.php';