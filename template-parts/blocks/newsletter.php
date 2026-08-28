<?php

/**
 * Newsletter Signup Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'newsletter-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'newsletter';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values and passing defaults.
$newsletter_background_image = get_field('newsletter_background_image');
$newsletter_cta_alignment = get_field('newsletter_alignment');
$newsletter_cta_style = get_field('newsletter_style');
$newsletter_cta_heading = get_field('newsletter_heading');
$newsletter_cta_text = get_field('newsletter_text');
$newsletter_cta_link = get_field('newsletter_link');
$newsletter_cta_link_text = get_field('newsletter_link_text') ?: 'Sign Up';
$newsletter_cta_link_target = get_field('newsletter_link_target') ?: '_self';

// Check for a block preview
if( !empty($block['data']['_is_preview'])) :
    $block_preview = $block['data']['_preview_url'];

    if (getimagesize($block_preview) !== false) {
        echo '<img src="' . $block_preview . '" style="width: 100%;" />';
    } else {
        echo '<img src="' . get_template_directory_uri() . '/assets/images/blocks/default-block-preview.jpg" style="width: 100%;" />';
    }

else : ?>

<div id="<?php echo esc_attr($id); ?>" class="section-content <?php echo esc_attr($className); ?>" style="background-image: url('<?php echo $newsletter_background_image['sizes']['hero']; ?>');">
    <div class="container">
        <div class="row <?php echo $newsletter_cta_alignment; ?>">
            <div class="col-sm-12 col-md-6 cta">
                <div class="cta-content-wrap <?php echo $newsletter_cta_style; ?>">
                    <?php if( $newsletter_cta_heading ) : ?>
                        <h2 class="font002"><?php echo $newsletter_cta_heading; ?></h2>
                    <?php endif; ?>
                    <?php if( $newsletter_cta_text ) : ?>
                        <p><?php echo $newsletter_cta_text; ?></p>
                    <?php endif; ?>
                    <?php if( $newsletter_cta_link ) : ?>
                        <a href="<?php echo $newsletter_cta_link; ?>" class="btn btn-primary" target="<?php echo $newsletter_cta_link_target; ?>"><?php echo $newsletter_cta_link_text; ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>