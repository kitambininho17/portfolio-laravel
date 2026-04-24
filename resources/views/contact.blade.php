@extends('layout')

@section('content')

<h1>Me contacter</h1>
<p class="sous-titre">Vous avez un projet ou une question ? Écrivez-moi !</p>

<div class="contact">

      <div class="contact-infos">
        <img src="{{ asset('/boss.JPG') }}" alt="Ma photo">
          <div>
            <strong>Email</strong>
            <p>kitambininho2@gmail.com</p>
          </div>
          
          <div>
            <strong>Téléphone</strong>
            <p>+243 995 479 353</p>
          </div>

          <div>
            <strong>Localisation</strong>
            <p>Disponible à Lubumbashi 🌍</p>
          </div>
          
</div>

<div class="contact-form"> 
   <form class="contact-formulaire" action="/contact" method="POST">
    @csrf

<div class="champ-groupe">
  <label for="nom">Votre nom</label>
  <input type="text" id="nom" name="nom" placeholder="Lionel Messi" required />
</div>

<div class="champ-groupe">
  <label for="email">Votre email</label>
  <input type="email" id="email" name="email" placeholder="messi@exemple.com" required />
</div>

<div class="champ-groupe">
  <label for="sujet">Objet</label>
  <input type="text" id="sujet" name="sujet" placeholder="Proposition de projet..." />
</div>

<div class="champ-groupe">
  <label for="message">Message</label>
  <textarea id="message" name="message" rows="5"
    placeholder="Décrivez votre projet ou votre demande..." required></textarea>
</div>

<button type="submit" class="btn-envoyer">
  <i class="fa-solid fa-paper-plane"></i> Envoyer le message
</button>

</form>
</div>
</div>
</div>
    

@endsection
