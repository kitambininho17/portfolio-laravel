@extends('layout')

@section('content')

<h1>Mes projets</h1>

<div class="grid">

        <div class="card">
          <div class="projet-header couleur-1">
            <span class="projet-emoji">📝</span>
          </div>
          <div class="projet-corps">
            <h3 class="hprojet">Gestion de notes avec rappels</h3>
            <p>Application web pour créer, modifier et supprimer des notes avec un système de rappels et sauvegarde en base de données.</p>
          </div>
        </div>

        <div class="card">
          <div class="projet-header couleur-3">
            <span class="projet-emoji">⚽</span>
          </div>
          <div class="projet-corps">
            <h3 class="hprojet">Académie BaChefu</h3>
            <p>Site vitrine pour une académie de football. Présentation des équipes, calendrier des matchs et formulaire d'inscription.</p>
          </div>
        </div>

        <div class="card">
          <div class="projet-header couleur-4">
            <span class="projet-emoji">🏛️</span>
          </div>
          <div class="projet-corps">
            <h3 class="hprojet">Refonte site CNSS</h3>
            <p>Amélioration de l'interface du site CNSS. Navigation simplifiée, meilleure accessibilité et design modernisé.</p>
          </div>
        </div>

        <div class="card">
          <div class="projet-header couleur-5">
            <span class="projet-emoji">🏨</span>
          </div>
          <div class="projet-corps">
            <h3 class="hprojet">Hôtel MaMaison</h3>
            <p>Site web pour un hôtel avec réservation en ligne, galerie des chambres et panneau d'administration.</p>
          </div>
        </div>

        <div class="card">
          <div class="projet-header couleur-6">
            <span class="projet-emoji">🔧</span>
          </div>
          <div class="projet-corps">
            <h3 class="hprojet">Réservation de techniciens</h3>
            <p>Plateforme pour réserver un technicien de maintenance. Gestion des disponibilités et suivi des interventions.</p>
          </div>
        </div>

        <div class="card">
          <div class="projet-header couleur-7">
            <span class="projet-emoji">💼</span>
          </div>
          <div class="projet-corps">
            <h3 class="hprojet">Portfolio personnel</h3>
            <p>Ce portfolio ! Réalisé avec HTML et CSS uniquement. Design simple, propre et responsive.</p>
          </div>
        </div>

      </div>
    </div>

@endsection