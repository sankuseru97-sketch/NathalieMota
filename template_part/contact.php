<div class="contact-modal" id="contactModal" aria-hidden="true">
    <div class="contact-modal__overlay" data-close-modal></div>
    <div class="contact-modal__content" role="dialog" aria-modal="true" aria-labelledby="contactModalTitle">
        <button type="button" class="contact-modal__close" aria-label="Fermer" data-close-modal>&times;</button>
        <div class="contact-modal__image" id="contactModalTitle">
            <img src="http://nathalie-mota.local/wp-content/uploads/2026/06/Contact-header.png" alt="Contact">
        </div>
        <p>Une question ? N’hésitez pas à nous écrire.</p>

        <?php
        echo do_shortcode('[contact-form-7 id="7f0b839" title="Contact form"]');
        ?>
    </div>
</div>
