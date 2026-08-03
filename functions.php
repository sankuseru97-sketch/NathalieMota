<?php
// Configuration du thème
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

// Chargement des assets CSS et JS
function nathalie_mota_enqueue_assets() {
    wp_enqueue_style('nathalie-mota-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
    wp_enqueue_script('nathalie-mota-scripts', get_template_directory_uri() . '/js/scripts.js', array(), '1.0', true);
}

add_action('wp_enqueue_scripts', 'nathalie_mota_enqueue_assets');








/* Chargement du script */

add_action('wp_enqueue_scripts', 'galerie_scripts');

function galerie_scripts() {

    wp_enqueue_script(
        'galerie',
        get_template_directory_uri().'/js/galerie.js',
        array('jquery'),
        null,
        true
    );

    wp_localize_script('galerie', 'ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}


/* AJAX */

add_action('wp_ajax_filtrer_photos','filtrer_photos');
add_action('wp_ajax_nopriv_filtrer_photos','filtrer_photos');

function filtrer_photos(){

    $tax_query = array('relation'=>'AND');

    if(!empty($_POST['categorie'])){

        $tax_query[] = array(
            'taxonomy' => 'categorie',
            'field'    => 'term_id',
            'terms'    => intval($_POST['categorie'])
        );

    }

    if(!empty($_POST['format'])){

        $tax_query[] = array(
            'taxonomy' => 'format',
            'field'    => 'term_id',
            'terms'    => intval($_POST['format'])
        );

    }

    $args = array(
        'post_type'      => 'photo',
        'posts_per_page' => 9,
        'post_status'    => 'publish'
    );

    if(count($tax_query)>1){
        $args['tax_query']=$tax_query;
    }

    $query = new WP_Query($args);

    if($query->have_posts()) :

        while($query->have_posts()) :
            $query->the_post();
            ?>

            <article class="photo">

                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('medium'); ?>
                </a>

                <h3><?php the_title(); ?></h3>

            </article>

            <?php

        endwhile;

    else :

        echo "<p>Aucune photo.</p>";

    endif;

    wp_reset_postdata();

    wp_die();

}