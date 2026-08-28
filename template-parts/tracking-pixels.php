<?php
    $pixels = get_field('theme_options_tracking_scripts_group', 'options');
    if($pixels) {
        foreach ($pixels as $pixel) {
            echo $pixel;
        }
    }
?>