<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package voaac
 */

get_header();
?>

<?php
    while (have_posts()):
        the_post();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <section>
        <div class="section-content">
            <?php the_content(); ?>
        </div>
    </section>

<?php
    if ( comments_open() || get_comments_number() ) : ?>
        <section>
            <div class="section-content">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12 comments-content">
                            <?php comments_template(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif;

    endwhile;
?>

    <section>
        <div class="section-content">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 post-navigation">
                    <?php
                        the_post_navigation(array(
                            'prev_text' => __( 'prev post: %title' ),
                            'next_text' => __( 'next post: %title' ),
                            'in_same_term' => true,
                            'taxonomy' => __( 'post_tag' ),
                            'screen_reader_text' => __( 'Continue Reading' ),
                        ) );
                    ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

</article>
<?php
get_footer();
