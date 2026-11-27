@extends('layouts.admin')
@section('title', 'Tambah Tipe Kendaraan')
@section('content')
<form method="POST" action="{{ route('admin.vehicle-types.store') }}">
    @csrf
    @include('admin.vehicle-types._form')
</form>
@endsection
