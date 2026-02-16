<?php

namespace App\Services;

use App\Models\Contact;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContactService
{

    /**
     * Get a paginated list of contacts
     *
     * @param int $perPage
     * @param string|null $search Optional search term
     * @return LengthAwarePaginator
     */
    public function list(int $perPage = 10, ?string $search = null): LengthAwarePaginator
    {
        $query = Contact::query()->latest();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('contact', 'like', "%{$search}%");
        });
    }

        return $query->paginate($perPage);
    }


    public function create(array $data): Contact
    {
        return Contact::create($data);
    }

    public function update(Contact $contact, array $data): Contact
    {
        $contact->update($data);
        return $contact;
    }

    public function delete(Contact $contact): void
    {
        $contact->delete();
    }
}
