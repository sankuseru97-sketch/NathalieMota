<?php get_header(); ?>

<main class="site-main">

<?php while (have_posts()) : the_post(); ?>

    <!-- ============================
         ZONE DE CONTENU
         Bloc infos (50%) + photo en grand format (50%)
    ============================= -->
    <section class="single-photo">

        <div class="single-photo__infos">

            <h1><?php the_title(); ?></h1>

            <p><strong>RÉFÉRENCE :</strong> <?php the_field('reference'); ?></p>

            <p><strong>CATÉGORIE :</strong>
                <?php
                $categories = get_the_terms(get_the_ID(), 'categorie');
                if ($categories) {
                    echo $categories[0]->name;
                }
                ?>
            </p>

            <p><strong>FORMAT :</strong>
                <?php
                $formats = get_the_terms(get_the_ID(), 'format');
                if ($formats) {
                    echo $formats[0]->name;
                }
                ?>
            </p>

            <p><strong>TYPE :</strong> <?php the_field('type'); ?></p>

            <!-- Date de prise de vue = date de publication WordPress -->
            <p><strong>ANNÉE :</strong> <?php echo get_the_date('Y'); ?></p>

        </div>

        <div class="single-photo__image">
            <?php the_post_thumbnail('large'); ?>
        </div>

    </section>

    <!-- ============================
         BARRE CONTACT + NAVIGATION
         À gauche : ouverture de la modale contact avec la réf. photo préremplie (scripts.js).
         À droite : navigation vers la photo précédente/suivante, basée sur
         l'ordre de publication WordPress natif (get_previous_post / get_next_post),
         comme demandé pour le tri par date de prise de vue.
    ============================= -->
    <section class="photo-contact">

        <div class="photo-contact__left">

            <p>Cette photo vous intéresse ?</p>

            <button
                class="contact-trigger"
                data-open-modal
                data-reference="<?php echo esc_attr(get_field('reference')); ?>"
            >
                Contact
            </button>

        </div>

        <div class="photo-contact__right">

            <?php
            $previous_photo = get_previous_post();
            $next_photo = get_next_post();
            ?>

            <div class="photo-navigation">

                <!-- Miniature de la photo courante, remplacée au survol par
                     celle de la photo précédente/suivante (voir .nav-thumbnail en CSS) -->
                <div class="photo-miniature">

                    <?php the_post_thumbnail('thumbnail'); ?>

                    <?php if ($previous_photo) : ?>
                        <div class="nav-thumbnail nav-thumbnail--prev">
                            <?php echo get_the_post_thumbnail($previous_photo->ID, 'thumbnail'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($next_photo) : ?>
                        <div class="nav-thumbnail nav-thumbnail--next">
                            <?php echo get_the_post_thumbnail($next_photo->ID, 'thumbnail'); ?>
                        </div>
                    <?php endif; ?>

                </div>

                <div class="photo-navigation__arrows">

                    <?php if ($previous_photo) : ?>
                        <a
                            href="<?php echo esc_url(get_permalink($previous_photo->ID)); ?>"
                            class="photo-prev"
                            aria-label="Photo précédente"
                        >←</a>
                    <?php endif; ?>

                    <?php if ($next_photo) : ?>
                        <a
                            href="<?php echo esc_url(get_permalink($next_photo->ID)); ?>"
                            class="photo-next"
                            aria-label="Photo suivante"
                        >→</a>
                    <?php endif; ?>

                </div>

            </div>

        </div>

    </section>

    <!-- ============================
         PHOTOS APPARENTÉES
         2 photos de la même catégorie, hors photo courante.
    ============================= -->
    <section class="photos-apparentees">

        <h2>VOUS AIMEREZ AUSSI</h2>

        <?php
        $categories = get_the_terms(get_the_ID(), 'categorie');

        if ($categories && !is_wp_error($categories)) :

            $categorie_id = $categories[0]->term_id;

            $photos_apparentees = new WP_Query(array(
                'post_type'      => 'photo',
                'posts_per_page' => 2,
                'post_status'    => 'publish',
                'post__not_in'   => array(get_the_ID()),
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'categorie',
                        'field'    => 'term_id',
                        'terms'    => $categorie_id,
                    )
                ),
                'orderby' => 'date',
                'order'   => 'DESC',
            ));

            if ($photos_apparentees->have_posts()) : ?>

                <div class="photos-apparentees__galerie">
                    <?php
                    while ($photos_apparentees->have_posts()) :
                        $photos_apparentees->the_post();
                        get_template_part('template_part/photo_block');
                    endwhile;
                    ?>
                </div>

            <?php endif;

            wp_reset_postdata();

        endif;
        ?>

    </section>

<?php endwhile; ?>

</main>

<?php get_footer(); ?>