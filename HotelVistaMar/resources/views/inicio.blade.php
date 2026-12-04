@extends('layouts.app')

@section('titulo', 'Inicio | Hotel Vista Mar')

@section('contenido')
    <h1 class="h3">Bienvenido, {{ auth()->user()->name }}</h1>
    <p class="text-muted">Sistema de gestión de reservaciones y facturación.</p>
@endsection