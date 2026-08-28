<?php get_header(); the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <section>
        <div class="section-content">
            <?php the_content(); ?>
        </div>
    </section>
</article>
<?php
get_footer();