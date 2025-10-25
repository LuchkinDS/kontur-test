@extends('layouts.app')

@section('content')
    <h1>Контакты</h1>

    {{-- Подключаем Livewire-компонент --}}
    <livewire:contact-form />
@endsection
