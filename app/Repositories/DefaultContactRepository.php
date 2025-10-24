<?php

namespace App\Repositories;

use App\Models\Contact;

class DefaultContactRepository implements ContactRepositoryInterface
{
    public function create(array $data): Contact
    {
        return Contact::create($data);
    }
}
