<?php

namespace App\Livewire;

use App\Http\Requests\ContactRequest;
use App\Services\ContactService;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Illuminate\Contracts\Validation\Factory as ValidationFactory;

final class ContactForm extends Component
{
    public string $name = '';
    public string $phone = '';
    public string $email = '';

    private ContactService $contactService;
    private ValidationFactory $validationFactory;

    public function boot(ContactService $contactService, ValidationFactory $validator): void
    {
        $this->contactService = $contactService;
        $this->validationFactory = $validator;
    }

    /**
     * @throws ValidationException
     */
    public function submit(): void
    {
        $validated = $this->validationFactory->make([
            'name'  => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
        ], (new ContactRequest())->rules())->validate();

        $this->contactService->store($validated);

        $this->reset();
        session()->flash('success', 'Форма успешно отправлена!');
    }

    public function render(): Factory|View
    {
        return view('livewire.contact-form');
    }
}
