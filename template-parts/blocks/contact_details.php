<?php

/**
 * Contact Details Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'contact-details-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'contact-details';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values and passing defaults.
$contact_details_heading = get_field('contact_details_heading');

// Check for a block preview
if( !empty($block['data']['_is_preview'])) :
    $block_preview = $block['data']['_preview_url'];

    if (getimagesize($block_preview) !== false) {
        echo '<img src="' . $block_preview . '" style="width: 100%;" />';
    } else {
        echo '<img src="' . get_template_directory_uri() . '/assets/images/blocks/default-block-preview.jpg" style="width: 100%;" />';
    }

else : ?>

<div id="<?php echo esc_attr($id); ?>" class="section-content <?php echo esc_attr($className); ?>">
    <div class="container">
        <?php if( $contact_details_heading ) : ?>
            <div class="row">
                <div class="col-sm-12">
                    <h2 class="font002"><?php echo $contact_details_heading; ?></h2>
                </div>
            </div>
        <?php endif; ?>
        <div class="row">
            <div class="opening-col col-12 col-sm-12 col-md-6 col-lg-4">
                <div class="content-wrap">
                    <div class="opening">
                        <h3 class="font002">Opening</h3>
                        <?php if( have_rows('contact_details_opening_hours') ):
                            while( have_rows('contact_details_opening_hours') ) : the_row();
                                $opening_hours_monday = get_sub_field('contact_details_opening_hours_monday');
                                $opening_hours_tuesday = get_sub_field('contact_details_opening_hours_tuesday');
                                $opening_hours_wednesday = get_sub_field('contact_details_opening_hours_wednesday');
                                $opening_hours_thursday = get_sub_field('contact_details_opening_hours_thursday');
                                $opening_hours_friday = get_sub_field('contact_details_opening_hours_friday');
                                $opening_hours_saturday = get_sub_field('contact_details_opening_hours_saturday');
                                $opening_hours_sunday = get_sub_field('contact_details_opening_hours_sunday');

                                if($opening_hours_monday == 'open') :
                                    $monday_opening_time = get_sub_field('contact_details_opening_hours_monday_opening_time');
                                    $monday_closing_time = get_sub_field('contact_details_opening_hours_monday_closing_time');
                                    echo '<p>Mon | ' . $monday_opening_time . ' - ' . $monday_closing_time . '</p>';
                                else :
                                    echo '<p>Mon | Closed</p>';
                                endif;

                                if($opening_hours_tuesday == 'open') :
                                    $tuesday_opening_time = get_sub_field('contact_details_opening_hours_tuesday_opening_time');
                                    $tuesday_closing_time = get_sub_field('contact_details_opening_hours_tuesday_closing_time');
                                    echo '<p>Tue | ' . $tuesday_opening_time . ' - ' . $tuesday_closing_time . '</p>';
                                else :
                                    echo '<p>Tue | Closed</p>';
                                endif;

                                if($opening_hours_wednesday == 'open') :
                                    $wednesday_opening_time = get_sub_field('contact_details_opening_hours_wednesday_opening_time');
                                    $wednesday_closing_time = get_sub_field('contact_details_opening_hours_wednesday_closing_time');
                                    echo '<p>Wed | ' . $wednesday_opening_time . ' - ' . $wednesday_closing_time . '</p>';
                                else :
                                    echo '<p>Wed | Closed</p>';
                                endif;

                                if($opening_hours_thursday == 'open') :
                                    $thursday_opening_time = get_sub_field('contact_details_opening_hours_thursday_opening_time');
                                    $thursday_closing_time = get_sub_field('contact_details_opening_hours_thursday_closing_time');
                                    echo '<p>Thu | ' . $thursday_opening_time . ' - ' . $thursday_closing_time . '</p>';
                                else :
                                    echo '<p>Thu | Closed</p>';
                                endif;

                                if($opening_hours_friday == 'open') :
                                    $friday_opening_time = get_sub_field('contact_details_opening_hours_friday_opening_time');
                                    $friday_closing_time = get_sub_field('contact_details_opening_hours_friday_closing_time');
                                    echo '<p>Fri | ' . $friday_opening_time . ' - ' . $friday_closing_time . '</p>';
                                else :
                                    echo '<p>Fri | Closed</p>';
                                endif;

                                if($opening_hours_saturday == 'open') :
                                    $saturday_opening_time = get_sub_field('contact_details_opening_hours_saturday_opening_time');
                                    $saturday_closing_time = get_sub_field('contact_details_opening_hours_saturday_closing_time');
                                    echo '<p>Sat | ' . $saturday_opening_time . ' - ' . $saturday_closing_time . '</p>';
                                else :
                                    echo '<p>Sat | Closed</p>';
                                endif;

                                if($opening_hours_sunday == 'open') :
                                    $sunday_opening_time = get_sub_field('contact_details_opening_hours_sunday_opening_time');
                                    $sunday_closing_time = get_sub_field('contact_details_opening_hours_sunday_closing_time');
                                    echo '<p>Sun | ' . $sunday_opening_time . ' - ' . $sunday_closing_time . '</p>';
                                else :
                                    echo '<p>Sun | Closed</p>';
                                endif;
                            endwhile;
                        endif; ?>
                    </div>
                </div>
            </div>
            <?php if(get_field('theme_options_google_maps_api_key', 'option') ): 
                if( have_rows('contact_details_map') ):
                    while( have_rows('contact_details_map') ) : the_row();
                        $show_map = get_sub_field('contact_details_map_show_map');
                        if($show_map == 'show'):
                            if( have_rows('contact_details_address') ):
                                while( have_rows('contact_details_address') ) : the_row();
                                    $address_1 = str_replace('', '%20', get_sub_field('contact_details_address_address_1'));
                                    $address_2 = str_replace('', '%20', get_sub_field('contact_details_address_address_2'));
                                    $town_city = str_replace('', '%20', get_sub_field('contact_details_address_town_city'));
                                    $postcode = str_replace('', '%20', get_sub_field('contact_details_address_postcode'));

                                    if($address_1 || $address_2 || $town_city || $postcode) : ?>
                                        <div class="map-col col-12 col-sm-12 col-md-12 col-lg-4">
                                            <div class="content-wrap">
                                                <div class="map">
                                                    <iframe
                                                        class="venuemap"
                                                        width="600"
                                                        height="450"
                                                        style="border:0"
                                                        loading="lazy"
                                                        allowfullscreen
                                                        src="https://www.google.com/maps/embed/v1/place?q=<?php if($address_1) : echo $address_1; endif; ?><?php if($address_2) : echo $address_2; endif; ?><?php if($town_city) : echo $town_city; endif; ?><?php if($postcode) : echo $postcode; endif; ?>&key=<?php echo get_field('theme_options_google_maps_api_key', 'option'); ?>">
                                                    </iframe>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif;
                                endwhile;
                            endif;
                        endif;
                    endwhile;
                endif;
            endif; ?>
            <div class="address-col col-12 col-sm-12 col-md-6 col-lg-4">
                <div class="content-wrap">
                    <?php if( have_rows('contact_details_address') ):
                        while( have_rows('contact_details_address') ) : the_row();
                            $address_1 = get_sub_field('contact_details_address_address_1');
                            $address_2 = get_sub_field('contact_details_address_address_2');
                            $town_city = get_sub_field('contact_details_address_town_city');
                            $county = get_sub_field('contact_details_address_county');
                            $postcode = get_sub_field('contact_details_address_postcode');
                            $telephone = get_sub_field('contact_details_address_telephone');
                            $email = get_sub_field('contact_details_address_email');

                            if($address_1 || $address_2 || $town_city || $county || $postcode) :
                                echo '<div class="address">';
                                echo '<h3 class="font002">Address</h3>';
                                if($address_1) :
                                    echo '<p>' . $address_1 . '</p>';
                                endif;
                                if($address_2) :
                                    echo '<p>' . $address_2 . '</p>';
                                endif;
                                if($town_city) :
                                    echo '<p>' . $town_city . '</p>';
                                endif;
                                if($county) :
                                    echo '<p>' . $county . '</p>';
                                endif;
                                if($postcode) :
                                    echo '<p>' . $postcode . '</p>';
                                endif;
                                echo '</div>';
                            endif;

                            if($telephone || $email) :
                                echo '<div class="contact">';
                                echo '<h3 class="font002">Contact</h3>';
                                if($telephone) :
                                    echo '<p><a href="tel:' . preg_replace('/\s+/', '', $telephone) . '">' . $telephone . '</a></p>';
                                endif;
                                if($email) :
                                    echo '<p><a href="mailto:' . esc_html($email) . '">' . esc_html($email) . '</a></p>';
                                endif;
                                echo '</div>';
                            endif;

                        endwhile;
                    endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>