// script.js
$(document).ready(function() {
    // Gestion des clics sur les liens de catégorie
    $('nav ul li a').on('click', function(e) {
        e.preventDefault(); // Empêche le rechargement

        var url = $(this).attr('href'); // ex: ?categorie=1
        var categorieId = url.split('=')[1] || 0;

        // Mettre à jour la classe active
        $('nav ul li a').removeClass('active');
        $(this).addClass('active');

        // Requête AJAX pour récupérer les articles
        $.ajax({
            url: 'get_articles.php',
            type: 'GET',
            data: { categorie: categorieId },
            success: function(data) {
                $('#articles-container').html(data);
                // Mettre à jour l'URL (sans recharger)
                history.pushState(null, '', '?categorie=' + categorieId);
            },
            error: function() {
                alert('Erreur lors du chargement des articles.');
            }
        });
    });

    // Gérer le retour arrière du navigateur (popstate)
    $(window).on('popstate', function() {
        var params = new URLSearchParams(window.location.search);
        var cat = params.get('categorie') || 0;
        // Recharger les articles via AJAX
        $.ajax({
            url: 'get_articles.php',
            type: 'GET',
            data: { categorie: cat },
            success: function(data) {
                $('#articles-container').html(data);
                // Mettre à jour la classe active
                $('nav ul li a').removeClass('active');
                $('nav ul li a[href="?categorie=' + cat + '"]').addClass('active');
            }
        });
    });
});