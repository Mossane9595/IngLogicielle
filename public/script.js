// script.js
$(document).ready(function() {
    // Gestion des clics sur les liens de catégorie
    $('nav ul li a').on('click', function(e) {
        e.preventDefault();

        var url = $(this).attr('href');
        var categorieId = url.split('=')[1] || 0;

        $('nav ul li a').removeClass('active');
        $(this).addClass('active');

        // Requête AJAX vers index.php avec ajax=1
        $.ajax({
            url: 'index.php',          // Le point d'entrée unique
            type: 'GET',
            data: {
                categorie: categorieId,
                ajax: 1                // Indique qu'on veut uniquement le contenu des articles
            },
            success: function(data) {
                $('#articles-container').html(data);
                history.pushState(null, '', '?categorie=' + categorieId);
            },
            error: function() {
                alert('Erreur lors du chargement des articles.');
            }
        });
    });

    // Gestion du retour arrière
    $(window).on('popstate', function() {
        var params = new URLSearchParams(window.location.search);
        var cat = params.get('categorie') || 0;
        $.ajax({
            url: 'index.php',
            type: 'GET',
            data: {
                categorie: cat,
                ajax: 1
            },
            success: function(data) {
                $('#articles-container').html(data);
                $('nav ul li a').removeClass('active');
                $('nav ul li a[href="?categorie=' + cat + '"]').addClass('active');
            }
        });
    });
});