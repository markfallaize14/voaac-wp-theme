<?php

/**
 * Carousel Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'carousel-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'carousel';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values and passing defaults.
$carousel_heading = get_field('carousel_heading');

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
        <?php if($carousel_heading) : ?>
            <div class="row">
                <div class="col-sm section-heading">
                    <h3><?php echo $carousel_heading; ?></h3>
                </div>
            </div>
        <?php endif; ?>

        <?php if( have_rows('carousel_columns') ): ?>
            <div class="row">
                <div class="col col-12 carousel-col splide" data-aos="fade-up" data-aos-delay="200" data-aos-mirror="true">
                    <div class="splide__track">
                        <div class="splide__list">
                            <?php while( have_rows('carousel_columns') ): the_row();
                                $columns_background_type = get_sub_field('carousel_columns_background_type');
                                $columns_background_image = get_sub_field('carousel_columns_background_image');
                                if( have_rows('carousel_columns_background_video') ):
                                    while( have_rows('carousel_columns_background_video') ) : the_row();
                                        $columns_background_video_file = get_sub_field('carousel_columns_background_video_file');
                                        $columns_background_video_poster = get_sub_field('carousel_columns_background_video_poster');
                                    endwhile;
                                endif;
                                $columns_style_type = get_sub_field('carousel_columns_style_type');
                                $columns_overlay_height = get_sub_field('carousel_columns_overlay_height');
                                $columns_style_colour = get_sub_field('carousel_columns_style_colour');
                                $columns_cta_valign = get_sub_field('carousel_columns_valign');
                                $columns_cta_halign = get_sub_field('carousel_columns_halign');
                                $columns_cta_style = get_sub_field('carousel_columns_style');
                                $columns_cta_heading = get_sub_field('carousel_columns_heading');
                                $columns_cta_text = get_sub_field('carousel_columns_text');
                                $columns_cta_link = get_sub_field('carousel_columns_link');
                                $columns_cta_link_text = get_sub_field('carousel_columns_link_text') ?: 'Find Out More';
                                $columns_cta_link_target = get_sub_field('carousel_columns_link_target') ?: '_self';
                                $columns_h_align = '';
                                $columns_v_align = '';

                                if( have_rows('carousel_columns_background_alignment') ):
                                    while( have_rows('carousel_columns_background_alignment') ) : the_row();
                                        $columns_h_align = get_sub_field('carousel_columns_background_halign');
                                        $columns_v_align = get_sub_field('carousel_columns_background_valign');
                                    endwhile;
                                endif;

                                if($columns_background_type == 'image'): ?>
                                    <style>
                                        #<?php echo esc_attr($id); ?> .column-<?php echo get_row_index(); ?> {
                                            background-image: url('<?php echo $columns_background_image["sizes"]["large"]; ?>');
                                            <?php if($columns_h_align && $columns_v_align): ?>
                                                background-position: <?php echo $columns_h_align; ?> <?php echo $columns_v_align; ?>;
                                            <?php endif; ?>
                                            opacity: 1;
                                            transition: .3s ease-in-out;
                                        }

                                        <?php if (!is_admin()): ?>
                                            #<?php echo esc_attr($id); ?> .column-<?php echo get_row_index(); ?>.lazy {
                                                background-image: none;
                                                opacity: 0;
                                                transition: .3s ease-in-out;
                                            }
                                        <?php endif; ?>

                                        @media only screen and (max-width: 767px) {
                                            #<?php echo esc_attr($id); ?> .column-<?php echo get_row_index(); ?> {
                                                background-image: url('<?php echo $columns_background_image["sizes"]["medium"]; ?>');
                                                <?php if($columns_h_align && $columns_v_align): ?>
                                                    background-position: <?php echo $columns_h_align; ?> <?php echo $columns_v_align; ?>;
                                                <?php endif; ?>
                                            }
                                        }
                                    </style>
                                <?php endif; ?>

                                <div class="splide__slide container">
                                    <div class="column column-<?php echo get_row_index(); ?> <?php echo $columns_cta_valign; ?> <?php echo $columns_cta_halign; ?> <?php echo $columns_background_type; ?>">
                                        <div class="cta-content-wrap<?php if( $columns_style_type == 'solid' ) : ?> <?php echo $columns_style_type; ?><?php endif; ?> <?php echo $columns_cta_style; ?> <?php if($columns_style_colour != 'none'): ?> <?php echo $columns_style_colour; ?><?php endif; ?>">
                                            <?php if( $columns_cta_heading ) : ?>
                                                <h3><?php echo $columns_cta_heading; ?></h3>
                                            <?php endif; ?>
                                            <?php if( $columns_cta_text ) : ?>
                                                <p><?php echo $columns_cta_text; ?></p>
                                            <?php endif; ?>
                                            <?php if( $columns_cta_link ) : ?>
                                                <a href="<?php echo $columns_cta_link; ?>" class="btn btn-<?php if ($columns_cta_style == 'cta-style-transparent-dark'): ?>secondary<?php else: ?>primary<?php endif; ?>" target="<?php echo $columns_cta_link_target; ?>"><?php echo $columns_cta_link_text; ?></a>
                                            <?php endif; ?>
                                        </div>

                                        <?php if($columns_background_type == 'video'): ?>
                                            <video preload="none" muted loop playsInline <?php if($columns_h_align && $columns_v_align): ?> style="background-image: url('<?php echo $columns_background_video_poster["sizes"]["large"]; ?>'); background-size: cover; object-position: <?php echo $columns_h_align; ?> <?php echo $columns_v_align; ?>;"<?php endif; ?>>
                                                <source src="<?php echo $columns_background_video_file['url']; ?>" type="video/mp4" />
                                            </video>
                                        <?php endif; ?>
                                        <?php if($columns_style_type == 'overlay' && $columns_style_colour != 'none'): ?>
                                            <div class="overlay <?php echo $columns_style_colour; ?> <?php echo $columns_overlay_height; ?>"></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
       
    </div>
</div>

<script>
function initSplide() {
    new Splide('#<?php echo esc_attr($id); ?> .splide', {
        autoplay: true,
        type: 'loop',
        perPage: 1,
        perMove: 1,
        pagination: false,
        padding: '15%',
        breakpoints: {
            767: {
                perPage: 1,
            },
        }
    }).mount();
};
</script>

<?php if (is_admin()) {
    echo '<script>initSplide();</script>';
} else {
    echo '<script>document.addEventListener("DOMContentLoaded", initSplide);</script>';
}

endif; ?>