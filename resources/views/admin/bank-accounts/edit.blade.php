@include('admin.bank-accounts._form', [
    'title' => 'Edit bank account',
    'action' => route('admin.bank-accounts.update', $account),
    'method' => 'PUT',
    'account' => $account,
])