@extends('auth.auth-layout')
@section('content')
    @if (session()->has('failure'))
        <p class=" text-danger">{{ session()->get('failure') }}</p>
    @endif
    @if (session()->has('message'))
        <p class=" text-success">{{ session()->get('message') }}</p>
    @endif
    <form action="{{ route('store.password', $token) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="password" class="form-label">password</label>
            <input type="password" class="form-control" id="password" name="password" value="">
            @error('password')
                <div><span class="text-danger">{{ $message }}</span></div>
            @enderror
        </div>
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">confirm password</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                value="">
            @error('password_confirmation')
                <div><span class="text-danger">{{ $message }}</span></div>
            @enderror
        </div>
        <input type="hidden" id="token" name="token" value="{{ $token }}">

        <button type="submit" class="btn btn-primary w-100 fs-4 mb-4 rounded-2">create password</button>
    </form>
@endsection
