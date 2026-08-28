<?php

/**
 * Hero Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'hero-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'hero';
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
$hero_background_type = get_field('hero_background_type');
$hero_background_image = get_field('hero_background_image');
$hero_mobile_background_image = get_field('hero_mobile_background_image');
if( have_rows('hero_background_video') ):
    while( have_rows('hero_background_video') ) : the_row();
        $hero_background_video_file = get_sub_field('hero_background_video_file');
        $hero_background_video_poster = get_sub_field('hero_background_video_poster');
    endwhile;
endif;
if( have_rows('hero_mobile_background_video') ):
    while( have_rows('hero_mobile_background_video') ) : the_row();
        $hero_mobile_background_video_file = get_sub_field('hero_mobile_background_video_file');
        $hero_mobile_background_video_poster = get_sub_field('hero_mobile_background_video_poster');
    endwhile;
endif;
$hero_height = get_field('hero_height');
$hero_overlay = get_field('hero_overlay');
$hero_overlay_height = get_field('hero_overlay_height');
$hero_cta_valign = get_field('hero_valign');
$hero_cta_halign = get_field('hero_halign');
$hero_cta_style = get_field('hero_style');
$hero_cta_image = get_field('hero_image');
$hero_cta_image_desktop_size = get_field('hero_image_desktop_size');
$hero_cta_image_mobile_size = get_field('hero_image_mobile_size');
$hero_cta_heading_type = get_field('hero_heading_type');
$hero_cta_heading = get_field('hero_heading');
$hero_cta_heading_h1_type = get_field('hero_heading_h1_type') ?: 'page_title';
$hero_cta_heading_h1_custom_text = get_field('hero_heading_h1_custom_text') ?: 'Heading';
$hero_cta_text = get_field('hero_text');
$hero_cta_link = get_field('hero_link');
$hero_cta_link_text = get_field('hero_link_text') ?: 'Find Out More';
$hero_cta_link_target = get_field('hero_link_target') ?: '_self';

// Check for a block preview
if( !empty($block['data']['_is_preview'])) :
    $block_preview = $block['data']['_preview_url'];

    if (getimagesize($block_preview) !== false) {
        echo '<img src="' . $block_preview . '" style="width: 100%;" />';
    } else {
        echo '<img src="' . get_template_directory_uri() . '/assets/images/blocks/default-block-preview.jpg" style="width: 100%;" />';
    }

else : ?>

<?php
$h_align = '';
$v_align = '';

if( have_rows('hero_background_alignment') ):
    while( have_rows('hero_background_alignment') ) : the_row();
        $h_align = get_sub_field('hero_background_halign');
        $v_align = get_sub_field('hero_background_valign');
    endwhile;
endif; ?>

<!-- <?php if($hero_background_type == 'image'): ?>
    <style>
        #<?php echo esc_attr($id); ?> {
            background-image: url('<?php echo $hero_background_image['sizes']['hero']; ?>');
            <?php if($h_align && $v_align): ?>
                background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;
            <?php endif; ?>
            opacity: 1;
            transition: .3s ease-in-out;
        }

        <?php if (!is_admin()): ?>
            #<?php echo esc_attr($id); ?>.lazy {
                background-image: none;
                opacity: 0;
                transition: .3s ease-in-out;
            }
        <?php endif; ?>

        @media only screen and (max-width: 767px) {
            #<?php echo esc_attr($id); ?> {
                background-image: url('<?php echo $hero_mobile_background_image['sizes']['mobile-hero']; ?>');
                <?php if($h_align && $v_align): ?>
                    background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;
                <?php endif; ?>
            }   
        }
    </style>
<?php endif; ?> -->

<?php if($hero_background_type == 'video'): ?>
    <style>
        video.desktop {
            background-image: url('<?php echo $hero_background_video_poster['sizes']['hero']; ?>');
            <?php if($h_align && $v_align): ?>
                background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;
            <?php endif; ?>
            background-size: cover;
            opacity: 1;
            transition: .3s ease-in-out;
        }

        <?php if (!is_admin()): ?>
            video.desktop.lazy {
                background-image: none;
                opacity: 0;
                transition: .3s ease-in-out;
            }
        <?php endif; ?>

        @media only screen and (max-width: 767px) {
            video.mobile {
                background-image: url('<?php echo $hero_mobile_background_video_poster['sizes']['mobile-hero']; ?>');
                <?php if($h_align && $v_align): ?>
                    background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;
                <?php endif; ?>
                background-size: cover;
            }

            <?php if (!is_admin()): ?>
                video.mobile.lazy {
                    background-image: none;
                }
            <?php endif; ?>
        }
    </style>
<?php endif; ?>

<div id="<?php echo esc_attr($id); ?>" class="section-content <?php echo esc_attr($className); ?> <?php echo $hero_background_type; ?> lazy">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 image <?php echo $hero_height; ?>">
                <?php if( $hero_background_image ) : ?>
                    <img src="<?php echo $hero_background_image['sizes']['hero']; ?>" loading="lazy" />
                <?php endif; ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 cta">
                <div class="cta-content-wrap <?php echo $hero_cta_style; ?>" data-aos="fade-up" data-aos-mirror="true">
                    <?php if( $hero_cta_image ) : ?>
                        <img src="<?php echo $hero_cta_image['url']; ?>" loading="lazy" class="desktop-<?php echo $hero_cta_image_desktop_size; ?> mobile-<?php echo $hero_cta_image_mobile_size; ?>" />
                    <?php endif; ?>
                    <?php if($hero_cta_heading_type == 'h1') : ?>
                        <?php if ($hero_cta_heading_h1_type == 'page_title'): ?>
                            <?php if (is_404()): ?>
                                <<?php echo $hero_cta_heading_type; ?>>404</<?php echo $hero_cta_heading_type; ?>>
                            <?php else: ?>
                                <<?php echo $hero_cta_heading_type; ?>><?php echo $title; ?></<?php echo $hero_cta_heading_type; ?>>
                            <?php endif; ?>
                        <?php elseif ($hero_cta_heading_h1_type == 'custom'): ?>
                            <<?php echo $hero_cta_heading_type; ?>><?php echo $hero_cta_heading_h1_custom_text; ?></<?php echo $hero_cta_heading_type; ?>>
                        <?php endif; ?>
                    <?php else : ?>
                        <?php if( $hero_cta_heading ) : ?>
                            <<?php echo $hero_cta_heading_type; ?>><?php echo $hero_cta_heading; ?></<?php echo $hero_cta_heading_type; ?>>
                        <?php endif; ?>
                    <?php endif; ?>
                    <?php if( $hero_cta_text ) : ?>
                        <p><?php echo $hero_cta_text; ?></p>
                    <?php endif; ?>
                    <?php if( $hero_cta_link ) : ?>
                        <a href="<?php echo $hero_cta_link; ?>" class="btn btn-<?php if ($hero_cta_style == 'cta-style-transparent-dark'): ?>secondary<?php else: ?>primary<?php endif; ?>" target="<?php echo $hero_cta_link_target; ?>"><?php echo $hero_cta_link_text; ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if($hero_background_type == 'video'): ?>
        <video class="mobile lazy" preload="none" muted loop playsInline
            <?php if($hero_mobile_background_video_poster['sizes']['mobile-hero']): ?> poster="<?php echo $hero_mobile_background_video_poster['sizes']['mobile-hero']; ?>"<?php endif; ?>
            <?php if($h_align && $v_align): ?> style="object-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;"<?php endif; ?>
        >
            <?php if($hero_mobile_background_video_file): ?>
                <source src="<?php echo $hero_mobile_background_video_file['url']; ?>" type="video/mp4" />
            <?php endif; ?>
        </video>
        
        <video class="desktop lazy" preload="none" muted loop playsInline
            <?php if($hero_background_video_poster['sizes']['hero']): ?> poster="<?php echo $hero_background_video_poster['sizes']['hero']; ?>"<?php endif; ?>
            <?php if($h_align && $v_align): ?> style="object-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;"<?php endif; ?>
        >
            <?php if($hero_background_video_file): ?>
                <source src="<?php echo $hero_background_video_file['url']; ?>" type="video/mp4" />
            <?php endif; ?>
        </video>
    <?php endif; ?>
</div>

<?php endif; ?>