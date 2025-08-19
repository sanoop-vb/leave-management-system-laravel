@extends('layouts.dashboard.master-layout')
@section('content')
    @if (session()->has('message'))
        <div class="alert alert-success" role="alert">
            {{ session()->get('message') }}
        </div>
    @endif

    <div class="w-50 p-3 mx-auto">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="userName" class="form-label">User name</label>
                <input type="text" class="form-control" id="userName" name="userName" value="{{ $user->name }}"
                    aria-describedby="textHelp">
                @error('userName')
                    <div><span class="text-danger">{{ $message }}</span></div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}"
                    aria-describedby="emailHelp">
                @error('email')
                    <div><span class="text-danger">{{ $message }}</span></div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="role" class="form-label">User Role</label>
                <div class="mb-4">
                    <select class="form-control" name="role" id="role" aria-label="Default select example">
                        <option selected value="{{ $user->role->id }}">{{ $user->role->name }}</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role')
                        <div><span class="text-danger">please select a role</span></div>
                    @enderror
                </div>
            </div>
            <input type="hidden" name="id" value="{{ $user->id }}">
            <div class="d-flex justify-content-start align-items-center"></div>
            <button type="submit" class="btn btn-primary w-30 mx-auto fs-4 mb-4 me-4 rounded-2">update</button>
            <a href="{{ route('dashboard') }}"><button type="button"
                    class="btn btn-outline-primary fs-4 mb-4 rounded-2">cancel</button></a>
    </div>
    </form>
    </div>
@endsection
