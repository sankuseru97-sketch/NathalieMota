jQuery(function ($) {

    let photos = [];
    let currentIndex = 0;


    // Récupère toutes les photos actuellement affichées dans la galerie
    // (recalculé à chaque ouverture, pour prendre en compte les filtres
    // ou les photos ajoutées via "Charger plus")
    function getPhotos() {

        photos = [];

        $('.photo-overlay__fullscreen').each(function () {

            const button = $(this);

            photos.push({
                image: button.data('image'),
                title: button.data('title'),
                reference: button.data('reference'),
                category: button.data('category')
            });

        });

    }


    // Affiche la photo à l'index donné dans la lightbox
    function showPhoto(index) {

        if (!photos.length) {
            return;
        }

        currentIndex = index;

        const photo = photos[currentIndex];

        $('#lightbox .lightbox__image')
            .attr('src', photo.image)
            .attr('alt', photo.title);

        $('#lightbox .lightbox__title')
            .text(photo.title);

        $('#lightbox .lightbox__reference')
            .text('RÉF. : ' + photo.reference);

        $('#lightbox .lightbox__category')
            .text('CATÉGORIE : ' + photo.category);
    }


    // Ouvrir la lightbox au clic sur l'icône "plein écran"
    $(document).on('click', '.photo-overlay__fullscreen', function () {

        getPhotos();

        const button = $(this);

        // Retrouve l'index de la photo cliquée parmi toutes les photos visibles
        currentIndex = $('.photo-overlay__fullscreen').index(button);

        showPhoto(currentIndex);

        $('#lightbox').addClass('is-open');
        $('body').addClass('modal-open');

    });


    // Photo précédente (boucle sur la dernière si on est sur la première)
    $(document).on('click', '.lightbox__prev', function () {

        if (!photos.length) {
            return;
        }

        currentIndex--;

        if (currentIndex < 0) {
            currentIndex = photos.length - 1;
        }

        showPhoto(currentIndex);

    });


    // Photo suivante (boucle sur la première si on est sur la dernière)
    $(document).on('click', '.lightbox__next', function () {

        if (!photos.length) {
            return;
        }

        currentIndex++;

        if (currentIndex >= photos.length) {
            currentIndex = 0;
        }

        showPhoto(currentIndex);

    });


    // Fermer avec le bouton X
    $(document).on('click', '.lightbox__close', function () {
        $('#lightbox').removeClass('is-open');
        $('body').removeClass('modal-open');
    });


    // Fermer en cliquant sur l'overlay (en dehors de la photo)
    $(document).on('click', '.lightbox__overlay', function () {
        $('#lightbox').removeClass('is-open');
        $('body').removeClass('modal-open');
    });


    // Fermer avec la touche Échap
    $(document).on('keydown', function (event) {
        if (event.key === 'Escape') {
            $('#lightbox').removeClass('is-open');
            $('body').removeClass('modal-open');
        }
    });


    // Navigation avec les flèches gauche/droite du clavier
    // (uniquement si la lightbox est actuellement ouverte)
    $(document).on('keydown', function (event) {

        if (!$('#lightbox').hasClass('is-open')) {
            return;
        }

        if (event.key === 'ArrowLeft') {
            $('.lightbox__prev').trigger('click');
        }

        if (event.key === 'ArrowRight') {
            $('.lightbox__next').trigger('click');
        }

    });

});