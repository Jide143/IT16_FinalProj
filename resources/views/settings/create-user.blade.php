@extends('layout')

@section('title', 'Create User')
@section('page-title', 'Add New User')

@section('content')
    <style>
        .create-user-container {
            max-width: 950px;
            margin: 0 auto;
        }

        .create-user-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--ocean-blue);
        }

        .create-user-header i {
            font-size: 32px;
            color: var(--ocean-blue);
        }

        .create-user-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            margin: 0;
        }

        .create-user-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 40px;
            border: 1px solid #F0F0F0;
        }

        .form-section {
            margin-bottom: 35px;
        }

        .form-section-title {
            font-size: 13px;
            font-weight: 700;
            color: #0E6BA8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #F0F0F0;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .form-group input,
        .form-group select {
            padding: 14px 16px;
            border: 2px solid #E8E8E8;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
            background: #FAFAFA;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--ocean-blue);
            background: white;
            box-shadow: 0 0 0 4px rgba(14, 107, 168, 0.08);
        }

        .password-input-group {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .password-input-group input {
            width: 100%;
            padding: 14px 48px 14px 16px !important;
            border: 2px solid #E8E8E8 !important;
            border-radius: 10px !important;
            font-size: 14px !important;
            font-family: inherit !important;
            transition: all 0.3s ease !important;
            box-sizing: border-box;
            background: #FAFAFA !important;
        }

        .password-input-group input:focus {
            outline: none !important;
            border-color: var(--ocean-blue) !important;
            background: white !important;
            box-shadow: 0 0 0 4px rgba(14, 107, 168, 0.08) !important;
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            background: none;
            border: none;
            cursor: pointer;
            color: #999;
            font-size: 16px;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--ocean-blue);
            transform: scale(1.1);
        }

        .password-error {
            color: #E74C3C;
            font-size: 12px;
            margin-top: 8px;
            display: none;
            font-weight: 500;
        }

        .password-error.show {
            display: block;
        }

        .strength-bar-wrap {
            margin-top: 8px;
            height: 6px;
            background: #eee;
            border-radius: 4px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            width: 0%;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .strength-label {
            font-size: 11px;
            font-weight: 600;
            margin-top: 5px;
        }

        .strength-weak   { background: #E74C3C; }
        .strength-medium { background: #F39C12; }
        .strength-strong { background: #27AE60; }
        .text-weak   { color: #E74C3C; }
        .text-medium { color: #F39C12; }
        .text-strong { color: #27AE60; }

        .requirement-list {
            list-style: none;
            padding: 0;
            margin: 8px 0 0;
            font-size: 11px;
        }

        .requirement-list li {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #999;
            margin-bottom: 3px;
            transition: color 0.2s;
        }

        .requirement-list li.met {
            color: #27AE60;
        }

        .phone-counter {
            font-size: 11px;
            color: #999;
            margin-top: 5px;
            text-align: right;
        }

        .phone-counter.error { color: #E74C3C; }
        .phone-counter.ok    { color: #27AE60; }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 45px;
            padding-top: 30px;
            border-top: 2px solid #F0F0F0;
        }

        .btn-create {
            flex: 1;
            padding: 16px 30px;
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a4a7d 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(14, 107, 168, 0.3);
        }

        .btn-create:active {
            transform: translateY(0);
        }

        .btn-cancel {
            flex: 1;
            padding: 16px 30px;
            background: #F5F5F5;
            color: #1a1a1a;
            border: 2px solid #E0E0E0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel:hover {
            background: #E8E8E8;
            border-color: #999;
        }

        .required-asterisk {
            color: #E74C3C;
            font-weight: 700;
        }

        @media (max-width: 768px) {
            .create-user-card {
                padding: 25px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>

    <div class="create-user-container">
        <!-- Page Header -->
        <div class="create-user-header">
            <i class="fas fa-user-plus"></i>
            <h1>Create New User</h1>
        </div>

        <!-- User Form Card -->
        <div class="create-user-card">
            <form action="{{ route('settings.store-user') }}" method="POST" id="createUserForm">
                @csrf

                <!-- Personal Information Section -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-id-card" style="margin-right: 8px; color: var(--ocean-blue);"></i>Personal Information
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name <span class="required-asterisk">*</span></label>
                            <input type="text" id="name" name="name" placeholder="Enter full name" required value="{{ old('name') }}">
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="required-asterisk">*</span></label>
                            <input type="email" id="email" name="email" placeholder="Enter email address" required value="{{ old('email') }}">
                        </div>
                    </div>
                </div>

                <!-- Account Settings Section -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-lock" style="margin-right: 8px; color: var(--ocean-blue);"></i>Account Settings
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="role">User Role <span class="required-asterisk">*</span></label>
                            <select id="role" name="role" required>
                                <option value="" disabled selected>Select a role</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="password">Password <span class="required-asterisk">*</span></label>
                            <div class="password-input-group">
                                <input type="password" id="password" name="password" placeholder="Enter password" required oninput="checkStrength(); validatePasswords()">
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="strength-bar-wrap"><div class="strength-bar" id="strengthBar"></div></div>
                            <div class="strength-label" id="strengthLabel"></div>
                            <ul class="requirement-list">
                                <li id="req-len"><i class="fas fa-circle" style="font-size:7px"></i> 8–12 characters</li>
                                <li id="req-upper"><i class="fas fa-circle" style="font-size:7px"></i> At least 1 uppercase letter</li>
                                <li id="req-special"><i class="fas fa-circle" style="font-size:7px"></i> At least 1 special character</li>
                            </ul>
                            @error('password')
                                <span class="password-error show">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password <span class="required-asterisk">*</span></label>
                            <div class="password-input-group">
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" required onchange="validatePasswords()">
                                <button type="button" class="password-toggle" onclick="togglePasswordVisibility('password_confirmation')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <span id="passwordMatchError" class="password-error"></span>
                        </div>
                    </div>
                </div>

                <!-- Contact Information Section -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-phone" style="margin-right: 8px; color: var(--ocean-blue);"></i>Contact Information
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" placeholder="09XXXXXXXXX" maxlength="11" value="{{ old('phone') }}" oninput="filterPhone(this)">
                            <div class="phone-counter" id="phoneCounter">0/11</div>
                            @error('phone')
                                <span class="password-error show">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" placeholder="Enter address" value="{{ old('address') }}">
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn-create" id="submitBtn">
                        <i class="fas fa-user-check"></i> Create User
                    </button>
                    <a href="{{ route('settings.index') }}" class="btn-cancel">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = event.target.closest('.password-toggle').querySelector('i');
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function checkStrength() {
            const val      = document.getElementById('password').value;
            const bar      = document.getElementById('strengthBar');
            const label    = document.getElementById('strengthLabel');
            const reqLen     = document.getElementById('req-len');
            const reqUpper   = document.getElementById('req-upper');
            const reqSpecial = document.getElementById('req-special');

            const hasLen     = val.length >= 8 && val.length <= 12;
            const hasUpper   = /[A-Z]/.test(val);
            const hasSpecial = /[\W_]/.test(val);

            reqLen.classList.toggle('met', hasLen);
            reqUpper.classList.toggle('met', hasUpper);
            reqSpecial.classList.toggle('met', hasSpecial);

            const score = [hasLen, hasUpper, hasSpecial].filter(Boolean).length;

            bar.className = 'strength-bar';
            label.className = 'strength-label';

            if (val.length === 0) {
                bar.style.width = '0%';
                label.textContent = '';
            } else if (score === 1) {
                bar.classList.add('strength-weak');
                bar.style.width = '33%';
                label.classList.add('text-weak');
                label.textContent = '🔴 Weak';
            } else if (score === 2) {
                bar.classList.add('strength-medium');
                bar.style.width = '66%';
                label.classList.add('text-medium');
                label.textContent = '🟡 Medium';
            } else if (score === 3) {
                bar.classList.add('strength-strong');
                bar.style.width = '100%';
                label.classList.add('text-strong');
                label.textContent = '🟢 Strong';
            }
        }

        function validatePasswords() {
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirmation').value;
            const errorMsg = document.getElementById('passwordMatchError');
            const submitBtn = document.getElementById('submitBtn');

            if (password && passwordConfirm) {
                if (password === passwordConfirm) {
                    errorMsg.classList.remove('show');
                    errorMsg.textContent = '';
                    submitBtn.disabled = false;
                } else {
                    errorMsg.classList.add('show');
                    errorMsg.textContent = 'Passwords do not match!';
                    submitBtn.disabled = true;
                }
            } else {
                errorMsg.classList.remove('show');
                submitBtn.disabled = false;
            }
        }

        function filterPhone(input) {
            // Strip any non-digit character immediately
            let digits = input.value.replace(/\D/g, '').slice(0, 11);
            // Enforce '09' prefix
            if (digits.length >= 1 && digits[0] !== '0') digits = '0' + digits.slice(0, 10);
            if (digits.length >= 2 && digits[1] !== '9') digits = digits[0] + '9' + digits.slice(2, 11);
            input.value = digits;
            const len = digits.length;
            const counter = document.getElementById('phoneCounter');
            counter.textContent = len + '/11';
            const valid = len === 11 && digits.startsWith('09');
            counter.className = 'phone-counter' + (valid ? ' ok' : '');
        }

        // Init phone counter if old value present
        document.addEventListener('DOMContentLoaded', function () {
            const phone = document.getElementById('phone');
            if (phone.value) filterPhone(phone);
        });

        document.getElementById('createUserForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirmation').value;
            if (password !== passwordConfirm) {
                e.preventDefault();
                document.getElementById('passwordMatchError').classList.add('show');
                document.getElementById('passwordMatchError').textContent = 'Passwords do not match!';
            }
        });
    </script>
@endsection
