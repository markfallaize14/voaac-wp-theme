<?php

/**
 * Custom Post Content Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'venues-cpt-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'venues-cpt';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values
$show_geolocation = get_field('venues_cpt_show_geolocation');
$choose_venues = get_field('venues_cpt_choose_venues');

// Check for a block preview
if(!empty($block['data']['_is_preview'])) :
    $block_preview = $block['data']['_preview_url'];

    if (getimagesize($block_preview) !== false) {
        echo '<img src="' . $block_preview . '" style="width: 100%;" />';
    } else {
        echo '<img src="' . get_template_directory_uri() . '/assets/images/blocks/default-block-preview.jpg" style="width: 100%;" />';
    }

else : ?>

<div id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($className); ?>">
    <?php if (is_array($choose_venues)): ?>
        <section>
            <div class="section-content">
                <div class="container">
                    <?php if ($show_geolocation == 'show_geolocation'): ?>
                        <div class="row">
                            <div class="col-12 use-location">
                                <button id="useCurrentLocation" class="btn btn-primary"><i class="fa-solid fa-location-crosshairs"></i> Find My Nearest</button>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="row venue-geolocation-list no-geolocation"></div>
                    <div class="row venue-list">
                        <?php foreach( $choose_venues as $venue ):
                            $venue_id = $venue->ID;
                            $venue_title = $venue->post_title;

                            if (get_the_post_thumbnail($venue_id)) :
                                $thumbnail = get_the_post_thumbnail_url($venue_id);
                            else :
                                $thumbnail = get_template_directory_uri() .'/assets/images/default-featured-image.jpg';
                            endif;

                            $lat = get_field('location_lat', $venue);
                            $lng = get_field('location_lng', $venue);
                            ?>

                            <div class="col-sm-12 col-md-6">
                                <div id="post-<?php echo $venue_id; ?>" class="entry-content-wrapper venue"<?php if(isset($lat) && strlen($lat) > 0 && isset($lng) && strlen($lng) > 0) : ?> data-latitude="<?php echo $lat; ?>" data-longitude="<?php echo $lng; ?>"<?php endif; ?>>
                                    <div class="entry-thumbnail" style="background-image: url('<?php echo $thumbnail; ?>');">
                                        <a href="<?php the_permalink($venue_id); ?>" class="image-link" alt="<?php echo $venue_title; ?>"></a>
                                    </div>
                                    <div class="entry-header">
                                        <span class="entry-title">
                                            <a href="<?php echo esc_url(get_permalink($venue_id)); ?>" rel="bookmark">
                                                <h4><?php echo $venue_title; ?></h4>
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                <a href="<?php the_permalink($venue_id); ?>" alt="<?php echo $venue_title; ?>"></a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php else: ?>
        <div class="section-content venue-placeholder">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 placeholder-text">
                        <p>No venues selected. Please select a venue.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>