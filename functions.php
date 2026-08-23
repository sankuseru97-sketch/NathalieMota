<?php

/* =========================================
   CONFIGURATION DU THÈME
========================================= */

function nathalie_mota_setup() {

    // Active le logo personnalisable depuis l'admin (Apparence > Personnaliser)
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    ));

    add_theme_support('title-tag');

    // Déclare l'emplacement de menu "primary", utilisé en desktop et mobile
    register_nav_menus(array(
        'primary' => 'Menu principal',
    ));
}
add_action('after_setup_theme', 'nathalie_mota_setup');

// Active les images mises en avant (obligatoire pour the_post_thumbnail)
add_theme_support('post-thumbnails');


/* =========================================
   TAILLES D'IMAGE PERSONNALISÉES
========================================= */

function nathalie_mota_image_sizes() {
    // Format carré utilisé dans la galerie et les photos apparentées
    add_image_size('galerie-photo', 600, 600, true);
}
add_action('after_setup_theme', 'nathalie_mota_image_sizes');


/* =========================================
   MENU : attribut data-open-modal sur "Contact"
========================================= */

// Ajoute automatiquement data-open-modal sur les liens de menu ayant la classe "contact-trigger"
// (la classe se met sur le <li> depuis l'admin, mais on cible bien le <a> ici via $atts)
function nathalie_mota_menu_link_attributes($atts, $item) {

    $classes = $item->classes;

    if (in_array('contact-trigger', $classes)) {
        // Valeur non-vide obligatoire : WordPress ignore silencieusement
        // les attributs avec une valeur vide ('') via son test empty().
        $atts['data-open-modal'] = 'true';
    }

    return $atts;
}
add_filter('nav_menu_link_attributes', 'nathalie_mota_menu_link_attributes', 10, 2);


/* =========================================
   CHARGEMENT DES ASSETS (CSS / JS)
========================================= */

function nathalie_mota_enqueue_assets() {
    wp_enqueue_style('nathalie-mota-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
    wp_enqueue_script('nathalie-mota-scripts', get_template_directory_uri() . '/js/scripts.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'nathalie_mota_enqueue_assets');

function nathalie_mota_google_fonts() {
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap',
        array(),
        null
    );
}
add_action('wp_enqueue_scripts', 'nathalie_mota_google_fonts');

function galerie_scripts() {

    wp_enqueue_script(
        'galerie',
        get_template_directory_uri() . '/js/galerie.js',
        array('jquery'),
        null,
        true
    );

    // Fournit l'URL admin-ajax.php au JS (galerie.js) pour les appels AJAX
    wp_localize_script('galerie', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'galerie_scripts');

function lightbox_scripts() {

    wp_enqueue_script(
        'lightbox',
        get_template_directory_uri() . '/js/lightbox.js',
        array('jquery'),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'lightbox_scripts');


/* =========================================
   GREEN CODE : optimisation des images
========================================= */

// Réduit la dimension maximale des images à l'upload (au lieu de 2560px par défaut)
add_filter('big_image_size_threshold', function() {
    return 1920;
});

// Réduit la qualité de compression JPEG (82% par défaut → 75%)
add_filter('jpeg_quality', function() {
    return 75;
});


/* =========================================
   AJAX : filtres de la galerie
========================================= */

add_action('wp_ajax_filtrer_photos', 'filtrer_photos');
add_action('wp_ajax_nopriv_filtrer_photos', 'filtrer_photos');

function filtrer_photos() {

    $tax_query = array('relation' => 'AND');

    if (!empty($_POST['categorie'])) {
        $tax_query[] = array(
            'taxonomy' => 'categorie',
            'field'    => 'term_id',
            'terms'    => intval($_POST['categorie'])
        );
    }

    if (!empty($_POST['format'])) {
        $tax_query[] = array(
            'taxonomy' => 'format',
            'field'    => 'term_id',
            'terms'    => intval($_POST['format'])
        );
    }

    $order = 'DESC';
    if (!empty($_POST['tri']) && $_POST['tri'] === 'ASC') {
        $order = 'ASC';
    }

    $args = array(
        'post_type'      => 'photo',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => $order,
        'paged'          => 1 // toujours la 1ère page : un changement de filtre repart de zéro
    );

    if (count($tax_query) > 1) {
        $args['tax_query'] = $tax_query;
    }

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()) :
        while ($query->have_posts()) :
            $query->the_post();
            get_template_part('template_part/photo_block');
        endwhile;
    else :
        echo "<p>Aucune photo.</p>";
    endif;

    wp_reset_postdata();

    $html = ob_get_clean();

    wp_send_json_success(array(
        'html'     => $html,
        'has_more' => ($query->max_num_pages > 1)
    ));
}


/* =========================================
   AJAX : pagination "Charger plus"
========================================= */

add_action('wp_ajax_charger_plus', 'charger_plus');
add_action('wp_ajax_nopriv_charger_plus', 'charger_plus');

function charger_plus() {

    $paged = intval($_POST['page']);

    $tax_query = array('relation' => 'AND');

    if (!empty($_POST['categorie'])) {
        $tax_query[] = array(
            'taxonomy' => 'categorie',
            'field'    => 'term_id',
            'terms'    => intval($_POST['categorie'])
        );
    }

    if (!empty($_POST['format'])) {
        $tax_query[] = array(
            'taxonomy' => 'format',
            'field'    => 'term_id',
            'terms'    => intval($_POST['format'])
        );
    }

    $order = 'DESC';
    if (!empty($_POST['tri']) && $_POST['tri'] === 'ASC') {
        $order = 'ASC';
    }

    $args = array(
        'post_type'      => 'photo',
        'posts_per_page' => 8,
        'paged'          => $paged,
        'orderby'        => 'date',
        'order'          => $order,
        'post_status'    => 'publish'
    );

    if (count($tax_query) > 1) {
        $args['tax_query'] = $tax_query;
    }

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            get_template_part('template_part/photo_block');
        }
    }

    wp_reset_postdata();

    $html = ob_get_clean();

    wp_send_json_success(array(
        'html'     => $html,
        'has_more' => ($paged < $query->max_num_pages)
    ));
}