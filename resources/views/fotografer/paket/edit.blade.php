@include('fotografer.paket._form', [
    'paket'  => $paket,
    'route'  => route('fotografer.paket.update', $paket->id),
    'method' => 'PUT',
])
