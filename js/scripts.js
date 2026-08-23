/* =========================================
   MODALE DE CONTACT
   Ouverture/fermeture + préremplissage du champ "Réf. Photo"
========================================= */

function initContactModal() {

    const modal = document.getElementById('contactModal');
    const triggers = document.querySelectorAll('[data-open-modal]');
    const closeButtons = document.querySelectorAll('[data-close-modal]');

    if (!modal || !triggers.length) {
        return;
    }

    const openModal = (event) => {

        if (event) {
            event.preventDefault();
        }

        // data-reference n'est présent que sur le bouton "Contact" de single-photo.php.
        // Depuis le menu (header/footer), cet attribut est absent : le champ
        // reste alors vide, ce qui est le comportement attendu.
        const reference = event.currentTarget.dataset.reference;

        const referenceField = document.querySelector('[name="your-ref"]');

        if (referenceField) {
            referenceField.value = reference ? reference : '';
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
    };

    const closeModal = () => {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', openModal);
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    // Fermeture au clavier (Échap)
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

    // Fermeture au clic sur l'overlay (en dehors du contenu de la modale)
    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });
}

// Lance l'initialisation dès que le DOM est prêt
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initContactModal);
} else {
    initContactModal();
}


/* =========================================
   MENU MOBILE
========================================= */

jQuery(function ($) {

    // Ouvrir le menu mobile
    $('.menu-toggle').on('click', function () {
        $('.mobile-menu').addClass('is-open');
        $('body').addClass('modal-open');
    });

    // Fermer le menu mobile (croix ou clic sur l'overlay)
    $('.mobile-menu__close, .mobile-menu__overlay').on('click', function () {
        $('.mobile-menu').removeClass('is-open');
        $('body').removeClass('modal-open');
    });

    // Fermer le menu mobile automatiquement quand on clique sur "Contact"
    // (le clic ouvre la modale de contact en parallèle, via data-open-modal)
    $('.mobile-menu .contact-trigger').on('click', function () {
        $('.mobile-menu').removeClass('is-open');
        $('body').removeClass('modal-open');
    });

});