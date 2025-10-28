@extends('layouts.app')

@section('content')
    <div id="contact-form">
        <form id="contactForm">
            @csrf
            <div>
                <label for="name">Имя</label>
                <input type="text" id="name" name="name">
                <span class="error text-red-600" id="error-name"></span>
            </div>

            <div>
                <label for="phone">Телефон</label>
                <input type="text" id="phone" name="phone">
                <span class="error text-red-600" id="error-phone"></span>
            </div>

            <div>
                <label for="email">Email</label>
                <input type="text" id="email" name="email">
                <span class="error text-red-600" id="error-email"></span>
            </div>

            <button type="submit">Отправить</button>
        </form>

        <div id="success-message" class="text-green-600 mt-2"></div>
    </div>
@endsection
