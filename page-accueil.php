<?php
/*
Template Name: Page accueil
Template Post Type: page
*/

get_header(); ?>

<main class="site-main">
    Bonjour

<div class="filtres">

    <select id="categorie">

        <option value="">Toutes les catégories</option>

        <?php

        $categories = get_terms(array(
            'taxonomy'=>'categorie',
            'hide_empty'=>true
        ));

        foreach($categories as $categorie){

            echo '<option value="'.$categorie->term_id.'">'.$categorie->name.'</option>';

        }

        ?>

    </select>


    <select id="format">

        <option value="">Tous les formats</option>

        <?php

        $formats = get_terms(array(
            'taxonomy'=>'format',
            'hide_empty'=>true
        ));

        foreach($formats as $format){

            echo '<option value="'.$format->term_id.'">'.$format->name.'</option>';

        }

        ?>

    </select>

</div>



<div id="galerie">

<?php

$query = new WP_Query(array(

    'post_type'=>'photo',
    'posts_per_page'=>9,
    'orderby'=>'rand'

));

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

wp_reset_postdata();

?>

</div>

</main>

<?php get_footer(); ?>
