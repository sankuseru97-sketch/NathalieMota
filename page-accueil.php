<?php
/*
Template Name: Page accueil
Template Post Type: page
*/

get_header(); ?>

<main class="site-main">

    <!-- ============================
         HERO
         Affiche l'image choisie par l'admin (champ SCF "hero_image"),
         ou à défaut la photo paysage la plus récente du catalogue.
    ============================= -->
    <section class="hero">

        <?php $hero_image_id = get_field('hero_image'); ?>

        <?php if ($hero_image_id) : ?>

            <!-- Cas 1 : image choisie manuellement dans l'admin -->
            <div class="hero__image">
                <?php echo wp_get_attachment_image($hero_image_id, 'full'); ?>
            </div>

            <h1 class="hero__title">PHOTOGRAPHE EVENT</h1>

        <?php else :

            // Cas 2 : pas d'image choisie -> on prend la photo paysage la plus récente
            $hero_query = new WP_Query(array(
                'post_type'      => 'photo',
                'posts_per_page' => 1,
                'post_status'    => 'publish',
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'format',
                        'field'    => 'slug',
                        'terms'    => 'paysage',
                    )
                ),
                'orderby' => 'date',
                'order'   => 'DESC',
            ));

            if ($hero_query->have_posts()) :
                $hero_query->the_post();
                ?>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="hero__image">
                        <?php the_post_thumbnail('full'); ?>
                    </div>

                    <h1 class="hero__title">PHOTOGRAPHE EVENT</h1>
                <?php endif; ?>

                <?php
                wp_reset_postdata();
            endif;

        endif; ?>

    </section>

    <!-- ============================
         FILTRES
         Catégories et formats chargés dynamiquement depuis les
         taxonomies WordPress (get_terms) : toute nouvelle catégorie
         ou format créé dans l'admin apparaît automatiquement ici.
    ============================= -->
    <div class="filtres">

        <div class="filtres-gauche">

            <div class="select-wrapper">
                <select id="categorie">
                    <option value="">CATÉGORIES</option>
                    <?php
                    $categories = get_terms(array(
                        'taxonomy'   => 'categorie',
                        'hide_empty' => true
                    ));

                    foreach ($categories as $categorie) {
                        echo '<option value="' . $categorie->term_id . '">'
                            . mb_strtoupper($categorie->name, 'UTF-8') .
                            '</option>';
                    }
                    ?>
                </select>
                <span class="select-arrow"></span>
            </div>

            <div class="select-wrapper">
                <select id="format">
                    <option value="">FORMATS</option>
                    <?php
                    $formats = get_terms(array(
                        'taxonomy'   => 'format',
                        'hide_empty' => true
                    ));

                    foreach ($formats as $format) {
                        echo '<option value="' . $format->term_id . '">'
                            . mb_strtoupper($format->name, 'UTF-8') .
                            '</option>';
                    }
                    ?>
                </select>
                <span class="select-arrow"></span>
            </div>

        </div>

        <div class="select-wrapper">
            <select id="tri">
                <option value="">TRIER PAR</option>
                <option value="DESC">À PARTIR DES PLUS RÉCENTES</option>
                <option value="ASC">À PARTIR DES PLUS ANCIENNES</option>
            </select>
            <span class="select-arrow"></span>
        </div>

    </div>

    <!-- ============================
         GALERIE
         8 photos par défaut, complétées ensuite en AJAX
         par le bouton "Charger plus" (voir galerie.js).
    ============================= -->
    <div id="galerie">
        <?php
        $query = new WP_Query(array(
            'post_type'      => 'photo',
            'posts_per_page' => 8,
            'orderby'        => 'date',
            'order'          => 'DESC'
        ));

        while ($query->have_posts()) :
            $query->the_post();
            get_template_part('template_part/photo_block');
        endwhile;

        wp_reset_postdata();
        ?>
    </div>

    <div class="charger-plus">
        <button id="charger-plus">Charger plus</button>
    </div>

</main>

<?php get_footer(); ?>