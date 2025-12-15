@extends('layout')

@section('content')
<div class="container mt-4">
    <h1>Mi Perfil</h1>
    
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $user->name }}</h4>
            <p class="text-muted">{{ $user->email }}</p>
            <hr>
            
            <h5>Información Personal</h5>
            <p><strong>Teléfono:</strong> {{ optional($user->profile)->telefono ?? 'No especificado' }}</p>
            <p><strong>Ciudad:</strong> {{ optional($user->profile)->ciudad ?? 'No especificado' }}</p>
            <p><strong>Bio:</strong> {{ optional($user->profile)->bio ?? 'Sin biografía' }}</p>
        </div>
    </div>
</div>
@endsection