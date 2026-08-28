            </main>
            <footer class="scene-element scene-element--fadein">
                <div class="footer-upper">
                    <div class="container">
                        <div class="row">
                            <div class="col col-12">
                                <div class="logo">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" loading="lazy" alt="VOAAC" height="36">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <?php if(wp_get_nav_menu_items(get_nav_menu_locations()['footer1'])): ?>
                                <div class="col col-sm-12 col-md-4">
                                    <?php
                                        wp_nav_menu( array(
                                            'theme_location'    => 'footer1',
                                            'depth'             => 1,
                                            'menu_class'        => 'navbar-nav footer-nav',
                                            'walker' => new VOAAC_Nav_Walker()
                                        ) );
                                    ?>
                                </div>
                            <?php endif; ?>
                            <?php if(wp_get_nav_menu_items(get_nav_menu_locations()['footer2'])): ?>
                                <div class="col col-sm-12 col-md-4">
                                    <?php
                                        wp_nav_menu( array(
                                            'theme_location'    => 'footer2',
                                            'depth'             => 1,
                                            'menu_class'        => 'navbar-nav footer-nav',
                                            'walker' => new VOAAC_Nav_Walker()
                                        ) );
                                    ?>
                                </div>
                            <?php endif; ?>
                            <?php if(wp_get_nav_menu_items(get_nav_menu_locations()['footer3'])): ?>
                                <div class="col col-sm-12 col-md-4">
                                    <?php
                                        wp_nav_menu( array(
                                            'theme_location'    => 'footer3',
                                            'depth'             => 1,
                                            'menu_class'        => 'navbar-nav footer-nav',
                                            'walker' => new VOAAC_Nav_Walker()
                                        ) );
                                    ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="footer-lower">
                    <div class="container">
                        <div class="row">
                            <div class="col-2">
                            </div>
                            <div class="col-8 branding">
                                <div class="content-wrap">
                                    <p class="strapline"><?php echo get_field('theme_options_footer_strapline', 'option'); ?></p>
                                    <p class="copyright">&copy; <?php echo get_field('theme_options_footer_copyright', 'option'); ?></p>
                                </div>
                            </div>
                            <div class="col-2 social">
                                <div class="content-wrap">
                                    <?php if(get_field('theme_options_social_facebook', 'option') ): ?>
                                        <span class="facebook"><a href="<?php echo get_field('theme_options_social_facebook', 'option'); ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></span>
                                    <?php endif; ?>
                                    <?php if(get_field('theme_options_social_facebook', 'option') ): ?>
                                        <span class="instagram"><a href="<?php echo get_field('theme_options_social_instagram', 'option'); ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
</div>
<?php get_template_part('template-parts/seven-rooms-widget'); ?>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src='<?php echo get_template_directory_uri(); ?>/dist/js/script.<?php echo filemtime(get_template_directory().'/dist/js/script.min.js'); ?>.min.js' type="text/javascript"></script>
<script>
    AOS.init({
        // Global settings:
        disable: false, // accepts following values: 'phone', 'tablet', 'mobile', boolean, expression or function
        startEvent: 'DOMContentLoaded', // name of the event dispatched on the document, that AOS should initialize on
        initClassName: 'aos-init', // class applied after initialization
        animatedClassName: 'aos-animate', // class applied on animation
        useClassNames: false, // if true, will add content of `data-aos` as classes on scroll
        disableMutationObserver: false, // disables automatic mutations' detections (advanced)
        debounceDelay: 50, // the delay on debounce used while resizing window (advanced)
        throttleDelay: 99, // the delay on throttle used while scrolling the page (advanced)

        // Settings that can be overridden on per-element basis, by `data-aos-*` attributes:
        offset: 200, // offset (in px) from the original trigger point
        delay: 0, // values from 0 to 3000, with step 50ms
        duration: 1000, // values from 0 to 3000, with step 50ms
        easing: 'ease', // default easing for AOS animations
        once: false, // whether animation should happen only once - while scrolling down
        mirror: false, // whether elements should animate out while scrolling past them
        anchorPlacement: 'top-bottom', // defines which position of the element regarding to window should trigger the animation
    });
</script>
<?php wp_footer(); ?>
</html>
