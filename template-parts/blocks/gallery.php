<?php

/**
 * Gallery Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'gallery-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'gallery';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values and passing defaults.
$gallery_heading = get_field('gallery_heading');
$gallery_columns = get_field('gallery_column_number');
if($gallery_columns == 2) {
    $column_classes = 'col-6 col-sm-6';
} elseif($gallery_columns == 3) {
    $column_classes = 'col-4 col-sm-4';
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
        <?php if($gallery_heading) : ?>
            <div class="row">
                <div class="col-sm section-heading">
                    <h2 class="font002"><?php echo $gallery_heading; ?></h2>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col gallery-col <?php echo $column_classes; ?>" data-aos="fade-right">
                <?php

                if( have_rows('gallery_column_1') ):

                    while( have_rows('gallery_column_1') ) : the_row();

                        $image_count = get_sub_field('gallery_column_1_image_number');
                        $image_layout = get_sub_field('gallery_column_1_image_layout');
                        if($image_count == 1) {
                            $image_class = 'single';
                        } elseif($image_count == 2) {
                            $image_class = 'multiple';
                        }

                        if( have_rows('gallery_column_1_image_1') ):
                            while( have_rows('gallery_column_1_image_1') ) : the_row();

                                if( have_rows('gallery_column_1_image_1_alignment') ):
                                    while( have_rows('gallery_column_1_image_1_alignment') ) : the_row();
                                        $h_align = get_sub_field('gallery_column_1_image_1_halign');
                                        $v_align = get_sub_field('gallery_column_1_image_1_valign');
                                    endwhile;
                                endif;

                                $image = get_sub_field('gallery_column_1_image_1_image'); ?>
                                <div class="gallery-image <?php echo $image_class; ?> <?php echo $image_layout; ?>" style="background-image: url('<?php echo $image["sizes"]["large"]; ?>'); background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;">
                                    <a href="#gallery<?php echo $image["ID"]; ?>" class="gallery-link" data-lity></a>
                                    <div id="gallery<?php echo $image["ID"]; ?>" class="gallery-lity lity-hide">
                                        <img src="<?php echo $image["sizes"]["large"]; ?>" loading="lazy" />
                                    </div>
                                </div>
                            <?php endwhile;
                        endif;

                        if($image_count == 2):
                            if( have_rows('gallery_column_1_image_2') ):
                                while( have_rows('gallery_column_1_image_2') ) : the_row();
                                    
                                    if( have_rows('gallery_column_1_image_2_alignment') ):
                                        while( have_rows('gallery_column_1_image_2_alignment') ) : the_row();
                                            $h_align = get_sub_field('gallery_column_1_image_2_halign');
                                            $v_align = get_sub_field('gallery_column_1_image_2_valign');
                                        endwhile;
                                    endif;
    
                                    $image = get_sub_field('gallery_column_1_image_2_image'); ?>
                                    <div class="gallery-image <?php echo $image_class; ?> <?php echo $image_layout; ?>" style="background-image: url('<?php echo $image["sizes"]["large"]; ?>'); background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;">
                                        <a href="#gallery<?php echo $image["ID"]; ?>" class="gallery-link" data-lity></a>
                                        <div id="gallery<?php echo $image["ID"]; ?>" class="gallery-lity lity-hide">
                                            <img src="<?php echo $image["sizes"]["large"]; ?>" loading="lazy" />
                                        </div>
                                    </div>
                                <?php endwhile;
                            endif;
                        endif;
                    endwhile;
                endif; ?>
            </div>
            <div class="col gallery-col <?php echo $column_classes; ?>"<?php if($gallery_columns == 2): ?> data-aos="fade-left"<?php elseif($gallery_columns == 3): ?> data-aos="fade-up"<?php endif; ?>>
                <?php

                if( have_rows('gallery_column_2') ):

                    while( have_rows('gallery_column_2') ) : the_row();

                        $image_count = get_sub_field('gallery_column_2_image_number');
                        $image_layout = get_sub_field('gallery_column_2_image_layout');
                        if($image_count == 1) {
                            $image_class = 'single';
                        } elseif($image_count == 2) {
                            $image_class = 'multiple';
                        }

                        if( have_rows('gallery_column_2_image_1') ):
                            while( have_rows('gallery_column_2_image_1') ) : the_row();

                                if( have_rows('gallery_column_2_image_1_alignment') ):
                                    while( have_rows('gallery_column_2_image_1_alignment') ) : the_row();
                                        $h_align = get_sub_field('gallery_column_2_image_1_halign');
                                        $v_align = get_sub_field('gallery_column_2_image_1_valign');
                                    endwhile;
                                endif;

                                $image = get_sub_field('gallery_column_2_image_1_image'); ?>
                                <div class="gallery-image <?php echo $image_class; ?> <?php echo $image_layout; ?>" style="background-image: url('<?php echo $image["sizes"]["large"]; ?>'); background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;">
                                    <a href="#gallery<?php echo $image["ID"]; ?>" class="gallery-link" data-lity></a>
                                    <div id="gallery<?php echo $image["ID"]; ?>" class="gallery-lity lity-hide">
                                        <img src="<?php echo $image["sizes"]["large"]; ?>" loading="lazy" />
                                    </div>
                                </div>
                            <?php endwhile;
                        endif;

                        if($image_count == 2):
                            if( have_rows('gallery_column_2_image_2') ):
                                while( have_rows('gallery_column_2_image_2') ) : the_row();
                                    
                                    if( have_rows('gallery_column_2_image_2_alignment') ):
                                        while( have_rows('gallery_column_2_image_2_alignment') ) : the_row();
                                            $h_align = get_sub_field('gallery_column_2_image_2_halign');
                                            $v_align = get_sub_field('gallery_column_2_image_2_valign');
                                        endwhile;
                                    endif;
    
                                    $image = get_sub_field('gallery_column_2_image_2_image'); ?>
                                    <div class="gallery-image <?php echo $image_class; ?> <?php echo $image_layout; ?>" style="background-image: url('<?php echo $image["sizes"]["large"]; ?>'); background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;">
                                        <a href="#gallery<?php echo $image["ID"]; ?>" class="gallery-link" data-lity></a>
                                        <div id="gallery<?php echo $image["ID"]; ?>" class="gallery-lity lity-hide">
                                            <img src="<?php echo $image["sizes"]["large"]; ?>" loading="lazy" />
                                        </div>
                                    </div>
                                <?php endwhile;
                            endif;
                        endif;

                    endwhile;
                endif; ?>
            </div>
            <?php if($gallery_columns == 3): ?>
                <div class="col gallery-col <?php echo $column_classes; ?>" data-aos="fade-left">
                    <?php

                    if( have_rows('gallery_column_3') ):

                        while( have_rows('gallery_column_3') ) : the_row();

                            $image_count = get_sub_field('gallery_column_3_image_number');
                            $image_layout = get_sub_field('gallery_column_3_image_layout');
                            if($image_count == 1) {
                                $image_class = 'single';
                            } elseif($image_count == 2) {
                                $image_class = 'multiple';
                            }

                            if( have_rows('gallery_column_3_image_1') ):
                                while( have_rows('gallery_column_3_image_1') ) : the_row();

                                    if( have_rows('gallery_column_3_image_1_alignment') ):
                                        while( have_rows('gallery_column_3_image_1_alignment') ) : the_row();
                                            $h_align = get_sub_field('gallery_column_3_image_1_halign');
                                            $v_align = get_sub_field('gallery_column_3_image_1_valign');
                                        endwhile;
                                    endif;

                                    $image = get_sub_field('gallery_column_3_image_1_image'); ?>
                                    <div class="gallery-image <?php echo $image_class; ?> <?php echo $image_layout; ?>" style="background-image: url('<?php echo $image["sizes"]["large"]; ?>'); background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;">
                                        <a href="#gallery<?php echo $image["ID"]; ?>" class="gallery-link" data-lity></a>
                                        <div id="gallery<?php echo $image["ID"]; ?>" class="gallery-lity lity-hide">
                                            <img src="<?php echo $image["sizes"]["large"]; ?>" loading="lazy" />
                                        </div>
                                    </div>
                                <?php endwhile;
                            endif;

                            if($image_count == 2):
                                if( have_rows('gallery_column_3_image_2') ):
                                    while( have_rows('gallery_column_3_image_2') ) : the_row();
                                        
                                        if( have_rows('gallery_column_3_image_2_alignment') ):
                                            while( have_rows('gallery_column_3_image_2_alignment') ) : the_row();
                                                $h_align = get_sub_field('gallery_column_3_image_2_halign');
                                                $v_align = get_sub_field('gallery_column_3_image_2_valign');
                                            endwhile;
                                        endif;
    
                                        $image = get_sub_field('gallery_column_3_image_2_image'); ?>
                                        <div class="gallery-image <?php echo $image_class; ?> <?php echo $image_layout; ?>" style="background-image: url('<?php echo $image["sizes"]["large"]; ?>'); background-position: <?php echo $h_align; ?> <?php echo $v_align; ?>;">
                                            <a href="#gallery<?php echo $image["ID"]; ?>" class="gallery-link" data-lity></a>
                                            <div id="gallery<?php echo $image["ID"]; ?>" class="gallery-lity lity-hide">
                                                <img src="<?php echo $image["sizes"]["large"]; ?>" loading="lazy" />
                                            </div>
                                        </div>
                                    <?php endwhile;
                                endif;
                            endif;

                        endwhile;
                    endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php endif; ?>