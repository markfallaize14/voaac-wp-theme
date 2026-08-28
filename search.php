<?php get_header(); ?>

<?php
    if (have_posts()): ?>
        <section class="search-results">
            <div class="section-content">
                <div class="container">
                    <div class="row search-results">
                        <?php 
                        /* Start the Loop */
                        while (have_posts()):
                            the_post();

                            get_template_part('template-parts/content/content', 'search');
                        endwhile; ?>
                    </div>
                    <div class="row pagination">
                        <div class="col">
                            <?php numeric_pagination(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php get_footer(); ?>