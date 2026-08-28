<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#10171f" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_template_directory_uri(); ?>/assets/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon-16x16.png">

    <?php wp_head(); ?>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/dist/css/style.<?php echo filemtime(get_template_directory().'/dist/css/style.min.css'); ?>.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <?php get_template_part('template-parts/tracking', 'pixels'); ?>
</head>
<?php
if (is_post_type_archive('venues')) {
    $page_id = get_page_by_title('venues')->ID;
} else {
    $page_id = get_queried_object_id();
}
$header_background_type = get_field('page_settings_header_background_type', $page_id);
?>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div id="page" class="scene">
        <div id="page-outer" data-page-id="<?php echo $page_id; ?>">
            <div id="page-inner" <?php body_class($header_background_type); ?>>
                <header id="header">
                    <div class="navbar-wrapper">
                        <div class="container">
                            <nav class="navbar navbar-dark">
                                <!-- <div class="col-2 social">
                                    <?php if(get_field('theme_options_social_facebook', 'option') ): ?>
                                        <span class="facebook"><a href="<?php echo get_field('theme_options_social_facebook', 'option'); ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></span>
                                    <?php endif; ?>
                                    <?php if(get_field('theme_options_social_facebook', 'option') ): ?>
                                        <span class="instagram"><a href="<?php echo get_field('theme_options_social_instagram', 'option'); ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a></span>
                                    <?php endif; ?>
                                </div> -->
                                <div class="col-2 branding">
                                    <a href="/" class="logo">
                                        <img class="logo-light" loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="VOAAC" height="36">
                                        <img class="logo-dark" loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="VOAAC" height="36">
                                    </a>
                                </div>
                                <div class="col-9 brand-name">
                                    <span>
                                        Vale of Aylesbury Athletics Club
                                    </span>
                                </div>
                                <div class="col-1 hamburger">
                                    <div id="nav-icon">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                </div>
                            </nav>
                        </div>
                    </div>
                </header>
                <div class="nav-dropdown-wrapper">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 nav-dropdown">
                                <?php
                                wp_nav_menu( array(
                                    'theme_location'    => 'primary',
                                    'depth'             => 1,
                                    'menu_class'        => 'navbar-nav primary-nav',
                                    'walker' => new VOAAC_Nav_Walker()
                                ) );
                                ?>
                                <hr />
                                <?php
                                wp_nav_menu( array(
                                    'theme_location'    => 'secondary',
                                    'depth'             => 1,
                                    'menu_class'        => 'navbar-nav secondary-nav',
                                    'walker' => new VOAAC_Nav_Walker()
                                ) );
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                <main class="scene-element scene-element--fadeinup">
