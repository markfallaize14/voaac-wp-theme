<?php

/**
 * Custom Post Content Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during AJAX preview.
 * @param   (int|string) $post_id The post ID this block is saved to.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'menus-cpt-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'menus-cpt';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Load values
$choose_menus = get_field('menus_cpt_choose_menus');

// Check for a block preview
if( !empty($block['data']['_is_preview'])) :
    $block_preview = $block['data']['_preview_url'];

    if (getimagesize($block_preview) !== false) {
        echo '<img src="' . $block_preview . '" style="width: 100%;" />';
    } else {
        echo '<img src="' . get_template_directory_uri() . '/assets/images/blocks/default-block-preview.jpg" style="width: 100%;" />';
    }

else : ?>

<div id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($className); ?>">
    <?php if (is_array($choose_menus)): ?>
        <?php foreach( $choose_menus as $menu ):

                $menu_id = $menu->ID;
                $menu_title = $menu->post_title; ?>

                <div class="section-content menu-heading">
                    <div class="container">
                        <div class="row">
                            <?php
                            $pdf_menu = get_field('upload_pdf', $menu_id);
                            if($pdf_menu) : ?>
                                <div class="col-sm-12 col-md-4 menu-pdf">
                                    <a href="<?php echo $pdf_menu; ?>" class="btn btn-secondary" target="_blank">Download PDF</a>
                                </div>
                                <div class="col-sm-12 col-md-4 menu-title">
                                    <h3 class="font001"><?php echo $menu_title; ?></h3>
                                </div>
                                <div class="col-sm-12 col-md-4">
                                </div>
                            <?php else: ?>
                                <div class="col-sm-12 menu-title">
                                    <h3 class="font001"><?php echo $menu_title; ?></h3>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <section>
                    <div class="section-content menu-description">
                        <div class="container">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="description">
                                        <?php echo get_field('description', $menu_id); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="menu-filter-section">
                    <div class="section-content menu-filters">
                        <div class="container">
                            <div class="row">
                                <div class="col-sm-12 menu-filter">
                                    <div id="menu-filter"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <?php if( have_rows('html_menu', $menu_id) ): ?>
                    <?php while( have_rows('html_menu', $menu_id) ) : the_row(); ?>
                        <div class="section-content menu-section">
                            <div class="container">
                                <div class="row accordion">
                                    <div class="col-sm-12 section-name">
                                        <h4 class="font001"><?php the_sub_field('section_name', $menu_id); ?> (<span class="item-count"><?php echo count(get_sub_field('add_menu_items', $menu_id)); ?></span>)</h4>
                                    </div>
                                </div>
                                <?php if( have_rows('add_menu_items', $menu_id) ): ?>
                                    <div class="row panel">
                                        <?php while( have_rows('add_menu_items', $menu_id) ) : the_row();
                                            if( have_rows('menu__add_menu_items__dietary', $menu_id) ):
                                                while( have_rows('menu__add_menu_items__dietary', $menu_id) ) : the_row();
                                                    $item_dietary_information = get_sub_field('dietary_information', $menu_id);
                                                    // Grab dietary info and add as comma separated values to data attr
                                                    if(!empty($item_dietary_information)):
                                                        $filter_attributes = '';
                                                        foreach($item_dietary_information as $dietary_info ):
                                                            $filter_attributes .= $dietary_info . ',';
                                                        endforeach;
                                                        $filter_attributes = trim($filter_attributes, ',');
                                                    endif;
                                                endwhile;
                                            endif;
                                            ?>
                                            <div class="col-sm-12 menu-item"<?php if(!empty($item_dietary_information)): ?> data-filters="<?php echo $filter_attributes; ?>"<?php endif; ?>>
                                                <?php if( have_rows('menu__add_menu_items__title_description', $menu_id) ):
                                                    while( have_rows('menu__add_menu_items__title_description', $menu_id) ) : the_row(); ?>
                                                        <div class="title">
                                                            <h5><?php the_sub_field('title', $menu_id); ?></h5>
                                                        </div>
                                                    <?php endwhile;
                                                endif; ?>

                                                <?php if( have_rows('menu__add_menu_items__pricing', $menu_id) ):
                                                    while( have_rows('menu__add_menu_items__pricing', $menu_id) ) : the_row(); 
                                                        $item_price_option = get_sub_field('price_option', $menu_id);
                                                        $item_price = get_sub_field('price', $menu_id); ?>
                                                        <div class="pricing">
                                                            <?php if(($item_price_option == 'individual')): ?>
                                                                <?php if (strlen($item_price) > 0): ?>
                                                                    <span>&pound;<?php echo esc_html($item_price); ?></span>
                                                                <?php endif; ?>
                                                            <?php elseif(($item_price_option == 'multiple')):
                                                                if (have_rows('price_list')): ?>
                                                                    <?php while (have_rows('price_list', $menu_id)): the_row(); ?>
                                                                        <span><b><?php the_sub_field('quantity', $menu_id); ?></b> - &pound;<?php the_sub_field('price', $menu_id); ?></span>
                                                                    <?php endwhile; ?>
                                                                <?php endif;  ?>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endwhile;
                                                endif; ?>

                                                <?php if( have_rows('menu__add_menu_items__title_description', $menu_id) ):
                                                    while( have_rows('menu__add_menu_items__title_description', $menu_id) ) : the_row(); ?>
                                                        <div class="description">
                                                            <p><?php the_sub_field('description', $menu_id); ?></p>
                                                        </div>
                                                    <?php endwhile;
                                                endif; ?>

                                                <?php if( have_rows('menu__add_menu_items__dietary', $menu_id) ):
                                                    while( have_rows('menu__add_menu_items__dietary', $menu_id) ) : the_row(); 
                                                        $item_calorie_information = get_sub_field('calorie_information', $menu_id);
                                                        $item_dietary_information = get_sub_field('dietary_information', $menu_id); ?>
                                                        <div class="dietary-info">
                                                            <?php if($item_dietary_information): ?>
                                                                <?php foreach($item_dietary_information as $dietary_info ): ?>
                                                                    <span><?php echo $dietary_info; ?></span>
                                                                <?php endforeach; ?>
                                                            <?php endif; ?>
                                                            <?php if ($item_calorie_information): ?>
                                                                <span><?php echo esc_html($item_calorie_information); ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endwhile;
                                                endif; ?>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="section-content menu-heading">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 menu-title">
                        <h3 class="font001">Menu</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-content menu-placeholder">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 placeholder-text">
                        <p>No menus selected. Please select a menu.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>