<article class="photo">

    <?php if (has_post_thumbnail()) : ?>

        <!-- Taille personnalisée 600x600 (voir functions.php),
             optimisée pour l'affichage carré de la galerie -->
        <?php the_post_thumbnail('galerie-photo'); ?>

        <div class="photo-overlay">

            <!-- Œil : renvoie vers la page d'infos de la photo -->
            <a
                href="<?php the_permalink(); ?>"
                class="photo-overlay__icon photo-overlay__info"
                aria-label="Voir les informations de la photo"
            >
                👁
            </a>

            <!-- Plein écran : les data-* sont lus par lightbox.js
                 pour afficher la photo (en grande taille) dans la lightbox -->
            <button
                type="button"
                class="photo-overlay__icon photo-overlay__fullscreen"
                aria-label="Afficher la photo en plein écran"

                data-image="<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'large')); ?>"
                data-title="<?php echo esc_attr(get_the_title()); ?>"
                data-reference="<?php echo esc_attr(get_field('reference')); ?>"

                data-category="<?php
                    $categories = get_the_terms(get_the_ID(), 'categorie');

                    if ($categories && !is_wp_error($categories)) {
                        echo esc_attr($categories[0]->name);
                    }
                ?>"
            >
                ⛶
            </button>

        </div>

    <?php endif; ?>

</article>