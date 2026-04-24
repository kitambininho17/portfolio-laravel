@extends('layout')

@section('content')

<h1>A propos de moi</h1>
<div class="apropos">
  <img src="{{ asset('/boss2.JPG') }}" alt="Ma photo">

  <div class="apropos-texte"> 
          <p>
            Bonjour ! Je suis <strong>KITAMBI KASHETA Ninho</strong>, étudiant en informatique
            passionné par le développement web. J'aime créer des sites et des
            applications qui sont utiles et agréables à utiliser.
          </p>
          <p>
            Je travaille principalement avec <strong>HTML, CSS, PHP et MySQL</strong>.
            Chaque projet me permet d'apprendre quelque chose de nouveau
            et d'améliorer mes compétences.
          </p>
          <p>
            Mon objectif est de devenir développeur web professionnel et de
            travailler sur des projets qui ont un impact positif pour les gens.
          </p>

          <ul class="infos-liste">
            <li><i class="fa-solid fa-graduation-cap"></i> Étudiant en Informatique</li>
            <li><i class="fa-solid fa-code"></i> HTML · CSS · PHP · MySQL</li>
            <li><i class="fa-solid fa-envelope"></i> kitambininho2@gmail.com</li>
            <li><i class="fa-brands fa-github"></i> github.com/kitambi</li>
          </ul>
    </div>
          <a href="/contact" class="btn">Travaillons ensemble</a>
        </div>

@endsection
