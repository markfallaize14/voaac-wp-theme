<?php
// Custom nav walker for nav menu items to prevent classes clashing with food/drink menu-item class
class VOAAC_Nav_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth=0, $args=array(), $id = 0) {
        // Set nav item vars
    	$title = $item->title;
    	$permalink = $item->url;

        // Create custom nav item
        $output .= '<li class="nav-item">';
        $output .= '<a href="' . $permalink . '">';
        $output .= $title;
        $output .= '</a>';
    }
}