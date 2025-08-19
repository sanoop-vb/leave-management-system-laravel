@extends('layouts.dashboard.master-layout')

@section('content')
    @if (session()->has('message'))
        <div class="alert alert-success" role="alert">
            {{ session()->get('message') }}
        </div>
    @endif

    <form action="{{ route('roles.store') }}" method="POST">
        @csrf

        <div class="form-group row">
            <label for="role" class="col-sm-2 col-form-label font-weight-bold">Role Name</label>
            <div class="col-sm-2">
                <input class="form-control" name="role" id="role">
                @error('role')
                    <div class="invalid-feedback d-block" role="alert">
                        <strong>*{{ $message }}</strong>
                    </div>
                @enderror
            </div>
        </div>
        <div class="card">
            <div class="form-group card-body mt-3">
                <label class="col-form-label font-weight-bold mb-3">Add Permissions</label>
                <div class="row">
                    @foreach ($permissions as $permission)
                        <div class="col-md-3 col-sm-5">
                            <div class="form-check mb-3 ">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                    value="{{ $permission->id }}" id="permission-{{ $permission->id }}">
                                <label class="form-check-label" for="permission-{{ $permission->id }}">
                                    {{ $permission->name }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="form-group mt-3">
            <input class="btn btn-primary" value="Submit" id="button" type="submit">
        </div>
    </form>
@endsection
