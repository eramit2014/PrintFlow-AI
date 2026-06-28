<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Contact;
use App\Services\ContactService;
use App\Http\Requests\StoreContactRequest;

class ContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    public function index()
    {
        $contacts = Contact::with('company')
                    ->latest()
                    ->paginate(10);

        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        $companies = Company::orderBy('company_name')->get();

        return view('contacts.create', compact('companies'));
    }

    public function store(StoreContactRequest $request)
    {
        $this->contactService->create(
            $request->validated()
        );

        return redirect()
            ->route('contacts.index')
            ->with('success', 'Contact Created Successfully');
    }
}