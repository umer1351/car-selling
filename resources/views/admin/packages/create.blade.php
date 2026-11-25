@include('admin.packages._form', [
    'title' => 'Create package',
    'action' => route('admin.packages.store'),
    'method' => 'POST',
    'package' => new \App\Models\AdvertisementPackage(['is_active' => true]),
])