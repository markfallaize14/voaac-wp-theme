<?php get_header(); the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <section>
        <div class="section-content">
            <?php the_content(); ?>
        </div>
    </section>

    <section>
        <div class="section-content menu-heading">
            <div class="container">
                <div class="row">
                    <?php
                    $pdf_menu = get_field('upload_pdf');
                    if($pdf_menu) : ?>
                        <div class="col-sm-12 col-md-4 menu-pdf">
                            <a href="<?php echo $pdf_menu; ?>" class="btn btn-secondary" target="_blank">Download PDF</a>
                        </div>
                        <div class="col-sm-12 col-md-4 menu-title">
                            <h1 class="font001"><?php the_title(); ?></h1>
                        </div>
                        <div class="col-sm-12 col-md-4">
                        </div>
                    <?php else: ?>
                        <div class="col-sm-12 menu-title">
                            <h1 class="font001"><?php the_title(); ?></h1>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="section-content menu-description">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="description">
                            <?php echo get_field('description'); ?>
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

    <?php
    if( have_rows('html_menu') ): ?>
        <section>
            <?php while( have_rows('html_menu') ) : the_row(); ?>
                <div class="section-content menu-section">
                    <div class="container">
                        <div class="row accordion">
                            <div class="col-sm-12 section-name">
                                <h4 class="font001"><?php the_sub_field('section_name'); ?> (<span class="item-count"><?php echo count(get_sub_field('add_menu_items')); ?></span>)</h4>
                            </div>
                        </div>
                        <?php if( have_rows('add_menu_items') ): ?>
                            <div class="row panel">
                                <?php while( have_rows('add_menu_items') ) : the_row();
                                    if( have_rows('menu__add_menu_items__dietary') ):
                                        while( have_rows('menu__add_menu_items__dietary') ) : the_row();
                                            $item_dietary_information = get_sub_field('dietary_information');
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
                                        <?php if( have_rows('menu__add_menu_items__title_description') ):
                                            while( have_rows('menu__add_menu_items__title_description') ) : the_row(); ?>
                                                <div class="title">
                                                    <h5><?php the_sub_field('title'); ?></h5>
                                                </div>
                                            <?php endwhile;
                                        endif; ?>

                                        <?php if( have_rows('menu__add_menu_items__pricing') ):
                                            while( have_rows('menu__add_menu_items__pricing') ) : the_row(); 
                                                $item_price_option = get_sub_field('price_option');
                                                $item_price = get_sub_field('price'); ?>
                                                <div class="pricing">
                                                    <?php if(($item_price_option == 'individual')): ?>
                                                        <?php if (strlen($item_price) > 0): ?>
                                                            <span>&pound;<?php echo esc_html($item_price); ?></span>
                                                        <?php endif; ?>
                                                    <?php elseif(($item_price_option == 'multiple')):
                                                        if (have_rows('price_list')): ?>
                                                            <?php while (have_rows('price_list')): the_row(); ?>
                                                                <span><b><?php the_sub_field('quantity'); ?></b> - &pound;<?php the_sub_field('price'); ?></span>
                                                            <?php endwhile; ?>
                                                        <?php endif;  ?>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endwhile;
                                        endif; ?>

                                        <?php if( have_rows('menu__add_menu_items__title_description') ):
                                            while( have_rows('menu__add_menu_items__title_description') ) : the_row(); ?>
                                                <div class="description">
                                                    <p><?php the_sub_field('description'); ?></p>
                                                </div>
                                            <?php endwhile;
                                        endif; ?>

                                        <?php if( have_rows('menu__add_menu_items__dietary') ):
                                            while( have_rows('menu__add_menu_items__dietary') ) : the_row(); 
                                                $item_calorie_information = get_sub_field('calorie_information');
                                                $item_dietary_information = get_sub_field('dietary_information'); ?>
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
        </section>
    <?php endif; ?>
</article>
<?php
get_footer();