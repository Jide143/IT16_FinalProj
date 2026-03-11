@extends('layout')

@section('title', 'Verify Password Change')
@section('page-title', 'Verify Password Change')

@section('content')
<div style="max-width: 440px; margin: 60px auto;">
    <div class="card">
        <div class="card-header" style="display:flex; align-items:center; gap:10px;">
            <i class="fas fa-shield-alt"></i> Verify Password Change
        </div>
        <div class="card-body" style="padding: 30px;">
            <p style="color:#555; margin-bottom:20px; font-size:14px; line-height:1.6;">
                A 6-digit verification code was sent to your email.<br>
                Enter it below to confirm changing <strong>{{ $user->name }}</strong>'s password.
            </p>

            @if(session('resent'))
                <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:6px; padding:10px 14px; margin-bottom:16px; font-size:13px;">
                    <i class="fas fa-check-circle"></i> {{ session('resent') }}
                </div>
            @endif

            <form action="{{ route('settings.change-password.confirm', $user) }}" method="POST">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-weight:600; margin-bottom:8px; font-size:13px;">Verification Code</label>
                    <input type="text" name="code" id="otpInput" maxlength="6" inputmode="numeric"
                        placeholder="000000"
                        autofocus
                        style="width:100%; text-align:center; font-size:28px; letter-spacing:10px; padding:12px; border:2px solid {{ $errors->has('code') ? '#E74C3C' : '#ddd' }}; border-radius:8px; outline:none; box-sizing:border-box;"
                        oninput="this.value=this.value.replace(/\D/g,'').slice(0,6)">
                    @error('code')
                        <div style="color:#E74C3C; font-size:12px; margin-top:6px;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit"
                    style="width:100%; background:#1a6696; color:#fff; border:none; border-radius:6px; padding:12px; font-size:15px; font-weight:600; cursor:pointer;">
                    <i class="fas fa-check"></i> Confirm Change
                </button>
            </form>

            <form action="{{ route('settings.change-password.resend', $user) }}" method="POST" style="margin-top: 12px;">
                @csrf
                <button type="submit"
                    style="width:100%; background:none; border:1px solid #ddd; border-radius:6px; padding:10px; font-size:13px; color:#666; cursor:pointer;">
                    <i class="fas fa-redo"></i> Resend Code
                </button>
            </form>

            <div style="text-align:center; margin-top:16px;">
                <a href="{{ route('settings.edit-user', $user) }}" style="font-size:13px; color:#888;">
                    <i class="fas fa-arrow-left"></i> Cancel &amp; go back
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
