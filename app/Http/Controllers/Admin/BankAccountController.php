<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBankAccountRequest;
use App\Http\Requests\Admin\UpdateBankAccountRequest;
use App\Models\BankAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BankAccountController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', BankAccount::class);

        $accounts = BankAccount::query()->orderBy('bank_name')->paginate(20);

        return view('admin.bank-accounts.index', compact('accounts'));
    }

    public function create(): View
    {
        $this->authorize('create', BankAccount::class);

        return view('admin.bank-accounts.create');
    }

    public function store(StoreBankAccountRequest $request): RedirectResponse
    {
        BankAccount::query()->create([
            ...$request->safe()->except('is_active'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.bank-accounts.index')->with('success', 'Bank account saved.');
    }

    public function edit(BankAccount $bankAccount): View
    {
        $this->authorize('update', $bankAccount);

        return view('admin.bank-accounts.edit', ['account' => $bankAccount]);
    }

    public function update(UpdateBankAccountRequest $request, BankAccount $bankAccount): RedirectResponse
    {
        $bankAccount->update([
            ...$request->safe()->except('is_active'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.bank-accounts.index')->with('success', 'Bank account updated.');
    }
}