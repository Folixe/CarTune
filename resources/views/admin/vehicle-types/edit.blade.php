@extends('layouts.admin')
@section('title', 'Edit Tipe Kendaraan')
@section('content')
<form method="POST" action="{{ route('admin.vehicle-types.update', $vehicleType) }}">
    @csrf
    @method('PUT')
    @include('admin.vehicle-types._form')
</form>
@endsection
