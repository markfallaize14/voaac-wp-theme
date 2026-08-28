<?php
// Add js to backend for block editor
function add_block_editor_js( $hook ) {
    wp_enqueue_script('accordion-js', get_template_directory_uri().'/assets/js/accordion.js', array('jquery'), '1.0', true);
    wp_enqueue_script('lazy-load', get_template_directory_uri().'/assets/js/lazy-load.js', array('jquery'), '1.0', true);
    wp_enqueue_script('splide', get_template_directory_uri().'/assets/js/splide.js', array('jquery'), '1.0', true);
}
add_action('admin_enqueue_scripts', 'add_block_editor_js');

// Add css to backend so that block editor is styled
function add_block_editor_css() {
    wp_enqueue_style('block_editor_css', get_template_directory_uri().'/dist/css/admin.'.filemtime(get_template_directory().'/dist/css/admin.min.css').'.min.css',);
    wp_enqueue_style('block_editor_fa', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css',);
}
add_action('enqueue_block_editor_assets','add_block_editor_css', 10, 0);

// General
require_once 'acf/global.php';

//Blocks
require_once 'acf/blocks/hero.php';
require_once 'acf/blocks/columns.php';
require_once 'acf/blocks/menus_cpt.php';
require_once 'acf/blocks/gallery.php';
require_once 'acf/blocks/newsletter.php';
require_once 'acf/blocks/contact_details.php';
require_once 'acf/blocks/button_cta.php';
require_once 'acf/blocks/subnav.php';
require_once 'acf/blocks/decorated_heading.php';
require_once 'acf/blocks/social_icons.php';
require_once 'acf/blocks/venues_cpt.php';
require_once 'acf/blocks/events_cpt.php';
require_once 'acf/blocks/blog_posts.php';
require_once 'acf/blocks/carousel.php';

//CPT
require_once 'acf/cpt_menus.php';
require_once 'acf/cpt_venues.php';