@extends('layouts.dashboard.master-layout')

@section('content')
    @if (session()->has('message'))
        <div class="alert alert-success" role="alert">
            {{ session()->get('message') }}
        </div>
    @endif
    <div mx-auto>
        <h2 class="text-center">Users List</h2>
        {{ $dataTable->table() }}
        <a href="{{ route('users.create') }}"><button type="button" class="btn btn-outline-primary">Back</button></a>
    </div>
@endsection
@push('scripts')
    {{ $dataTable->scripts() }}
@endpush
