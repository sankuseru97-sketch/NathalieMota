<?php
function nathalie_mota_setup() {
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    ));

    add_theme_support('title-tag');
}

add_action('after_setup_theme', 'nathalie_mota_setup');