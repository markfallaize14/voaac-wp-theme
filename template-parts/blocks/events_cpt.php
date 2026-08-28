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
$id = 'events-cpt-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'events-cpt';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values
$choose_events = get_field('events_cpt_choose_events');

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
    <?php if (is_array($choose_events)): ?>
        <section>
            <div class="section-content">
                <div class="container">
                    <div class="row event-list">
                        <?php foreach( $choose_events as $event ):
                            $event_id = $event->ID;
                            $event_title = $event->post_title;

                            if (get_the_post_thumbnail($event_id)) :
                                $thumbnail = get_the_post_thumbnail_url($event_id);
                            else :
                                $thumbnail = get_template_directory_uri() .'/assets/images/default-featured-image.jpg';
                            endif;
                            ?>

                            <div class="col-sm-12 col-md-6">
                                <div id="post-<?php echo $event_id; ?>" class="entry-content-wrapper event">
                                    <div class="entry-thumbnail" style="background-image: url('<?php echo $thumbnail; ?>');">
                                        <a href="<?php the_permalink($event_id); ?>" class="image-link" alt="<?php echo $event_title; ?>"></a>
                                    </div>
                                    <div class="entry-header">
                                        <span class="entry-title">
                                            <a href="<?php echo esc_url(get_permalink($event_id)); ?>" rel="bookmark">
                                                <h4><?php echo $event_title; ?></h4>
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                <a href="<?php the_permalink($event_id); ?>" alt="<?php echo $event_title; ?>"></a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <?php else: ?>
        <div class="section-content event-placeholder">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 placeholder-text">
                        <p>No events selected. Please select an event.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>