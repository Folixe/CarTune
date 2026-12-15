@extends('layouts.admin')
@section('title', 'Edit Bengkel')
@section('content')
<form method="POST" action="{{ route('admin.workshops.update', $workshop) }}">@csrf @method('PUT')
    @include('admin.workshops._form')
</form>
@endsection
