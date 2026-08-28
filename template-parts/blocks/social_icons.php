<?php

/**
 * Subnav Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'social-icons-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'social-icons';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values and passing defaults.
$alignment = get_field('social_icons_icon_alignment');
$label = get_field('social_icons_show_labels');

// Check for a block preview
if( !empty($block['data']['_is_preview'])) :
    $block_preview = $block['data']['_preview_url'];

    if (getimagesize($block_preview) !== false) {
        echo '<img src="' . $block_preview . '" style="width: 100%;" />';
    } else {
        echo '<img src="' . get_template_directory_uri() . '/assets/images/blocks/default-block-preview.jpg" style="width: 100%;" />';
    }

else : ?>

<div id="<?php echo esc_attr($id); ?>" class="section-content <?php echo esc_attr($className); ?> <?php echo $alignment; ?>">
    <?php
    if(have_rows('social_icons_icon_items')): ?>
        <section>
            <div class="section-content">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <?php
                            while(have_rows('social_icons_icon_items')) : the_row(); ?>
                                <?php 
                                $link = get_sub_field('social_icons_icon_link');
                                $icon = get_sub_field('social_icons_icon_type');
                                ?>
                                <span class="social-icon <?php echo $icon; ?>"><a href="<?php echo esc_url($link); ?>" target="_blank"><i class="fa-brands fa-<?php echo $icon; ?>"></i><?php if ($label == 'show'): ?><span class="label"><?php echo $icon; ?></span><?php endif; ?></a></span>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php else: ?>
        <section>
            <div class="section-content">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <span>No social icons selected. Please add a social icon.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
</div>
<?php endif; ?>