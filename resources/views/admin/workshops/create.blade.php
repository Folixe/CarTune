@extends('layouts.admin')
@section('title', 'Tambah Bengkel')
@section('content')
<form method="POST" action="{{ route('admin.workshops.store') }}">@csrf
    @include('admin.workshops._form')
</form>
@endsection
