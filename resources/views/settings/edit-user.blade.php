@extends('layout')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
    <div class="card">
        <div class="card-header">Edit User: {{ $user->name }}</div>
        <div class="card-body">
            <form action="{{ route('settings.update-user', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ $user->name }}" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ $user->email }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="staff" {{ $user->role === 'staff' ? 'selected' : '' }}>Staff</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status" required>
                            <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ $user->phone }}">
                    </div>

                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" value="{{ $user->address }}">
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update User
                    </button>
                    <a href="{{ route('settings.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>

            {{-- Change Password Section --}}
            <div style="margin-top: 30px; border-top: 2px solid #e9ecef; padding-top: 24px;">
                <button type="button" onclick="togglePwSection()"
                    style="background:none; border:none; cursor:pointer; display:flex; align-items:center; gap:8px; color:#1a6696; font-size:15px; font-weight:600; padding:0;">
                    <i class="fas fa-lock"></i> Change Password
                    <i class="fas fa-chevron-down" id="pwChevron" style="font-size:12px; transition:transform .2s;"></i>
                </button>

                <div id="pwSection" style="display:none; margin-top: 18px;">
                    @if(session('success') && str_contains(session('success'), 'Password'))
                        <div style="background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:6px; padding:10px 16px; margin-bottom:16px;">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    <p style="color:#666; font-size:13px; margin-bottom:18px;">
                        <i class="fas fa-shield-alt" style="color:#1a6696;"></i>
                        A 6-digit verification code will be sent to <strong>your</strong> email before the password is changed.
                    </p>

                    <form action="{{ route('settings.change-password.initiate', $user) }}" method="POST">
                        @csrf

                        <div class="form-row">
                            <div class="form-group">
                                <label>New Password <span style="color:red">*</span></label>
                                <div style="position:relative;">
                                    <input type="password" id="newPassword" name="new_password"
                                        placeholder="Enter new password"
                                        style="width:100%; padding:10px 40px 10px 12px; border:1px solid #ddd; border-radius:6px; box-sizing:border-box;"
                                        oninput="cpCheckStrength(); cpValidate()">
                                    <button type="button" onclick="cpToggle('newPassword', this)"
                                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#666;">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div style="margin-top:6px; height:5px; background:#eee; border-radius:4px; overflow:hidden;">
                                    <div id="cpStrengthBar" style="height:100%; width:0; border-radius:4px; transition:all .3s;"></div>
                                </div>
                                <div id="cpStrengthLabel" style="font-size:11px; font-weight:600; margin-top:4px;"></div>
                                <ul style="list-style:none; padding:0; margin:6px 0 0; font-size:11px;">
                                    <li id="cp-req-len"   style="color:#aaa; margin-bottom:2px;"><i class="fas fa-circle" style="font-size:7px"></i> 8–12 characters</li>
                                    <li id="cp-req-upper" style="color:#aaa; margin-bottom:2px;"><i class="fas fa-circle" style="font-size:7px"></i> At least 1 uppercase letter</li>
                                    <li id="cp-req-spec"  style="color:#aaa; margin-bottom:2px;"><i class="fas fa-circle" style="font-size:7px"></i> At least 1 special character</li>
                                </ul>
                                @error('new_password')
                                    <span style="color:#E74C3C; font-size:12px; display:block; margin-top:4px;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Confirm New Password <span style="color:red">*</span></label>
                                <div style="position:relative;">
                                    <input type="password" id="newPasswordConfirm" name="new_password_confirmation"
                                        placeholder="Re-enter new password"
                                        style="width:100%; padding:10px 40px 10px 12px; border:1px solid #ddd; border-radius:6px; box-sizing:border-box;"
                                        oninput="cpValidate()">
                                    <button type="button" onclick="cpToggle('newPasswordConfirm', this)"
                                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#666;">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div id="cpMatchError" style="color:#E74C3C; font-size:12px; margin-top:4px; display:none;">Passwords do not match.</div>
                            </div>
                        </div>

                        <button type="submit" id="cpSubmitBtn"
                            style="background:#1a6696; color:#fff; border:none; border-radius:6px; padding:10px 22px; cursor:pointer; font-size:14px; font-weight:600;">
                            <i class="fas fa-paper-plane"></i> Send OTP &amp; Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePwSection() {
            const sec  = document.getElementById('pwSection');
            const chev = document.getElementById('pwChevron');
            const open = sec.style.display === 'none';
            sec.style.display  = open ? 'block' : 'none';
            chev.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
        }

        @if($errors->hasAny(['new_password']))
        document.addEventListener('DOMContentLoaded', function () { togglePwSection(); });
        @endif

        function cpToggle(fieldId, btn) {
            const field = document.getElementById(fieldId);
            const icon  = btn.querySelector('i');
            field.type  = field.type === 'password' ? 'text' : 'password';
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }

        function cpCheckStrength() {
            const val        = document.getElementById('newPassword').value;
            const bar        = document.getElementById('cpStrengthBar');
            const label      = document.getElementById('cpStrengthLabel');
            const hasLen     = val.length >= 8 && val.length <= 12;
            const hasUpper   = /[A-Z]/.test(val);
            const hasSpecial = /[\W_]/.test(val);

            document.getElementById('cp-req-len').style.color   = hasLen     ? '#27AE60' : '#aaa';
            document.getElementById('cp-req-upper').style.color = hasUpper   ? '#27AE60' : '#aaa';
            document.getElementById('cp-req-spec').style.color  = hasSpecial ? '#27AE60' : '#aaa';

            const score = [hasLen, hasUpper, hasSpecial].filter(Boolean).length;
            const cfg = [
                { w: '0%',   bg: '',         t: '',           c: '' },
                { w: '33%',  bg: '#E74C3C',  t: '🔴 Weak',   c: '#E74C3C' },
                { w: '66%',  bg: '#F39C12',  t: '🟡 Medium', c: '#F39C12' },
                { w: '100%', bg: '#27AE60',  t: '🟢 Strong', c: '#27AE60' },
            ];
            const c = val.length === 0 ? cfg[0] : cfg[score];
            bar.style.width      = c.w;
            bar.style.background = c.bg;
            label.textContent    = c.t;
            label.style.color    = c.c;
        }

        function cpValidate() {
            const pw  = document.getElementById('newPassword').value;
            const cpw = document.getElementById('newPasswordConfirm').value;
            const err = document.getElementById('cpMatchError');
            const btn = document.getElementById('cpSubmitBtn');
            if (cpw) {
                const match    = pw === cpw;
                err.style.display = match ? 'none' : 'block';
                btn.disabled      = !match;
            } else {
                err.style.display = 'none';
                btn.disabled      = false;
            }
        }
    </script>
@endsection
