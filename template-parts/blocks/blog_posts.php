<?php

/**
 * Blog Post Content Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'blog-posts-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'blog-posts';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values
$choose_posts = get_field('blog_posts_choose_posts');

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
    <?php if (is_array($choose_posts)): ?>
        <section>
            <div class="section-content">
                <div class="container">
                    <?php foreach( $choose_posts as $post ):
                        $post_id = $post->ID;
                        $post_title = $post->post_title;
                        $post_time = strtotime($post->post_date);
                        $post_date = date('F j, Y',$post_time);
                        $post_excerpt = wp_trim_words($post->post_content, 30);

                        if (get_the_post_thumbnail($post_id)) :
                            $thumbnail = get_the_post_thumbnail_url($post_id);
                        else :
                            $thumbnail = get_template_directory_uri() .'/assets/images/default-featured-image.jpg';
                        endif;
                        ?>

                        <div id="post-<?php echo $post_id; ?>" class="row post">
                            <div class="col-sm-12 col-md-6">
                                <div class="entry-thumbnail">
                                    <a href="<?php the_permalink($post_id); ?>" class="featured-image">
                                        <img src="<?php echo $thumbnail; ?>" loading="lazy">
                                    </a>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-6">
                                <div class="entry-header">
                                    <h4><?php echo $post_title; ?></h4>
                                    <div class="entry-meta">
                                        <span class="entry-date"><?php echo $post_date; ?></span>
                                    </div>
                                </div>

                                <div class="entry-content">
                                    <?php echo $post_excerpt; ?>
                                    <a href="<?php the_permalink($post_id); ?>" class="btn btn-primary read-more">
                                        Read more
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php else: ?>
        <div class="section-content post-placeholder">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 placeholder-text">
                        <p>No posts selected. Please select an post.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>