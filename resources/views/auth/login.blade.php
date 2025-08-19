@extends('auth.auth-layout')
@section('content')
    @if (session()->has('message'))
        <p class=" text-success">{{ session()->has('message') }}</p>
    @endif
    @if (!empty($success))
    <p class=" text-success">{{ $success }}</p>
    @endif
    @if (session()->has('failure'))
        <p class="text-danger">{{ session()->get('failure') }}</p>
    @endif
    <form action="{{ route('signin') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">email</label>
            <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp"
                value="{{ old('email') }}">
            @error('email')
                <div><span class="text-danger">{{ $message }}</span></div>
            @enderror
        </div>
        <div class="mb-4">
            <label for="password" class="form-label">password</label>
            <input type="password" class="form-control" id="password" name="password" value="">
            @error('password')
                <div><span class="text-danger">{{ $message }}</span></div>
            @enderror
        </div>
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
                <input class="form-check-input primary" type="checkbox" id="checkbox" name="remember">
                <label class="form-check-label text-dark" for="flexCheckChecked">
                    remember me
                </label>
            </div>

        </div>
        <button type="submit" class="btn btn-primary w-100 fs-4 mb-4 rounded-2">login</button>
    </form>
@endsection
