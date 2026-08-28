<?php get_header(); ?>

<?php
    if (have_posts()):

        if (is_home() && !is_front_page()): ?>
            <section>
                <div class="section-content">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12 post-title">
                                <h1 class="page-title"><?php single_post_title(); ?></h1>
                            </div>
                        </div>
                    </div> 
                </div>
            </section>
        <?php
        endif;

        if (get_post_type()) : 
            if (get_post_type() == 'menus') : ?>
                <section>
                    <div class="section-content">
                        <div class="container">
                            <div class="row menu-list">
                                <?php 
                                /* Start the Loop */
                                while (have_posts()):
                                    the_post();

                                    get_template_part('template-parts/content/content', get_post_type());
                                endwhile; ?>
                            </div>
                        </div>
                    </div>
                </section>
            <?php else : ?>
                <?php
                    /* Start the Loop */
                    while (have_posts()):
                        the_post();

                        get_template_part('template-parts/content/content', get_post_type());
                    endwhile; ?>
            <?php endif;
        else:

        get_template_part('template-parts/content/content', 'none');

        endif;

    endif;
?>

<?php get_footer(); ?>