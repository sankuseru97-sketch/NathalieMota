<?php
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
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
            <ul>
                <li><a href="<?php echo home_url('/'); ?>">ACCUEIL</a></li>
                <li><a href="<?php echo home_url('/a-propos'); ?>">À PROPOS</a></li>
                <li><a href="<?php echo home_url('/contact'); ?>">CONTACT</a></li>
            </ul>
        </nav>
    </header>
