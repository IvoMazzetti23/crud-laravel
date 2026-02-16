<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Services\ContactService;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function __construct(
        private ContactService $service
    ) {}

    public function index(Request $request)
    {
        $contacts = $this->service->list(
            perPage: 10,
            search: $request->input('search')
        );

        return view('contacts.index', compact('contacts'));
    }

    public function store(StoreContactRequest $request)
    {
        $this->service->create(
            $request->validated()
        );

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact created successfully.');
    }

    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $this->service->update(
            $contact,
            $request->validated()
        );

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact updated successfully.');
    }


    public function destroy(Contact $contact)
    {
        $this->service->delete($contact);

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact deleted successfully.');
    }
}
