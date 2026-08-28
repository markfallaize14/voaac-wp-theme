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
$id = 'subnav-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'subnav';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values and passing defaults.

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
    <?php
    if(have_rows('subnav_nav_items')): ?>
        <section>
            <div class="section-content">
                <div class="container">
                    <div class="row">
                        <?php
                        while(have_rows('subnav_nav_items')) : the_row(); ?>
                            <div class="col">
                                <?php 
                                $link = get_sub_field('subnav_nav_item');
                                if( $link ): 
                                    $link_url = $link['url'];
                                    $link_title = $link['title'];
                                    $link_target = $link['target'] ? $link['target'] : '_self';
                                    ?>
                                    <a class="subnav-item" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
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
                            <span>No nav items selected. Please add a nav item.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
</div>
<?php endif; ?>