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

    <form action="{{ route('roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group row">
            <label for="role" class="col-sm-2 col-form-label font-weight-bold">Role Name</label>
            <div class="col-sm-4">
                <input class="form-control" name="role" id="role" value="{{ $role->name }}"></input>
            </div>
        </div>
        <div class="card">
            <div class="form-group card-body mt-3">
                <label class="col-form-label font-weight-bold mb-3">Add Permissions</label>
                <div class="row">
                    @foreach ($permissions as $permission)
                        <div class="col-md-3 col-sm-5">
                            <div class="form-check mb-3 ">
                                <input class="form-check-input" type="checkbox" name="permissions[]" id="flexCheckDefault"
                                    value="{{ $permission->id }}"
                                    {{ $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                                <label class="form-check-label" for="flexCheckDefault">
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
