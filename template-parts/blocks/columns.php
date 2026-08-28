<?php

/**
 * Columns Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'columns-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'columns';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values and passing defaults.
$columns_heading = get_field('columns_heading');
$columns_column_number = get_field('columns_column_number');
if($columns_column_number == 2) {
    $column_classes = 'col-12 col-sm-12 col-md-6';
} elseif($columns_column_number == 3) {
    $column_classes = 'col-12 col-sm-12 col-md-4';
}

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
        <?php if($columns_heading) : ?>
            <div class="row">
                <div class="col-sm section-heading">
                    <h3><?php echo $columns_heading; ?></h3>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col columns-col <?php echo $column_classes; ?>" data-aos="fade-up">
                <?php

                if( have_rows('columns_column_1') ):

                    while( have_rows('columns_column_1') ) : the_row();
                    
                        $column_1_background_type = get_sub_field('columns_column_1_background_type');
                        $column_1_background_image = get_sub_field('columns_column_1_background_image');
                        if( have_rows('columns_column_1_background_video') ):
                            while( have_rows('columns_column_1_background_video') ) : the_row();
                                $column_1_background_video_file = get_sub_field('columns_column_1_background_video_file');
                                $column_1_background_video_poster = get_sub_field('columns_column_1_background_video_poster');
                            endwhile;
                        endif;
                        $column_1_style_type = get_sub_field('columns_column_1_style_type');
                        $column_1_overlay_height = get_sub_field('columns_column_1_overlay_height');
                        $column_1_style_colour = get_sub_field('columns_column_1_style_colour');
                        $column_1_cta_valign = get_sub_field('columns_column_1_valign');
                        $column_1_cta_halign = get_sub_field('columns_column_1_halign');
                        $column_1_cta_style = get_sub_field('columns_column_1_style');
                        $column_1_cta_heading = get_sub_field('columns_column_1_heading');
                        $column_1_cta_text = get_sub_field('columns_column_1_text');
                        $column_1_cta_link = get_sub_field('columns_column_1_link');
                        $column_1_cta_link_text = get_sub_field('columns_column_1_link_text') ?: 'Find Out More';
                        $column_1_cta_link_target = get_sub_field('columns_column_1_link_target') ?: '_self';
                        $column_1_h_align = '';
                        $column_1_v_align = '';

                        if( have_rows('columns_column_1_background_alignment') ):
                            while( have_rows('columns_column_1_background_alignment') ) : the_row();
                                $column_1_h_align = get_sub_field('columns_column_1_background_halign');
                                $column_1_v_align = get_sub_field('columns_column_1_background_valign');
                            endwhile;
                        endif;

                        if($column_1_background_type == 'image'): ?>
                            <style>
                                #<?php echo esc_attr($id); ?> .column-1 {
                                    background-image: url('<?php echo $column_1_background_image["sizes"]["large"]; ?>');
                                    <?php if($column_1_h_align && $column_1_v_align): ?>
                                        background-position: <?php echo $column_1_h_align; ?> <?php echo $column_1_v_align; ?>;
                                    <?php endif; ?>
                                    opacity: 1;
                                    transition: .3s ease-in-out;
                                }

                                <?php if (!is_admin()): ?>
                                    #<?php echo esc_attr($id); ?> .column-1.lazy {
                                        background-image: none;
                                        opacity: 0;
                                        transition: .3s ease-in-out;
                                    }
                                <?php endif; ?>

                                @media only screen and (max-width: 767px) {
                                    #<?php echo esc_attr($id); ?> .column-1 {
                                        background-image: url('<?php echo $column_1_background_image["sizes"]["medium"]; ?>');
                                        <?php if($column_1_h_align && $column_1_v_align): ?>
                                            background-position: <?php echo $column_1_h_align; ?> <?php echo $column_1_v_align; ?>;
                                        <?php endif; ?>
                                    }
                                }
                            </style>
                        <?php endif; ?>

                        <div class="container column-1 <?php echo $column_1_cta_valign; ?> <?php echo $column_1_cta_halign; ?> <?php echo $column_1_background_type; ?> lazy">
                            <div class="cta-content-wrap<?php if( $column_1_style_type == 'solid' ) : ?> <?php echo $column_1_style_type; ?><?php endif; ?> <?php echo $column_1_cta_style; ?> <?php if($column_1_style_colour != 'none'): ?> <?php echo $column_1_style_colour; ?><?php endif; ?>" data-aos="fade-up" data-aos-delay="200" data-aos-mirror="true">
                                <?php if( $column_1_cta_heading ) : ?>
                                    <h3><?php echo $column_1_cta_heading; ?></h3>
                                <?php endif; ?>
                                <?php if( $column_1_cta_text ) : ?>
                                    <p><?php echo $column_1_cta_text; ?></p>
                                <?php endif; ?>
                                <?php if( $column_1_cta_link ) : ?>
                                    <a href="<?php echo $column_1_cta_link; ?>" class="btn btn-<?php if ($column_1_cta_style == 'cta-style-transparent-dark'): ?>secondary<?php else: ?>primary<?php endif; ?>" target="<?php echo $column_1_cta_link_target; ?>"><?php echo $column_1_cta_link_text; ?></a>
                                <?php endif; ?>
                            </div>

                            <?php if($column_1_background_type == 'video'): ?>
                                <video preload="none" muted loop playsInline <?php if($column_1_h_align && $column_1_v_align): ?> style="background-image: url('<?php echo $column_1_background_video_poster["sizes"]["large"]; ?>'); background-size: cover; object-position: <?php echo $column_1_h_align; ?> <?php echo $column_1_v_align; ?>;"<?php endif; ?>>
                                    <source src="<?php echo $column_1_background_video_file['url']; ?>" type="video/mp4" />
                                </video>
                            <?php endif; ?>
                            <?php if($column_1_style_type == 'overlay' && $column_1_style_colour != 'none'): ?>
                                <div class="overlay <?php echo $column_1_style_colour; ?> <?php echo $column_1_overlay_height; ?>"></div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile;
                endif; ?>
            </div>
            <div class="col columns-col <?php echo $column_classes; ?>" data-aos="fade-up">
                <?php

                if( have_rows('columns_column_2') ):

                    while( have_rows('columns_column_2') ) : the_row();
                    
                        $column_2_background_type = get_sub_field('columns_column_2_background_type');
                        $column_2_background_image = get_sub_field('columns_column_2_background_image');
                        if( have_rows('columns_column_2_background_video') ):
                            while( have_rows('columns_column_2_background_video') ) : the_row();
                                $column_2_background_video_file = get_sub_field('columns_column_2_background_video_file');
                                $column_2_background_video_poster = get_sub_field('columns_column_2_background_video_poster');
                            endwhile;
                        endif;
                        $column_2_style_type = get_sub_field('columns_column_2_style_type');
                        $column_2_overlay_height = get_sub_field('columns_column_2_overlay_height');
                        $column_2_style_colour = get_sub_field('columns_column_2_style_colour');
                        $column_2_cta_valign = get_sub_field('columns_column_2_valign');
                        $column_2_cta_halign = get_sub_field('columns_column_2_halign');
                        $column_2_cta_style = get_sub_field('columns_column_2_style');
                        $column_2_cta_heading = get_sub_field('columns_column_2_heading');
                        $column_2_cta_text = get_sub_field('columns_column_2_text');
                        $column_2_cta_link = get_sub_field('columns_column_2_link');
                        $column_2_cta_link_text = get_sub_field('columns_column_2_link_text') ?: 'Find Out More';
                        $column_2_cta_link_target = get_sub_field('columns_column_2_link_target') ?: '_self';
                        $column_2_h_align = '';
                        $column_2_v_align = '';

                        if( have_rows('columns_column_2_background_alignment') ):
                            while( have_rows('columns_column_2_background_alignment') ) : the_row();
                                $column_2_h_align = get_sub_field('columns_column_2_background_halign');
                                $column_2_v_align = get_sub_field('columns_column_2_background_valign');
                            endwhile;
                        endif;

                        if($column_2_background_type == 'image'): ?>
                            <style>
                                #<?php echo esc_attr($id); ?> .column-2 {
                                    background-image: url('<?php echo $column_2_background_image["sizes"]["large"]; ?>');
                                    <?php if($column_2_h_align && $column_2_v_align): ?>
                                        background-position: <?php echo $column_2_h_align; ?> <?php echo $column_2_v_align; ?>;
                                    <?php endif; ?>
                                    opacity: 1;
                                    transition: .3s ease-in-out;
                                }

                                <?php if (!is_admin()): ?>
                                    #<?php echo esc_attr($id); ?> .column-2.lazy {
                                        background-image: none;
                                        opacity: 0;
                                        transition: .3s ease-in-out;
                                    }
                                <?php endif; ?>

                                @media only screen and (max-width: 767px) {
                                    #<?php echo esc_attr($id); ?> .column-2 {
                                        background-image: url('<?php echo $column_2_background_image["sizes"]["medium"]; ?>');
                                        <?php if($column_2_h_align && $column_2_v_align): ?>
                                            background-position: <?php echo $column_2_h_align; ?> <?php echo $column_2_v_align; ?>;
                                        <?php endif; ?>
                                    }
                                }
                            </style>
                        <?php endif; ?>

                        <div class="container column-2 <?php echo $column_2_cta_valign; ?> <?php echo $column_2_cta_halign; ?> <?php echo $column_2_background_type; ?> lazy">
                            <div class="cta-content-wrap<?php if( $column_2_style_type == 'solid' ) : ?> <?php echo $column_2_style_type; ?><?php endif; ?> <?php echo $column_2_cta_style; ?> <?php if($column_2_style_colour != 'none'): ?> <?php echo $column_2_style_colour; ?><?php endif; ?>" data-aos="fade-up" data-aos-delay="200" data-aos-mirror="true">
                                <?php if( $column_2_cta_heading ) : ?>
                                    <h3><?php echo $column_2_cta_heading; ?></h3>
                                <?php endif; ?>
                                <?php if( $column_2_cta_text ) : ?>
                                    <p><?php echo $column_2_cta_text; ?></p>
                                <?php endif; ?>
                                <?php if( $column_2_cta_link ) : ?>
                                    <a href="<?php echo $column_2_cta_link; ?>" class="btn btn-<?php if ($column_2_cta_style == 'cta-style-transparent-dark'): ?>secondary<?php else: ?>primary<?php endif; ?>" target="<?php echo $column_2_cta_link_target; ?>"><?php echo $column_2_cta_link_text; ?></a>
                                <?php endif; ?>
                            </div>

                            <?php if($column_2_background_type == 'video'): ?>
                                <video preload="none" muted loop playsInline <?php if($column_2_h_align && $column_2_v_align): ?> style="background-image: url('<?php echo $column_2_background_video_poster["sizes"]["large"]; ?>'); background-size: cover; object-position: <?php echo $column_2_h_align; ?> <?php echo $column_2_v_align; ?>;"<?php endif; ?>>
                                    <source src="<?php echo $column_2_background_video_file['url']; ?>" type="video/mp4" />
                                </video>
                            <?php endif; ?>
                            <?php if($column_2_style_type == 'overlay' && $column_2_style_colour != 'none'): ?>
                                <div class="overlay <?php echo $column_2_style_colour; ?> <?php echo $column_2_overlay_height; ?>"></div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile;
                endif; ?>
            </div>
            <?php if($columns_column_number == 3): ?>
                <div class="col columns-col <?php echo $column_classes; ?>" data-aos="fade-up">
                    <?php

                    if( have_rows('columns_column_3') ):

                        while( have_rows('columns_column_3') ) : the_row();
                        
                            $column_3_background_type = get_sub_field('columns_column_3_background_type');
                            $column_3_background_image = get_sub_field('columns_column_3_background_image');
                            if( have_rows('columns_column_3_background_video') ):
                                while( have_rows('columns_column_3_background_video') ) : the_row();
                                    $column_3_background_video_file = get_sub_field('columns_column_3_background_video_file');
                                    $column_3_background_video_poster = get_sub_field('columns_column_3_background_video_poster');
                                endwhile;
                            endif;
                            $column_3_style_type = get_sub_field('columns_column_3_style_type');
                            $column_3_overlay_height = get_sub_field('columns_column_3_overlay_height');
                            $column_3_style_colour = get_sub_field('columns_column_3_style_colour');
                            $column_3_cta_valign = get_sub_field('columns_column_3_valign');
                            $column_3_cta_halign = get_sub_field('columns_column_3_halign');
                            $column_3_cta_style = get_sub_field('columns_column_3_style');
                            $column_3_cta_heading = get_sub_field('columns_column_3_heading');
                            $column_3_cta_text = get_sub_field('columns_column_3_text');
                            $column_3_cta_link = get_sub_field('columns_column_3_link');
                            $column_3_cta_link_text = get_sub_field('columns_column_3_link_text') ?: 'Find Out More';
                            $column_3_cta_link_target = get_sub_field('columns_column_3_link_target') ?: '_self';
                            $column_3_h_align = '';
                            $column_3_v_align = '';

                            if( have_rows('columns_column_3_background_alignment') ):
                                while( have_rows('columns_column_3_background_alignment') ) : the_row();
                                    $column_3_h_align = get_sub_field('columns_column_3_background_halign');
                                    $column_3_v_align = get_sub_field('columns_column_3_background_valign');
                                endwhile;
                            endif;

                            if($column_3_background_type == 'image'): ?>
                                <style>
                                    #<?php echo esc_attr($id); ?> .column-3 {
                                        background-image: url('<?php echo $column_3_background_image["sizes"]["large"]; ?>');
                                        <?php if($column_3_h_align && $column_3_v_align): ?>
                                            background-position: <?php echo $column_3_h_align; ?> <?php echo $column_3_v_align; ?>;
                                        <?php endif; ?>
                                        opacity: 1;
                                        transition: .3s ease-in-out;
                                    }

                                    <?php if (!is_admin()): ?>
                                        #<?php echo esc_attr($id); ?> .column-3.lazy {
                                            background-image: none;
                                            opacity: 0;
                                            transition: .3s ease-in-out;
                                        }
                                    <?php endif; ?>

                                    @media only screen and (max-width: 767px) {
                                        #<?php echo esc_attr($id); ?> .column-3 {
                                            background-image: url('<?php echo $column_3_background_image["sizes"]["medium"]; ?>');
                                            <?php if($column_3_h_align && $column_3_v_align): ?>
                                                background-position: <?php echo $column_3_h_align; ?> <?php echo $column_3_v_align; ?>;
                                            <?php endif; ?>
                                        }
                                    }
                                </style>
                            <?php endif; ?>

                            <div class="container column-3 <?php echo $column_3_cta_valign; ?> <?php echo $column_3_cta_halign; ?> <?php echo $column_3_background_type; ?> lazy">
                                <div class="cta-content-wrap<?php if( $column_3_style_type == 'solid' ) : ?> <?php echo $column_3_style_type; ?><?php endif; ?> <?php echo $column_3_cta_style; ?> <?php if($column_3_style_colour != 'none'): ?> <?php echo $column_3_style_colour; ?><?php endif; ?>" data-aos="fade-up" data-aos-delay="200" data-aos-mirror="true">
                                    <?php if( $column_3_cta_heading ) : ?>
                                        <h3><?php echo $column_3_cta_heading; ?></h3>
                                    <?php endif; ?>
                                    <?php if( $column_3_cta_text ) : ?>
                                        <p><?php echo $column_3_cta_text; ?></p>
                                    <?php endif; ?>
                                    <?php if( $column_3_cta_link ) : ?>
                                        <a href="<?php echo $column_3_cta_link; ?>" class="btn btn-<?php if ($column_3_cta_style == 'cta-style-transparent-dark'): ?>secondary<?php else: ?>primary<?php endif; ?>" target="<?php echo $column_3_cta_link_target; ?>"><?php echo $column_3_cta_link_text; ?></a>
                                    <?php endif; ?>
                                </div>

                                <?php if($column_3_background_type == 'video'): ?>
                                    <video preload="none" muted loop playsInline <?php if($column_3_h_align && $column_3_v_align): ?> style="background-image: url('<?php echo $column_3_background_video_poster["sizes"]["large"]; ?>'); background-size: cover; object-position: <?php echo $column_3_h_align; ?> <?php echo $column_3_v_align; ?>;"<?php endif; ?>>
                                        <source src="<?php echo $column_3_background_video_file['url']; ?>" type="video/mp4" />
                                    </video>
                                <?php endif; ?>
                                <?php if($column_3_style_type == 'overlay' && $column_3_style_colour != 'none'): ?>
                                    <div class="overlay <?php echo $column_3_style_colour; ?> <?php echo $column_3_overlay_height; ?>"></div>
                                <?php endif; ?>
                            </div>
                        <?php endwhile;
                    endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php endif; ?>