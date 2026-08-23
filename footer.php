<?php
?>
<!-- ============================
     FOOTER
============================= -->
<footer class="site-footer">

    <nav class="footer-navigation">
        <ul>
            <li><a href="<?php echo home_url('/mentions-legales'); ?>">MENTIONS LÉGALES</a></li>

            <?php
            // get_privacy_policy_url() renvoie l'URL de la page désignée dans
            // Réglages > Confidentialité. Si aucune page n'est configurée,
            // elle renvoie une chaîne vide : on n'affiche alors pas le lien.
            $privacy_url = get_privacy_policy_url();
            ?>
            <?php if ($privacy_url) : ?>
                <li><a href="<?php echo esc_url($privacy_url); ?>">VIE PRIVÉE</a></li>
            <?php endif; ?>

            <!-- Simple mention texte, pas un lien (cf. spec) -->
            <li><span>TOUS DROITS RÉSERVÉS</span></li>
        </ul>
    </nav>

    <?php get_template_part('template_part/contact'); ?>

</footer>

<!-- ============================
     LIGHTBOX (plein écran, utilisée
     sur toutes les pages du site)
============================= -->
<div class="lightbox" id="lightbox">

    <div class="lightbox__overlay"></div>

    <div class="lightbox__content">

        <button type="button" class="lightbox__close" aria-label="Fermer">
            ×
        </button>

        <div class="lightbox__photo-wrapper">

            <div class="lightbox__title"></div>

            <button type="button" class="lightbox__prev" aria-label="Photo précédente">
                <span class="lightbox__arrow">←</span>
                <span>PRÉCÉDENTE</span>
            </button>

            <img src="" alt="" class="lightbox__image">

            <button type="button" class="lightbox__next" aria-label="Photo suivante">
                <span>SUIVANTE</span>
                <span class="lightbox__arrow">→</span>
            </button>

            <div class="lightbox__info">
                <div class="lightbox__reference"></div>
                <div class="lightbox__category"></div>
            </div>

        </div>

    </div>

</div>

<?php wp_footer(); ?>
</body>
</html>