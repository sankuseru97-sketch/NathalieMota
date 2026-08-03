<?php
?>
<footer class="site-footer">
    <nav class="footer-navigation">
        <ul>
            <li><a href="<?php echo home_url('/mentions-legales'); ?>">MENTIONS LÉGALES</a></li>
            <li><a href="<?php echo home_url('/vie-privee'); ?>">VIE PRIVÉE</a></li>
            <li><button type="button" class="contact-trigger" data-open-modal>CONTACT</button></li>
            <li><a href="<?php echo home_url('/tous-droits-reserves'); ?>">TOUS DROITS RÉSERVÉS</a></li>
        </ul>
    </nav>

    <?php get_template_part('template_part/contact'); ?>
</footer>

<?php wp_footer(); ?>
</body>
</html>
