<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContactCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContactPersonRequest;
use App\Models\ContactPerson;
use App\Services\HomePageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactPersonController extends Controller
{
    public function index(): View
    {
        return view('admin.contact-persons.index', [
            'contactPersons' => ContactPerson::query()->orderBy('display_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.contact-persons.form', [
            'contactPerson' => new ContactPerson([
                'category' => ContactCategory::General,
                'display_order' => 1,
                'is_active' => true,
            ]),
            'categories' => ContactCategory::cases(),
        ]);
    }

    public function store(ContactPersonRequest $request): RedirectResponse
    {
        $data = $request->validated();

        ContactPerson::create([
            'name' => $data['name'],
            'role_label' => $data['role_label'],
            'whatsapp_number' => $data['whatsapp_number'],
            'whatsapp_url' => $data['whatsapp_url'] ?? null,
            'category' => $data['category'],
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.contact-persons.index')
            ->with('status', 'Narahubung berhasil ditambahkan.');
    }

    public function edit(ContactPerson $contactPerson): View
    {
        return view('admin.contact-persons.form', [
            'contactPerson' => $contactPerson,
            'categories' => ContactCategory::cases(),
        ]);
    }

    public function update(ContactPersonRequest $request, ContactPerson $contactPerson): RedirectResponse
    {
        $data = $request->validated();

        $contactPerson->update([
            'name' => $data['name'],
            'role_label' => $data['role_label'],
            'whatsapp_number' => $data['whatsapp_number'],
            'whatsapp_url' => $data['whatsapp_url'] ?? null,
            'category' => $data['category'],
            'display_order' => (int) $data['display_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        HomePageService::clearCache();

        return redirect()
            ->route('admin.contact-persons.index')
            ->with('status', 'Narahubung berhasil diperbarui.');
    }

    public function destroy(ContactPerson $contactPerson): RedirectResponse
    {
        $contactPerson->delete();
        HomePageService::clearCache();

        return redirect()
            ->route('admin.contact-persons.index')
            ->with('status', 'Narahubung berhasil dihapus.');
    }
}
