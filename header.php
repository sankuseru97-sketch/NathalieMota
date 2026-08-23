<?php
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- ============================
         HEADER DESKTOP
    ============================= -->
    <header class="site-header">

        <div class="site-branding">
            <a href="<?php echo home_url('/'); ?>" class="logo">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <span>Nathalie Mota</span>
                <?php endif; ?>
            </a>
        </div>

        <nav class="main-navigation">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,   // pas de <div> autour du <ul>
                'menu_class'     => '',      // le CSS cible déjà "main-navigation ul"
                'fallback_cb'    => false,   // n'affiche rien si aucun menu n'est créé
            ));
            ?>
        </nav>

        <button class="menu-toggle" type="button" aria-label="Ouvrir le menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </header>

    <!-- ============================
         MENU MOBILE (plein écran)
    ============================= -->
    <div class="mobile-menu">

        <div class="mobile-menu__overlay"></div>

        <div class="mobile-menu__panel">

            <div class="mobile-menu__header">

                <div class="site-branding">
                    <a href="<?php echo home_url('/'); ?>" class="logo">
                        <?php if (has_custom_logo()) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                            <span>Nathalie Mota</span>
                        <?php endif; ?>
                    </a>
                </div>

                <button class="mobile-menu__close" type="button" aria-label="Fermer le menu">
                    ×
                </button>

            </div>

            <nav class="mobile-menu__navigation">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary', // même menu que le desktop
                    'container'      => false,
                    'menu_class'     => '',
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>

        </div>

    </div>