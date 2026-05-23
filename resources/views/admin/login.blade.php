@extends('layouts.app')

@section('main')

<style>
.login-page {
    min-height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                url('/images/bg-car.jpg') center/cover no-repeat;
}
</style>

<div class="login-page d-flex justify-content-center align-items-center">

    <div class="card shadow-lg p-4" style="width:100%; max-width:420px;">

        <h3 class="text-center text-danger mb-4">Admin Login</h3>

        @if(session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" autoComplete="off">
            @csrf

            <input type="email" name="email" class="form-control mb-2" placeholder="Email">

            <input type="password" name="password" class="form-control mb-3" placeholder="Password">

            <button class="btn btn-danger w-100">
                Login
            </button>

        </form>

    </div>

</div>

@endsection