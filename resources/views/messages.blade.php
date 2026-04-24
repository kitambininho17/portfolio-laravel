@extends('layout')

@section('content')

<h1>Messages reçus</h1>

@if($messages->isEmpty())
    <p>Boîte vide</p>
@endif

@foreach($messages as $msg)
    <div style="margin-bottom:20px; border-bottom:1px solid gray;">
        <p><strong>Nom :</strong> {{ $msg->name }}</p>
        <p><strong>Email :</strong> {{ $msg->email }}</p>
        <p><strong>Objet :</strong> {{ $msg->objet }}</p>
        <p><strong>Messages :</strong> {{ $msg->message }}</p>
    </div>
@endforeach

@endsection