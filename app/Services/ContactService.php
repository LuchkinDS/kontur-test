<?php

namespace App\Services;

use App\Mail\ContactCreatedMail;
use App\Repositories\ContactRepositoryInterface;
use Illuminate\Contracts\Mail\Mailer;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Contracts\Config\Repository as ConfigRepository;

class ContactService
{
    public function __construct(
        private readonly ContactRepositoryInterface $contactRepository,
        private readonly Mailer $mailer,
        private readonly ConnectionInterface $db,
        private readonly ConfigRepository $config,
    )
    {
    }

    public function store(mixed $data): void
    {
        $this->db->transaction(function () use ($data) {
            $contact = $this->contactRepository->create($data);
            $adminEmail = $this->config->get('contact.admin_email');
            $this->mailer->to($adminEmail)->queue(new ContactCreatedMail($contact));
        });
    }
}
