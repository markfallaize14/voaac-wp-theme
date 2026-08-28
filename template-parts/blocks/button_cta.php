<?php

/**
 * Button CTA Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'button-cta-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'button-cta';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values and passing defaults.
$button_cta_link = get_field('button_cta_link');
$button_cta_link_text = get_field('button_cta_link_text') ?: 'Sign Up';
$button_cta_link_target = get_field('button_cta_link_target') ?: '_self';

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
        <div class="row">
            <div class="col-12">
                <div class="cta-content-wrap">
                    <?php if( $button_cta_link ) : ?>
                        <a href="<?php echo $button_cta_link; ?>" class="btn btn-primary" target="<?php echo $button_cta_link_target; ?>"><?php echo $button_cta_link_text; ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>