<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - ETOK Car AC Services</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Bebas+Neue&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* ── Forgot Password page overrides ── */
        .fp-card {
            background: rgba(255,255,255,0.13);
            border-radius: 28px;
            padding: 44px 42px;
            max-width: 460px;
            width: 92%;
            border: 1.5px solid rgba(255,255,255,0.22);
            box-shadow: 0 20px 60px rgba(0,0,0,0.35);
            .nav-title {
    font-family: 'Bebas Neue', sans-serif;
    font-weight: 400;
    font-style: italic;
}
        }
        .fp-title {
            text-align: center;
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 6px;
            font-style: italic;
        }
        .fp-subtitle {
            text-align: center;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
            margin-bottom: 28px;
        }

        /* Steps */
        .fp-step { display: none; }
        .fp-step.active { display: block; }

        /* Step indicator */
        .step-indicator {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            margin-bottom: 28px;
        }
        .step-dot {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            border: 2px solid rgba(255,255,255,0.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.45);
            transition: all 0.3s;
            flex-shrink: 0;
        }
        .step-dot.active {
            background: var(--orange);
            border-color: var(--orange);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(245,166,35,0.25);
        }
        .step-dot.done {
            background: #4CAF82;
            border-color: #4CAF82;
            color: #fff;
        }
        .step-line {
            width: 48px; height: 2px;
            background: rgba(255,255,255,0.15);
            transition: background 0.3s;
        }
        .step-line.done { background: #4CAF82; }

        /* Input fields styled like login.php */
        .fp-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }
        .fp-input-wrap .fi-icon {
            position: absolute;
            left: 13px;
            color: rgba(255,255,255,0.6);
            font-size: 1.1rem;
            pointer-events: none;
            z-index: 2;
        }
        .fp-input-wrap input {
            width: 100%;
            padding: 13px 42px;
            background: transparent !important;
            border: 1.5px solid rgba(255,255,255,0.45) !important;
            border-radius: 12px !important;
            font-size: 0.95rem;
            color: #fff;
            font-family: inherit;
            transition: border-color 0.2s;
            outline: none;
        }
        .fp-input-wrap input::placeholder { color: rgba(255,255,255,0.55); }
        .fp-input-wrap input:focus { border-color: var(--orange) !important; }
        .fp-input-wrap input.is-invalid { border-color: #E57373 !important; }
        .fp-input-wrap input.is-valid   { border-color: #4CAF82 !important; }
        .fp-input-wrap .eye-toggle {
            position: absolute; right: 13px;
            background: none; border: none;
            color: rgba(255,255,255,0.55);
            font-size: 1rem; cursor: pointer; z-index: 2;
        }
        .fp-input-wrap .eye-toggle:hover { color: #fff; }

        /* Feedback text */
        .fp-feedback {
            font-size: 0.75rem;
            min-height: 1.1em;
            margin-bottom: 12px;
            padding-left: 4px;
            line-height: 1.3;
        }
        .fp-feedback.error { color: #E57373; }
        .fp-feedback.success { color: #4CAF82; }

        /* Password strength */
        .pass-segs {
            display: flex; gap: 4px; margin: 6px 0 5px;
        }
        .fp-pass-seg {
            flex: 1; height: 4px; border-radius: 4px;
            background: rgba(255,255,255,0.12);
            transition: background 0.25s;
        }
        .fp-pass-checks {
            display: flex; flex-wrap: wrap; gap: 4px 10px;
            margin-bottom: 14px;
        }
        .fp-pass-check {
            font-size: 0.72rem; font-weight: 600;
            color: rgba(255,255,255,0.4);
            transition: color 0.2s;
        }
        .fp-pass-check.ok { color: #4CAF82; }

        /* OTP boxes */
        .otp-boxes {
            display: flex; gap: 10px;
            justify-content: center;
            margin-bottom: 4px;
        }
        .otp-box {
            width: 50px; height: 56px;
            text-align: center;
            font-size: 1.5rem; font-weight: 700;
            background: transparent !important;
            border: 1.5px solid rgba(255,255,255,0.4) !important;
            border-radius: 12px !important;
            color: #fff;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
            caret-color: var(--orange);
        }
        .otp-box:focus { border-color: var(--orange) !important; }
        .otp-box.filled { border-color: rgba(76,175,130,0.6) !important; }
        .otp-box.error  { border-color: #E57373 !important; animation: shake 0.35s ease; }

        @keyframes shake {
            0%,100% { transform: translateX(0); }
            20%,60%  { transform: translateX(-5px); }
            40%,80%  { transform: translateX(5px); }
        }

        /* Countdown timer */
        .otp-timer {
            text-align: center;
            font-size: 0.8rem;
            color: rgba(255,255,255,0.5);
            margin-bottom: 16px;
        }
        .otp-timer span { color: var(--orange); font-weight: 700; }
        .otp-resend-btn {
            background: none; border: none; padding: 0;
            color: var(--orange); font-weight: 700;
            font-size: 0.8rem; cursor: pointer;
            font-family: inherit;
            text-decoration: underline;
        }
        .otp-resend-btn:disabled { color: rgba(255,255,255,0.35); text-decoration: none; cursor: not-allowed; }

        /* Buttons */
        .fp-btn {
            width: 100%; padding: 13px;
            border: none; border-radius: 14px;
            background: rgba(245,166,35,0.85);
            color: #fff; font-size: 1rem; font-weight: 700;
            font-family: inherit; cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 6px;
        }
        .fp-btn:hover:not(:disabled) { background: var(--orange2); transform: translateY(-1px); }
        .fp-btn:disabled { opacity: 0.55; cursor: not-allowed; transform: none; }
        .fp-btn .spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
        }
        .fp-btn.loading .spinner { display: block; }
        .fp-btn.loading .btn-label { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Back link */
        .fp-back {
            text-align: center;
            margin-top: 20px;
            font-size: 0.83rem;
        }
        .fp-back a {
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            transition: color 0.2s;
        }
        .fp-back a:hover { color: var(--orange); }

        /* Success screen */
        .fp-success-icon {
            width: 72px; height: 72px;
            background: rgba(76,175,130,0.15);
            border: 2px solid #4CAF82;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem; color: #4CAF82;
        }

        /* Alert */
        .fp-alert {
            border-radius: 10px; padding: 10px 14px;
            font-size: 0.83rem; font-weight: 600;
            margin-bottom: 16px; display: none;
            align-items: center; gap: 8px;
        }
        .fp-alert.show { display: flex; }
        .fp-alert.error { background: rgba(229,115,115,0.15); border: 1px solid rgba(229,115,115,0.4); color: #E57373; }
        .fp-alert.success { background: rgba(76,175,130,0.15); border: 1px solid rgba(76,175,130,0.4); color: #4CAF82; }

        /* Divider label */
        .fp-label {
            font-size: 0.72rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.6px;
            color: rgba(255,255,255,0.45);
            margin-bottom: 6px;
            display: block;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/logo.png" alt="ETOK Logo">
                <span class="nav-title">
                    <span class="text-car">Car</span>
                    <span class="text-air"> Air</span>
                    <span class="text-conditioning"> Conditioning</span>
                    <span class="text-services"> Services</span>
                </span>
            </a>
        </div>
    </nav>

    <!-- Main Section -->
    <section class="login-section">
        <div class="fp-card">

            <!-- Title -->
            <h1 class="fp-title">Reset <span style="color:var(--orange)">Password</span></h1>
            <p class="fp-subtitle">We'll send a verification code to your email</p>

            <!-- Step Indicator -->
            <div class="step-indicator">
                <div class="step-dot active" id="dot1">1</div>
                <div class="step-line" id="line1"></div>
                <div class="step-dot" id="dot2">2</div>
                <div class="step-line" id="line2"></div>
                <div class="step-dot" id="dot3">3</div>
            </div>

            <!-- Global alert -->
            <div class="fp-alert" id="fpAlert">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span id="fpAlertMsg"></span>
            </div>

            <!-- ═══ STEP 1: Email ═══ -->
            <div class="fp-step active" id="step1">
                <span class="fp-label">Your Email Address</span>
                <div class="fp-input-wrap">
                    <i class="bi bi-envelope-fill fi-icon"></i>
                    <input type="email" id="fpEmail" placeholder="Enter your registered email" autocomplete="off">
                </div>
                <div class="fp-feedback" id="fbEmail"></div>

                <button class="fp-btn" id="btnSendOtp" onclick="sendOtp()">
                    <div class="spinner"></div>
                    <span class="btn-label"><i class="bi bi-send-fill"></i> Send OTP</span>
                </button>
            </div>

            <!-- ═══ STEP 2: OTP ═══ -->
            <div class="fp-step" id="step2">
                <p style="text-align:center;color:rgba(255,255,255,0.65);font-size:.85rem;margin-bottom:18px;">
                    Enter the 6-digit code sent to<br>
                    <strong style="color:#fff;" id="otpEmailDisplay"></strong>
                </p>

                <div class="otp-boxes">
                    <input class="otp-box" id="otp0" maxlength="1" inputmode="numeric">
                    <input class="otp-box" id="otp1" maxlength="1" inputmode="numeric">
                    <input class="otp-box" id="otp2" maxlength="1" inputmode="numeric">
                    <input class="otp-box" id="otp3" maxlength="1" inputmode="numeric">
                    <input class="otp-box" id="otp4" maxlength="1" inputmode="numeric">
                    <input class="otp-box" id="otp5" maxlength="1" inputmode="numeric">
                </div>
                <div class="fp-feedback" id="fbOtp" style="text-align:center;"></div>

                <div class="otp-timer" id="otpTimerWrap">
                    Code expires in <span id="otpCountdown">05:00</span>
                </div>

                <div style="text-align:center;margin-bottom:16px;">
                    <button class="otp-resend-btn" id="btnResend" onclick="resendOtp()">
                        <i class="bi bi-arrow-clockwise"></i> Resend Code
                    </button>
                </div>

                <button class="fp-btn" id="btnVerifyOtp" onclick="verifyOtp()">
                    <div class="spinner"></div>
                    <span class="btn-label"><i class="bi bi-shield-check"></i> Verify Code</span>
                </button>
            </div>

            <!-- ═══ STEP 3: New Password ═══ -->
            <div class="fp-step" id="step3">
                <span class="fp-label">New Password</span>
                <div class="fp-input-wrap">
                    <i class="bi bi-lock-fill fi-icon"></i>
                    <input type="password" id="fpNewPass" placeholder="Min. 8 chars — upper, lower, number, symbol" autocomplete="new-password">
                    <button class="eye-toggle" type="button" onclick="toggleEye('fpNewPass','eyeNew')">
                        <i class="bi bi-eye" id="eyeNew"></i>
                    </button>
                </div>
                <div class="fp-feedback" id="fbNewPass"></div>

                <!-- Strength bar -->
                <div id="fpPassStrengthWrap" style="display:none;">
                    <div class="pass-segs">
                        <div class="fp-pass-seg" id="fpSeg0"></div>
                        <div class="fp-pass-seg" id="fpSeg1"></div>
                        <div class="fp-pass-seg" id="fpSeg2"></div>
                        <div class="fp-pass-seg" id="fpSeg3"></div>
                        <div class="fp-pass-seg" id="fpSeg4"></div>
                    </div>
                    <div class="fp-pass-checks">
                        <span class="fp-pass-check" id="fpc-len"><i class="bi bi-x-circle-fill"></i> 8+ chars</span>
                        <span class="fp-pass-check" id="fpc-upper"><i class="bi bi-x-circle-fill"></i> Uppercase</span>
                        <span class="fp-pass-check" id="fpc-lower"><i class="bi bi-x-circle-fill"></i> Lowercase</span>
                        <span class="fp-pass-check" id="fpc-num"><i class="bi bi-x-circle-fill"></i> Number</span>
                        <span class="fp-pass-check" id="fpc-sym"><i class="bi bi-x-circle-fill"></i> Symbol (!@#$…)</span>
                    </div>
                </div>

                <span class="fp-label" style="margin-top:4px;">Confirm Password</span>
                <div class="fp-input-wrap">
                    <i class="bi bi-lock-fill fi-icon"></i>
                    <input type="password" id="fpConfirmPass" placeholder="Re-enter your new password" autocomplete="new-password">
                    <button class="eye-toggle" type="button" onclick="toggleEye('fpConfirmPass','eyeConfirm')">
                        <i class="bi bi-eye" id="eyeConfirm"></i>
                    </button>
                </div>
                <div class="fp-feedback" id="fbConfirmPass"></div>

                <button class="fp-btn" id="btnResetPass" onclick="resetPassword()">
                    <div class="spinner"></div>
                    <span class="btn-label"><i class="bi bi-key-fill"></i> Reset Password</span>
                </button>
            </div>

            <!-- ═══ STEP 4: Success ═══ -->
            <div class="fp-step" id="step4">
                <div class="fp-success-icon">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h5 style="text-align:center;color:#fff;font-weight:800;margin-bottom:8px;">Password Reset!</h5>
                <p style="text-align:center;color:rgba(255,255,255,0.6);font-size:.85rem;margin-bottom:24px;">
                    Your password has been updated successfully.<br>You can now log in with your new password.
                </p>
                <a href="login.php" class="fp-btn" style="text-decoration:none;">
                    <i class="bi bi-box-arrow-in-right"></i> Go to Login
                </a>
            </div>

            <!-- Back to login (shown on steps 1–3) -->
            <div class="fp-back" id="backToLogin">
                <a href="login.php"><i class="bi bi-arrow-left me-1"></i> Back to Login</a>
            </div>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // ═══════════════════════════════════════════════════════════
    //  ETOK Forgot Password — Inline JS
    // ═══════════════════════════════════════════════════════════

    var fp_email        = '';
    var fp_token        = '';
    var otp_timer       = null;
    var _passStepInited = false;

    // ── Step navigation ──────────────────────────────────────
    function goToStep(n) {
        for (var i = 1; i <= 4; i++) {
            var s = document.getElementById('step' + i);
            if (s) s.classList.toggle('active', i === n);
        }
        for (var d = 1; d <= 3; d++) {
            var dot  = document.getElementById('dot'  + d);
            var line = document.getElementById('line' + d);
            if (dot) {
                dot.classList.remove('active', 'done');
                if (d < n)  dot.classList.add('done');
                if (d === n) dot.classList.add('active');
            }
            if (line && d <= 2) line.classList.toggle('done', d < n);
        }
        var back = document.getElementById('backToLogin');
        if (back) back.style.display = n === 4 ? 'none' : 'block';
        clearAlert();
    }

    // ── Step 1: Send OTP ─────────────────────────────────────
    function sendOtp() {
        clearAlert();
        var emailEl = document.getElementById('fpEmail');
        var email   = emailEl ? emailEl.value.trim() : '';
        var err     = validateFpEmail(email);
        if (err) { showFeedback('fbEmail', err, 'error'); emailEl.classList.add('is-invalid'); return; }
        showFeedback('fbEmail', '', '');
        emailEl.classList.remove('is-invalid');
        fp_email = email;
        setBtnLoading('btnSendOtp', true);
        fetchFP('api_forgot_password.php', 'POST', { action: 'send_otp', email: email }, function(data) {
            setBtnLoading('btnSendOtp', false);
            if (data && data.success) {
                var disp = document.getElementById('otpEmailDisplay');
                if (disp) disp.textContent = email;
                goToStep(2);
                initOtpBoxes();
                startCountdown(300);
            } else {
                showAlert((data && data.message) || 'Email not found in our system.', 'error');
            }
        });
    }

    function validateFpEmail(v) {
        if (!v) return 'Email is required.';
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return 'Enter a valid email address.';
        return '';
    }

    // ── OTP boxes ────────────────────────────────────────────
    function initOtpBoxes() {
        for (var i = 0; i < 6; i++) {
            (function(idx) {
                var box = document.getElementById('otp' + idx);
                if (!box) return;
                box.value = '';
                box.classList.remove('filled', 'error');
                // clone to remove old listeners
                var fresh = box.cloneNode(true);
                box.parentNode.replaceChild(fresh, box);
                fresh.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(-1);
                    if (this.value) {
                        this.classList.add('filled');
                        var next = document.getElementById('otp' + (idx + 1));
                        if (next) next.focus();
                    } else {
                        this.classList.remove('filled');
                    }
                });
                fresh.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && !this.value) {
                        var prev = document.getElementById('otp' + (idx - 1));
                        if (prev) { prev.value = ''; prev.classList.remove('filled'); prev.focus(); }
                    }
                });
                fresh.addEventListener('paste', function(e) {
                    e.preventDefault();
                    var pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '');
                    for (var j = 0; j < 6 && j < pasted.length; j++) {
                        var b = document.getElementById('otp' + j);
                        if (b) { b.value = pasted[j]; b.classList.add('filled'); }
                    }
                    var last = document.getElementById('otp' + Math.min(pasted.length, 5));
                    if (last) last.focus();
                });
            })(i);
        }
        var first = document.getElementById('otp0');
        if (first) first.focus();
    }

    function getOtpValue() {
        var code = '';
        for (var i = 0; i < 6; i++) {
            var b = document.getElementById('otp' + i);
            code += b ? (b.value || '') : '';
        }
        return code;
    }

    function setOtpError() {
        for (var i = 0; i < 6; i++) {
            var b = document.getElementById('otp' + i);
            if (b) { b.classList.add('error'); b.classList.remove('filled'); }
        }
        setTimeout(function() {
            for (var i = 0; i < 6; i++) {
                var b = document.getElementById('otp' + i);
                if (b) b.classList.remove('error');
            }
        }, 600);
    }

    // ── Countdown timer ──────────────────────────────────────
    function startCountdown(seconds) {
        clearInterval(otp_timer);
        function tick() {
            var el = document.getElementById('otpCountdown');
            if (!el) { clearInterval(otp_timer); return; }
            var m = Math.floor(seconds / 60), s = seconds % 60;
            el.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
            if (seconds <= 0) {
                clearInterval(otp_timer);
                var wrap = document.getElementById('otpTimerWrap');
                if (wrap) wrap.innerHTML = 'Code has <span style="color:#E57373;">expired</span>. Request a new one.';
            }
            seconds--;
        }
        tick();
        otp_timer = setInterval(tick, 1000);
    }

    function resendOtp() {
        clearAlert();
        showFeedback('fbOtp', '', '');
        for (var i = 0; i < 6; i++) {
            var b = document.getElementById('otp' + i);
            if (b) { b.value = ''; b.classList.remove('filled', 'error'); }
        }
        var btn = document.getElementById('btnResend');
        if (btn) { btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Sending...'; }

        fetchFP('api_forgot_password.php', 'POST', { action: 'send_otp', email: fp_email }, function(data) {
            if (btn) { btn.disabled = false; btn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Resend Code'; }
            if (data && data.success) {
                var wrap = document.getElementById('otpTimerWrap');
                if (wrap) wrap.innerHTML = 'Code expires in <span id="otpCountdown">05:00</span>';
                startCountdown(300);
                showAlert('A new code has been sent to your email.', 'success');
                var first = document.getElementById('otp0'); if (first) first.focus();
            } else {
                showAlert((data && data.message) || 'Failed to resend. Try again.', 'error');
            }
        });
    }

    // ── Step 2: Verify OTP ───────────────────────────────────
    function verifyOtp() {
        clearAlert();
        var code = getOtpValue();
        if (code.length < 6) { showFeedback('fbOtp', 'Please enter all 6 digits.', 'error'); setOtpError(); return; }
        showFeedback('fbOtp', '', '');
        setBtnLoading('btnVerifyOtp', true);
        fetchFP('api_forgot_password.php', 'POST', { action: 'verify_otp', email: fp_email, otp: code }, function(data) {
            setBtnLoading('btnVerifyOtp', false);
            if (data && data.success) {
                fp_token = data.token || '';
                clearInterval(otp_timer);
                goToStep(3);
                initPasswordStep();
            } else {
                setOtpError();
                showFeedback('fbOtp', (data && data.message) || 'Invalid or expired code.', 'error');
            }
        });
    }

    // ── Step 3: Password ─────────────────────────────────────
    function initPasswordStep() {
        var passEl    = document.getElementById('fpNewPass');
        var confirmEl = document.getElementById('fpConfirmPass');
        if (passEl)    { passEl.value    = ''; passEl.classList.remove('is-invalid','is-valid'); }
        if (confirmEl) { confirmEl.value = ''; confirmEl.classList.remove('is-invalid','is-valid'); }
        showFeedback('fbNewPass', '', '');
        showFeedback('fbConfirmPass', '', '');
        fpUpdateStrength('');
        if (_passStepInited) return;
        _passStepInited = true;
        if (passEl) {
            passEl.addEventListener('input', function() {
                fpUpdateStrength(this.value);
                var err = validateFpPass(this.value);
                showFeedback('fbNewPass', err, err ? 'error' : (this.value ? 'success' : ''));
                passEl.classList.toggle('is-invalid', !!err);
                passEl.classList.toggle('is-valid', !err && this.value.length > 0);
                if (confirmEl && confirmEl.value) {
                    var mm = confirmEl.value !== this.value;
                    showFeedback('fbConfirmPass', mm ? 'Passwords do not match.' : '', mm ? 'error' : 'success');
                    confirmEl.classList.toggle('is-invalid', mm);
                    confirmEl.classList.toggle('is-valid', !mm);
                }
            });
        }
        if (confirmEl) {
            confirmEl.addEventListener('input', function() {
                var mm = this.value !== (passEl ? passEl.value : '');
                showFeedback('fbConfirmPass', mm ? 'Passwords do not match.' : (this.value ? '' : ''), mm ? 'error' : (this.value ? 'success' : ''));
                confirmEl.classList.toggle('is-invalid', !!mm && this.value.length > 0);
                confirmEl.classList.toggle('is-valid',   !mm  && this.value.length > 0);
            });
        }
    }

    function validateFpPass(v) {
        if (!v)                      return 'Password is required.';
        if (v.length < 8)            return 'Password must be at least 8 characters.';
        if (!/[A-Z]/.test(v))        return 'Must include at least one uppercase letter (A-Z).';
        if (!/[a-z]/.test(v))        return 'Must include at least one lowercase letter (a-z).';
        if (!/[0-9]/.test(v))        return 'Must include at least one number (0-9).';
        if (!/[^A-Za-z0-9]/.test(v)) return 'Must include at least one special character (!@#$...).';
        return '';
    }

    function fpUpdateStrength(v) {
        var wrap = document.getElementById('fpPassStrengthWrap');
        if (!wrap) return;
        wrap.style.display = v.length > 0 ? 'block' : 'none';
        var checks = { 'fpc-len': v.length >= 8, 'fpc-upper': /[A-Z]/.test(v), 'fpc-lower': /[a-z]/.test(v), 'fpc-num': /[0-9]/.test(v), 'fpc-sym': /[^A-Za-z0-9]/.test(v) };
        var labels = { 'fpc-len':'8+ chars','fpc-upper':'Uppercase','fpc-lower':'Lowercase','fpc-num':'Number','fpc-sym':'Symbol (!@#$...)' };
        var passed = 0;
        for (var key in checks) {
            var ok = checks[key], el = document.getElementById(key);
            if (el) { el.className = 'fp-pass-check' + (ok ? ' ok' : ''); el.innerHTML = (ok ? '<i class="bi bi-check-circle-fill"></i> ' : '<i class="bi bi-x-circle-fill"></i> ') + labels[key]; }
            if (ok) passed++;
        }
        var fc = passed <= 2 ? '#E57373' : passed === 3 ? '#F5A623' : passed === 4 ? '#f0c040' : '#4CAF82';
        for (var i = 0; i < 5; i++) { var seg = document.getElementById('fpSeg' + i); if (seg) seg.style.background = i < passed ? fc : 'rgba(255,255,255,0.12)'; }
    }

    // ── Step 3: Reset Password ───────────────────────────────
    function resetPassword() {
        clearAlert();
        var newPass     = document.getElementById('fpNewPass')     ? document.getElementById('fpNewPass').value     : '';
        var confirmPass = document.getElementById('fpConfirmPass') ? document.getElementById('fpConfirmPass').value : '';
        var passErr = validateFpPass(newPass);
        if (passErr) { showFeedback('fbNewPass', passErr, 'error'); document.getElementById('fpNewPass').classList.add('is-invalid'); return; }
        if (newPass !== confirmPass) { showFeedback('fbConfirmPass', 'Passwords do not match.', 'error'); document.getElementById('fpConfirmPass').classList.add('is-invalid'); return; }
        setBtnLoading('btnResetPass', true);
        fetchFP('api_forgot_password.php', 'POST', { action: 'reset_password', email: fp_email, token: fp_token, password: newPass }, function(data) {
            setBtnLoading('btnResetPass', false);
            if (data && data.success) { goToStep(4); }
            else { showAlert((data && data.message) || 'Reset failed. Please try again.', 'error'); }
        });
    }

    // ── Eye toggle ───────────────────────────────────────────
    function toggleEye(inputId, iconId) {
        var inp = document.getElementById(inputId), icon = document.getElementById(iconId);
        if (!inp) return;
        if (inp.type === 'password') { inp.type = 'text'; if (icon) { icon.classList.remove('bi-eye'); icon.classList.add('bi-eye-slash'); } }
        else { inp.type = 'password'; if (icon) { icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye'); } }
    }

    // ── UI helpers ───────────────────────────────────────────
    function showFeedback(id, msg, type) {
        var el = document.getElementById(id); if (!el) return;
        el.textContent = msg;
        el.className   = 'fp-feedback ' + (type || '');
    }
    function showAlert(msg, type) {
        var el = document.getElementById('fpAlert'), txt = document.getElementById('fpAlertMsg');
        if (!el || !txt) return;
        txt.textContent = msg;
        el.className    = 'fp-alert show ' + (type || 'error');
    }
    function clearAlert() {
        var el = document.getElementById('fpAlert'); if (el) el.className = 'fp-alert';
    }
    function setBtnLoading(btnId, loading) {
        var btn = document.getElementById(btnId); if (!btn) return;
        btn.disabled = loading;
        btn.classList.toggle('loading', loading);
    }

    // ── Fetch wrapper ────────────────────────────────────────
    function fetchFP(url, method, body, callback) {
        var opts = { method: method, headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) };
        fetch(url, opts)
            .then(function(r) { return r.text(); })
            .then(function(text) {
                // Strip any PHP warnings/notices before the JSON
                var jsonStart = text.indexOf('{');
                var clean     = jsonStart >= 0 ? text.substring(jsonStart) : text;
                try { callback(JSON.parse(clean)); }
                catch(e) { console.error('[FP] Parse error:', text); callback({ success: false, message: 'Server error. Check PHP logs.' }); }
            })
            .catch(function(err) { callback({ success: false, message: 'Connection error: ' + err.message }); });
    }

    // ── Live email validation ────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        var emailEl = document.getElementById('fpEmail');
        if (emailEl) {
            emailEl.addEventListener('input', function() {
                var err = validateFpEmail(this.value.trim());
                showFeedback('fbEmail', err, err ? 'error' : (this.value ? 'success' : ''));
                emailEl.classList.toggle('is-invalid', !!err && this.value.length > 0);
                emailEl.classList.toggle('is-valid',   !err  && this.value.length > 0);
            });
            emailEl.addEventListener('keydown', function(e) { if (e.key === 'Enter') sendOtp(); });
        }
    });
    </script>
</body>
</html>