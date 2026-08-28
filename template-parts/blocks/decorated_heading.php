<?php

/**
 * Decorated Heading Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'decorated-heading-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'decorated-heading';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

if (is_archive()) {
    $page = get_queried_object();
    $title = is_archive() ? $page->label : $page->labels->name;
} else {
    $title = get_the_title();
}

// Load values and passing defaults.
$decorated_heading_text = get_field('decorated_heading_text') ?: 'Heading';
$decorated_heading_tag = get_field('decorated_heading_tag');
$decorated_heading_h1_type = get_field('decorated_heading_h1_type') ?: 'page_title';
$decorated_heading_h1_custom_text = get_field('decorated_heading_h1_custom_text') ?: 'Heading';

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
            <div class="col-sm section-heading">
                <?php if($decorated_heading_tag == 'h1'): ?>
                    <?php if ($decorated_heading_h1_type == 'page_title'): ?>
                        <?php if (is_404()): ?>
                            <<?php echo $decorated_heading_tag; ?> class="font002">404</<?php echo $decorated_heading_tag; ?>>
                        <?php else: ?>
                            <<?php echo $decorated_heading_tag; ?> class="font002"><?php echo $title; ?></<?php echo $decorated_heading_tag; ?>>
                        <?php endif; ?>
                    <?php elseif ($decorated_heading_h1_type == 'custom'): ?>
                        <<?php echo $decorated_heading_tag; ?> class="font002"><?php echo $decorated_heading_h1_custom_text; ?></<?php echo $decorated_heading_tag; ?>>
                    <?php endif; ?>
                <?php else : ?>
                    <<?php echo $decorated_heading_tag; ?> class="font002"><?php echo $decorated_heading_text; ?></<?php echo $decorated_heading_tag; ?>>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>