jQuery(function($){

    $('#categorie,#format').on('change', function(){

        $.ajax({

            url: ajax_object.ajax_url,

            type:'POST',

            data:{

                action:'filtrer_photos',

                categorie:$('#categorie').val(),

                format:$('#format').val()

            },

            success:function(reponse){

                $('#galerie').html(reponse);

            }

        });

    });

});