<?php

namespace App\Controllers;

use App\Http\Requests\ContactRequest;
use App\Services\ContactService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

final class ContactController
{

    public function __construct(
        private readonly ContactService $contactService
    )
    {
    }

    public function create(): View
    {
        return view('contact.create', []);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->contactService->store($data);

        return redirect()->route('contact.create')
            ->with('success', 'Контакт успешно добавлен');
    }
}
