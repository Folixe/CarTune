@extends('layouts.admin')
@section('title', 'Edit Layanan')
@section('content')
<form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">@csrf @method('PUT')
    @include('admin.services._form')
</form>
@endsection
