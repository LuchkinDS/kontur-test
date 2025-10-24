<x-mail::message>
# Introduction

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

    Имя: {{ $contact->name }}
    Телефон: {{ $contact->phone }}
    Email: {{ $contact->email }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
