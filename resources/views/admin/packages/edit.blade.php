@include('admin.packages._form', [
    'title' => 'Edit package',
    'action' => route('admin.packages.update', $package),
    'method' => 'PUT',
    'package' => $package,
])