<?php

namespace App\Services;

use App\Models\Contact;
use Illuminate\Support\Str;

class ContactService
{
    public function create(array $data)
    {
        $data['uuid'] = Str::uuid();

        $data['created_by'] = null;

        return Contact::create($data);
    }
}