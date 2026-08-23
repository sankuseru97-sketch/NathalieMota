jQuery(function ($) {

    // Page courante pour la pagination "Charger plus"
    let page = 1;

    // Empêche de lancer une nouvelle requête de filtre tant qu'une autre est en cours
    let filtreEnCours = false;

    /* =========================================
       FILTRES (catégorie, format, tri)
       Relance la galerie depuis la page 1 à chaque changement.
    ========================================= */
    $('#categorie, #format, #tri').on('change', function () {

        if (filtreEnCours) {
            return;
        }

        filtreEnCours = true;

        $.ajax({

            url: ajax_object.ajax_url,
            type: 'POST',
            dataType: 'json',

            data: {
                action: 'filtrer_photos',
                categorie: $('#categorie').val(),
                format: $('#format').val(),
                tri: $('#tri').val()
            },

            success: function (reponse) {

                page = 1;

                $('#galerie').html(reponse.data.html);

                if (reponse.data.has_more) {
                    $('.charger-plus').show();
                } else {
                    $('.charger-plus').hide();
                }

            },

            complete: function () {
                filtreEnCours = false;
            }

        });

    });

    /* =========================================
       CHARGER PLUS
       Ajoute 8 photos supplémentaires à la suite de la galerie,
       en tenant compte des filtres actuellement sélectionnés.
    ========================================= */
    $('#charger-plus').on('click', function () {

        const $button = $(this);

        // Sécurité : ignore le clic si une requête est déjà en cours
        // (le bouton est de toute façon désactivé pendant ce temps)
        if ($button.prop('disabled')) {
            return;
        }

        $button.prop('disabled', true);

        page++;

        $.ajax({

            url: ajax_object.ajax_url,
            type: 'POST',
            dataType: 'json',

            data: {
                action: 'charger_plus',
                page: page,
                categorie: $('#categorie').val(),
                format: $('#format').val(),
                tri: $('#tri').val()
            },

            success: function (reponse) {

                $('#galerie').append(reponse.data.html);

                if (!reponse.data.has_more) {
                    $('.charger-plus').hide();
                }

            },

            complete: function () {
                $button.prop('disabled', false);
            }

        });

    });

});