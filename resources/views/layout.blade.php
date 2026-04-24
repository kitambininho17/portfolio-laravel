<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KITAMBI - Portfolio</title>
</head>
<body>

<!--NAVBAR-->
<nav class= "navbar">
    <h2><a href="/">KITAMBI</a></h2>
    <div>
        <a href="/">Accueil</a>
        <a href="/apropos">A propos</a>
        <a href="/competences">Compétences</a>
        <a href="/projets">Projets</a>
        <a href="/contact">Contact</a>
    </div>
</nav>

<!--CONTENU-->
<div class="container">
    @yield('content')
</div>
    
<footer class="footer">
    <div class="footer-contenu">
        <div class="footer-section">
            <h3><a href="/apropos">Kitambi Ninho</a></h3>
            <p>Développeur web</p>
        </div>

        <div class="footer-section">
            <p><a href="/">Accueil</a></p>
            <p><a href="/competences">Compétences</a></p>
            <p><a href="/projets">Projets</a></p>
        </div>

        <div class="footer-section">
            <h4><a href="/contact">Contact</a></h4>
            <p>kitambininho2@gmail.com</p>
            <p>Lubumbashi</p>
        </div>

        <div class="footer-bottom">
            <p>2026 Kitambi - Tous droits réservés</p>
        </div>
    </div>

</footer>
</body>
</html>