@extends('layout')

@section('content')

<h1>Mes compétences</h1>
<div class="grid">
    <div class="card">
          <div class="comp-icone">🌐</div>
          <h3>HTML</h3>
          <p>Structure de pages, formulaires, balises sémantiques</p>
          <div class="barre-fond">
            <div class="barre" style="width: 90%;"></div>
          </div>
          <span class="pourcentage">90%</span>
    </div>

<div class="card">
          <div class="comp-icone">🎨</div>
          <h3>CSS</h3>
          <p>Flexbox, Grid, responsive design, animations</p>
          <div class="barre-fond">
            <div class="barre" style="width: 80%;"></div>
          </div>
          <span class="pourcentage">80%</span>
        </div>

        <div class="card">
          <div class="comp-icone">🐘</div>
          <h3>PHP</h3>
          <p>Backend, formulaires, sessions, opérations CRUD</p>
          <div class="barre-fond">
            <div class="barre" style="width: 50%;"></div>
          </div>
          <span class="pourcentage">50%</span>
        </div>

        <div class="card">
          <div class="comp-icone">🗄️</div>
          <h3>MySQL</h3>
          <p>Base de données, requêtes SQL, relations entre tables</p>
          <div class="barre-fond">
            <div class="barre" style="width: 70%;"></div>
          </div>
          <span class="pourcentage">70%</span>
        </div>

        <div class="card">
          <div class="comp-icone">🔧</div>
          <h3>Git & GitHub</h3>
          <p>Versionning, commits, push, gestion de branches</p>
          <div class="barre-fond">
            <div class="barre" style="width: 65%;"></div>
          </div>
          <span class="pourcentage">65%</span>
        </div>

        <div class="card">
          <div class="comp-icone">🖥️</div>
          <h3>Figma</h3>
          <p>Maquettes, prototypes, design d'interfaces simples</p>
          <div class="barre-fond">
            <div class="barre" style="width: 55%;"></div>
          </div>
          <span class="pourcentage">55%</span>
        </div>
</div>
@endsection