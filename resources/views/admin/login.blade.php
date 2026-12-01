@extends('layouts.site')

@section('title', 'Administrator login')

@section('content')
    <section class="page-hero">
        <div class="wrap">
            <span class="kicker">Staff</span>
            <h1>Enquiry desk</h1>
        </div>
    </section>
    <div class="wrap">
        <form class="form login-card" method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label>Password
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <label style="font-weight:600; color:var(--ink); grid-template-columns:auto 1fr; align-items:center;">
                <input type="checkbox" name="remember" value="1" style="width:auto"> Remember this browser
            </label>
            <button class="btn green" type="submit">Log in</button>
        </form>
    </div>
@endsection
