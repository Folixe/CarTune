@extends('layouts.admin')
@section('title', 'Tambah Layanan')
@section('content')
<form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">@csrf
    @include('admin.services._form', ['service' => null])
</form>
@endsection
