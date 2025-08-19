@extends('layouts.dashboard.master-layout')
@section('content')
    @if (session()->has('message'))
        <div class="alert alert-success" role="alert">
            {{ session()->get('message') }}
        </div>
    @endif
    @if (session()->has('failure'))
        <div class="alert alert-danger" role="alert">
            {{ session()->get('failure') }}
        </div>
    @endif
    <a href="{{ route('roles.create') }}"><button type="button" class="btn btn-primary mb-5">Add Role</button></a>

    {{ $dataTable->table() }}
@endsection
@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
