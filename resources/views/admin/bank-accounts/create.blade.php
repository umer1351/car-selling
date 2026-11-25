@include('admin.bank-accounts._form', [
    'title' => 'Add bank account',
    'action' => route('admin.bank-accounts.store'),
    'method' => 'POST',
    'account' => new \App\Models\BankAccount(['is_active' => true]),
])