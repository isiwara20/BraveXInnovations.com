<?php
$pageTitle = "Login - BRAVEX INNOVATIONS";
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../helpers/sms.php';

$pagePreloadImages = [asset_image_url('assets/images/bravex-login.jpg')];
require_once __DIR__ . '/partials/header.php';

$otpLoginEnabled = ezymart_sms_is_configured();
$altLoginEnabled = $otpLoginEnabled;

// Get flash messages
$loginError = $_SESSION['login_error'] ?? '';
$loginEmail = $_SESSION['login_email'] ?? '';
unset($_SESSION['login_error'], $_SESSION['login_email']);
?>

<!-- Login Section -->
<section class="login-section">
    <div class="container">
        <div class="login-wrapper">
            <!-- Left: Login Form -->
            <div class="login-form-container">
                <h1>Welcome Back!</h1>
                <p class="login-subtitle">Login to your BRAVEX INNOVATIONS account</p>

                <?php if ($altLoginEnabled): ?>
                <div class="login-method-tabs" role="tablist" aria-label="Login method">
                    <button type="button" class="login-method-tab is-active" data-login-tab="email" role="tab" aria-selected="true">Email</button>
                    <?php if ($otpLoginEnabled): ?>
                    <button type="button" class="login-method-tab" data-login-tab="phone" role="tab" aria-selected="false">Phone OTP</button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <div class="login-panels-stage">
                <div class="login-panel is-active" id="loginPanelEmail" data-login-panel="email" role="tabpanel">
                    <form action="<?php echo BASE_URL; ?>controllers/AuthController.php" method="POST" class="login-form" data-turbo="false">
                        <input type="hidden" name="action" value="login">

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <div class="input-wrapper">
                                <i class="fas fa-user input-icon"></i>
                                <input type="email" id="email" name="email"
                                       placeholder="Enter your email"
                                       value="<?php echo htmlspecialchars($loginEmail); ?>" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" id="password" name="password"
                                       placeholder="Enter your password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" name="remember">
                                <span class="checkmark"></span>
                                Remember Me
                            </label>
                            <a href="<?php echo BASE_URL; ?>forgot-password.php" class="forgot-password">Forgot Password?</a>
                        </div>

                        <button type="submit" class="btn-login">
                            <span>Login</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>
                </div>

                <?php if ($otpLoginEnabled): ?>
                <div class="login-panel" id="loginPanelPhone" data-login-panel="phone" role="tabpanel" aria-hidden="true">
                    <form id="otpLoginForm" class="login-form" novalidate>
                        <div class="login-otp-field-stack">
                            <div class="form-group" id="otpPhoneGroup">
                                <label for="otpPhone">Phone Number</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-phone-alt input-icon"></i>
                                    <input type="tel" id="otpPhone" name="phone" placeholder="07X XXX XXXX" autocomplete="tel" required>
                                </div>
                                <p class="login-field-hint">We will send a 6-digit code to verify your number.</p>
                            </div>

                            <div class="form-group login-otp-code-slot" id="otpCodeGroup" aria-hidden="true">
                                <label class="login-otp-code-label" id="otpCodeLabel">Verification Code</label>
                                <div class="login-otp-boxes" id="otpCodeBoxes" role="group" aria-labelledby="otpCodeLabel">
                                    <input type="text" class="login-otp-box" inputmode="numeric" maxlength="1" pattern="[0-9]" autocomplete="one-time-code" data-otp-index="0" disabled aria-label="Digit 1 of 6">
                                    <input type="text" class="login-otp-box" inputmode="numeric" maxlength="1" pattern="[0-9]" data-otp-index="1" disabled aria-label="Digit 2 of 6">
                                    <input type="text" class="login-otp-box" inputmode="numeric" maxlength="1" pattern="[0-9]" data-otp-index="2" disabled aria-label="Digit 3 of 6">
                                    <input type="text" class="login-otp-box" inputmode="numeric" maxlength="1" pattern="[0-9]" data-otp-index="3" disabled aria-label="Digit 4 of 6">
                                    <input type="text" class="login-otp-box" inputmode="numeric" maxlength="1" pattern="[0-9]" data-otp-index="4" disabled aria-label="Digit 5 of 6">
                                    <input type="text" class="login-otp-box" inputmode="numeric" maxlength="1" pattern="[0-9]" data-otp-index="5" disabled aria-label="Digit 6 of 6">
                                </div>
                            </div>

                            <div class="login-otp-profile-slot" id="otpProfileGroup" hidden>
                                <p class="login-otp-profile-intro">New here? Enter your details to create your account.</p>
                                <div class="form-group login-otp-profile-field">
                                    <label for="otpName">Full Name</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-user input-icon"></i>
                                        <input type="text" id="otpName" name="name" placeholder="Enter your full name" autocomplete="name">
                                    </div>
                                </div>
                                <div class="form-group login-otp-profile-field">
                                    <label for="otpEmail">Email Address</label>
                                    <div class="input-wrapper">
                                        <i class="fas fa-envelope input-icon"></i>
                                        <input type="email" id="otpEmail" name="email" placeholder="Enter your email address" autocomplete="email">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="login-panel-spacer" aria-hidden="true"></div>

                        <div class="login-otp-message-slot">
                            <div class="login-otp-message is-collapsed" id="otpLoginMessage"></div>
                        </div>

                        <div class="login-otp-actions">
                            <button type="button" class="btn-login" id="otpSendBtn">
                                <span>Send OTP</span>
                                <i class="fas fa-paper-plane"></i>
                            </button>
                            <button type="button" class="btn-login btn-login-secondary" id="otpVerifyBtn" hidden>
                                <span>Verify &amp; Login</span>
                                <i class="fas fa-check"></i>
                            </button>
                            <button type="button" class="login-otp-back" id="otpChangePhoneBtn" hidden>Change phone number</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
                </div>

                <div class="login-social-block">
                    <div class="login-divider"><span>Or continue with</span></div>
                    <div class="login-social-buttons">
                        <a href="<?php echo BASE_URL; ?>controllers/OAuthController.php?provider=google" class="login-social-btn login-social-btn--google" data-turbo="false" title="Sign in with Google">
                            <svg class="login-social-svg" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                            </svg>
                            <span>Google</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>controllers/OAuthController.php?provider=facebook" class="login-social-btn login-social-btn--facebook" data-turbo="false" title="Sign in with Facebook">
                            <svg class="login-social-svg" width="20" height="20" viewBox="0 0 24 24" fill="#ffffff" aria-hidden="true">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            <span>Facebook</span>
                        </a>
                    </div>
                </div>

                <p class="register-link">
                    Don't have an account? <a href="<?php echo BASE_URL; ?>register.php">Register Now</a>
                </p>
            </div>

            <!-- Right: Branding Panel -->
            <div class="login-brand-panel">
                <?php echo render_asset_image('assets/images/bravex-login.jpg', [
                    'alt' => 'Style That Defines You',
                    'class' => 'brand-panel-img',
                    'fetchpriority' => 'high',
                    'loading' => 'eager',
                    'decoding' => 'async',
                ]); ?>
            </div>
        </div>
    </div>
</section>

<?php if ($loginError): ?>
<div class="cl-auth-overlay show" id="loginErrorModal" role="dialog" aria-modal="true" aria-labelledby="loginErrorTitle" style="display:flex;">
    <div class="cl-auth-modal cl-auth-modal-error">
        <div class="cl-auth-icon-wrap error">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h3 class="cl-auth-modal-title" id="loginErrorTitle">Login Failed</h3>
        <p class="cl-auth-modal-desc"><?php echo htmlspecialchars($loginError); ?></p>
        <div class="cl-auth-modal-actions">
            <button type="button" class="cl-auth-btn cl-auth-btn-danger" id="loginErrorDismissBtn">
                <i class="fas fa-redo-alt"></i>
                <span>Try Again</span>
            </button>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.cl-auth-overlay {
    position: fixed;
    inset: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    z-index: 9999999;
    align-items: center;
    justify-content: center;
    padding: 20px;
    box-sizing: border-box;
    animation: clAuthFadeIn 0.25s ease;
}
.cl-auth-overlay.show { display: flex !important; }
@keyframes clAuthFadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes clAuthScaleIn {
    from { opacity: 0; transform: scale(0.92) translateY(12px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
.cl-auth-modal {
    background: #ffffff;
    border-radius: 20px;
    max-width: 440px;
    width: 100%;
    padding: 36px 28px 30px;
    text-align: center;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
    animation: clAuthScaleIn 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
.cl-auth-icon-wrap {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    margin: 0 auto 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
}
.cl-auth-icon-wrap.error {
    background: #fef2f2;
    color: #ef4444;
    border: 3px solid #fecaca;
    box-shadow: 0 0 24px rgba(239, 68, 68, 0.22);
}
.cl-auth-modal-title {
    font-size: 21px;
    font-weight: 700;
    color: #2A1A0E;
    margin: 0 0 10px;
    line-height: 1.3;
}
.cl-auth-modal-desc {
    font-size: 14px;
    color: #64748b;
    line-height: 1.55;
    margin: 0 0 22px;
    word-break: break-word;
}
.cl-auth-modal-actions { display: flex; flex-direction: column; gap: 10px; }
.cl-auth-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 14px 22px;
    font-size: 14.5px;
    font-weight: 600;
    border-radius: 10px;
    cursor: pointer;
    border: none;
    transition: all 0.2s ease;
    font-family: 'Poppins', sans-serif;
}
.cl-auth-btn-danger {
    background: #ef4444;
    color: #ffffff !important;
    box-shadow: 0 4px 14px rgba(239, 68, 68, 0.3);
}
.cl-auth-btn-danger:hover {
    background: #dc2626;
    transform: translateY(-1px);
}
html[data-theme="dark"] .cl-auth-modal {
    background: #1f1610 !important;
    border: 1px solid rgba(217, 147, 43, 0.25);
}
html[data-theme="dark"] .cl-auth-modal-title { color: #f8efe2 !important; }
html[data-theme="dark"] .cl-auth-modal-desc { color: #cbb8a2 !important; }
html[data-theme="dark"] .cl-auth-icon-wrap.error {
    background: #3a1717 !important;
    border-color: #ef4444 !important;
}
</style>

<script>
function closeLoginErrorModal() {
    var overlay = document.getElementById('loginErrorModal');
    if (!overlay) return;
    overlay.classList.remove('show');
    overlay.style.display = 'none';
    var emailInput = document.getElementById('email');
    if (emailInput) emailInput.focus();
}

(function initLoginErrorPopup() {
    var overlay = document.getElementById('loginErrorModal');
    if (!overlay) return;
    var btn = document.getElementById('loginErrorDismissBtn');
    if (btn) btn.addEventListener('click', closeLoginErrorModal);
    overlay.addEventListener('click', function(e) {
        if (e.target === overlay) closeLoginErrorModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLoginErrorModal();
    });
})();

function togglePassword() {
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
    }
}

(function initLoginMethods() {
    var tabs = document.querySelectorAll('[data-login-tab]');
    var panels = document.querySelectorAll('[data-login-panel]');
    var panelsStage = document.querySelector('.login-panels-stage');

    tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            var target = tab.getAttribute('data-login-tab');
            tabs.forEach(function(t) {
                var active = t === tab;
                t.classList.toggle('is-active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            panels.forEach(function(panel) {
                var show = panel.getAttribute('data-login-panel') === target;
                panel.classList.toggle('is-active', show);
                panel.setAttribute('aria-hidden', show ? 'false' : 'true');
            });
            if (panelsStage) {
                panelsStage.classList.toggle('is-phone-active', target === 'phone');
            }
        });
    });
})();

(function initOtpLogin() {
    var sendBtn = document.getElementById('otpSendBtn');
    var verifyBtn = document.getElementById('otpVerifyBtn');
    var changeBtn = document.getElementById('otpChangePhoneBtn');
    var phoneInput = document.getElementById('otpPhone');
    var codeGroup = document.getElementById('otpCodeGroup');
    var profileGroup = document.getElementById('otpProfileGroup');
    var nameInput = document.getElementById('otpName');
    var emailInput = document.getElementById('otpEmail');
    var panelsStage = document.querySelector('.login-panels-stage');
    var otpBoxes = document.querySelectorAll('.login-otp-box');
    var messageEl = document.getElementById('otpLoginMessage');
    var resendTimer = null;
    var messageHideTimer = null;
    var isNewOtpUser = false;
    var otpNormalizedPhone = '';
    var isVerifyingOtp = false;
    var RESEND_SECONDS = 60;
    var SUCCESS_MSG_HIDE_MS = 4000;

    if (!sendBtn || !phoneInput) return;

    function clearResendTimer() {
        if (resendTimer) {
            clearInterval(resendTimer);
            resendTimer = null;
        }
    }

    function clearMessageHideTimer() {
        if (messageHideTimer) {
            clearTimeout(messageHideTimer);
            messageHideTimer = null;
        }
    }

    function updateSendBtnLabel(text) {
        var span = sendBtn.querySelector('span');
        if (span) span.textContent = text;
    }

    function isVerifyStep() {
        return codeGroup && codeGroup.classList.contains('is-visible');
    }

    function getOtpCode() {
        var code = '';
        otpBoxes.forEach(function(box) {
            code += (box.value || '').replace(/\D/g, '');
        });
        return code;
    }

    function clearOtpBoxes() {
        otpBoxes.forEach(function(box) {
            box.value = '';
            box.classList.remove('is-filled');
        });
    }

    function setOtpBoxesEnabled(enabled) {
        otpBoxes.forEach(function(box) {
            box.disabled = !enabled;
        });
    }

    function focusOtpBox(index) {
        if (otpBoxes[index]) otpBoxes[index].focus();
    }

    function updateVerifyButtonVisibility() {
        if (!verifyBtn) return;
        verifyBtn.hidden = !isVerifyStep() || !isNewOtpUser;
    }

    function maybeAutoVerifyOtp() {
        if (!isVerifyStep() || isNewOtpUser || isVerifyingOtp) return;
        if (getOtpCode().length === 6) {
            submitOtpVerification();
        }
    }

    function initOtpBoxes() {
        otpBoxes.forEach(function(box, index) {
            box.addEventListener('input', function() {
                var digit = box.value.replace(/\D/g, '');
                box.value = digit ? digit.charAt(0) : '';
                box.classList.toggle('is-filled', box.value !== '');

                if (digit && index < otpBoxes.length - 1) {
                    focusOtpBox(index + 1);
                } else if (digit && index === otpBoxes.length - 1) {
                    maybeAutoVerifyOtp();
                }
            });

            box.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !box.value && index > 0) {
                    focusOtpBox(index - 1);
                    otpBoxes[index - 1].value = '';
                    otpBoxes[index - 1].classList.remove('is-filled');
                }
                if (e.key === 'ArrowLeft' && index > 0) {
                    e.preventDefault();
                    focusOtpBox(index - 1);
                }
                if (e.key === 'ArrowRight' && index < otpBoxes.length - 1) {
                    e.preventDefault();
                    focusOtpBox(index + 1);
                }
            });

            box.addEventListener('paste', function(e) {
                e.preventDefault();
                var pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                if (!pasted) return;

                pasted.split('').forEach(function(ch, i) {
                    if (otpBoxes[i]) {
                        otpBoxes[i].value = ch;
                        otpBoxes[i].classList.add('is-filled');
                    }
                });

                focusOtpBox(Math.min(pasted.length, otpBoxes.length - 1));
                if (pasted.length === 6) {
                    maybeAutoVerifyOtp();
                }
            });

            box.addEventListener('focus', function() {
                box.select();
            });
        });
    }

    initOtpBoxes();

    function showOtpMessage(text, isError, autoHide) {
        clearMessageHideTimer();
        if (!messageEl) return;
        if (autoHide === undefined) autoHide = true;

        messageEl.classList.remove('is-collapsed', 'is-fading');
        messageEl.textContent = text;
        messageEl.className = 'login-otp-message ' + (isError ? 'is-error' : 'is-success');

        if (autoHide) {
            messageHideTimer = setTimeout(function() {
                messageEl.classList.add('is-fading');
                setTimeout(function() {
                    messageEl.classList.add('is-collapsed');
                    messageEl.classList.remove('is-fading');
                }, 300);
            }, SUCCESS_MSG_HIDE_MS);
        }
    }

    function startResendCountdown() {
        clearResendTimer();
        var remaining = RESEND_SECONDS;
        sendBtn.disabled = true;
        sendBtn.classList.add('is-countdown');
        updateSendBtnLabel('Resend OTP in ' + remaining + 's');

        resendTimer = setInterval(function() {
            remaining -= 1;
            if (remaining <= 0) {
                clearResendTimer();
                sendBtn.disabled = false;
                sendBtn.classList.remove('is-countdown');
                updateSendBtnLabel('Resend OTP');
                return;
            }
            updateSendBtnLabel('Resend OTP in ' + remaining + 's');
        }, 1000);
    }

    function setOtpProfileVisible(show) {
        if (!profileGroup) return;
        profileGroup.hidden = !show;
        if (panelsStage) {
            panelsStage.classList.toggle('is-otp-new-user', show);
        }
        if (!show) {
            if (nameInput) nameInput.value = '';
            if (emailInput) emailInput.value = '';
        }
    }

    function setOtpStep(step) {
        var sent = step === 'verify';
        if (panelsStage) {
            panelsStage.classList.toggle('is-otp-verify', sent);
        }
        if (codeGroup) {
            codeGroup.classList.toggle('is-visible', sent);
            codeGroup.setAttribute('aria-hidden', sent ? 'false' : 'true');
        }
        if (verifyBtn) updateVerifyButtonVisibility();
        if (changeBtn) changeBtn.hidden = !sent;
        if (phoneInput) phoneInput.readOnly = sent;
        setOtpBoxesEnabled(sent);

        if (!sent) {
            isVerifyingOtp = false;
            isNewOtpUser = false;
            otpNormalizedPhone = '';
            setOtpProfileVisible(false);
            clearResendTimer();
            if (sendBtn) {
                sendBtn.disabled = false;
                sendBtn.classList.remove('is-countdown');
                updateSendBtnLabel('Send OTP');
            }
            clearOtpBoxes();
        } else {
            setOtpProfileVisible(isNewOtpUser);
            updateVerifyButtonVisibility();
            focusOtpBox(0);
        }
    }

    function submitOtpVerification() {
        if (!verifyBtn || isVerifyingOtp) return;

        var phone = otpNormalizedPhone || phoneInput.value.trim();
        var code = getOtpCode();
        if (code.length !== 6) {
            showOtpMessage('Please enter the 6-digit verification code.', true);
            focusOtpBox(Math.min(code.length, 5));
            return;
        }

        if (isNewOtpUser) {
            var name = nameInput ? nameInput.value.trim() : '';
            var email = emailInput ? emailInput.value.trim() : '';
            if (!name) {
                showOtpMessage('Please enter your full name.', true);
                if (nameInput) nameInput.focus();
                return;
            }
            if (!email) {
                showOtpMessage('Please enter your email address.', true);
                if (emailInput) emailInput.focus();
                return;
            }
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                showOtpMessage('Please enter a valid email address.', true);
                if (emailInput) emailInput.focus();
                return;
            }
        }

        isVerifyingOtp = true;
        if (!verifyBtn.hidden) {
            verifyBtn.disabled = true;
            verifyBtn.querySelector('span').textContent = 'Verifying...';
        }

        var body = new URLSearchParams();
        body.append('action', 'verify_otp');
        body.append('phone', phone);
        body.append('code', code);
        if (isNewOtpUser && nameInput && emailInput) {
            body.append('name', nameInput.value.trim());
            body.append('email', emailInput.value.trim());
        }

        fetch('<?php echo BASE_URL; ?>login-otp-api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: body.toString()
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success && data.redirect) {
                window.location.href = data.redirect;
                return;
            }
            if (data.needs_profile) {
                isNewOtpUser = true;
                setOtpProfileVisible(true);
                updateVerifyButtonVisibility();
            }
            showOtpMessage(data.message || 'Verification failed.', true);
            isVerifyingOtp = false;
            if (!verifyBtn.hidden) {
                verifyBtn.disabled = false;
                verifyBtn.querySelector('span').textContent = 'Verify & Login';
            }
        })
        .catch(function() {
            showOtpMessage('Verification failed. Please try again.', true);
            isVerifyingOtp = false;
            if (!verifyBtn.hidden) {
                verifyBtn.disabled = false;
                verifyBtn.querySelector('span').textContent = 'Verify & Login';
            }
        });
    }

    function requestOtp() {
        var phone = phoneInput.value.trim();
        if (!phone) {
            showOtpMessage('Please enter your phone number.', true);
            return;
        }

        var resending = isVerifyStep();
        sendBtn.disabled = true;
        sendBtn.classList.remove('is-countdown');
        updateSendBtnLabel(resending ? 'Resending...' : 'Sending...');
        if (messageEl && !resending) {
            messageEl.classList.add('is-collapsed');
            messageEl.classList.remove('is-fading');
            messageEl.textContent = '';
        }

        var body = new URLSearchParams();
        body.append('action', 'send_otp');
        body.append('phone', phone);

        fetch('<?php echo BASE_URL; ?>login-otp-api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: body.toString()
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                isNewOtpUser = !!data.is_new_user;
                otpNormalizedPhone = data.normalized_phone || '';
                showOtpMessage('A 6-digit code has been sent to your phone.', false, true);
                clearOtpBoxes();
                setOtpStep('verify');
                startResendCountdown();
            } else {
                showOtpMessage(data.message || 'Could not send OTP.', true);
                if (!isVerifyStep()) {
                    sendBtn.disabled = false;
                    updateSendBtnLabel('Send OTP');
                } else {
                    clearResendTimer();
                    sendBtn.disabled = false;
                    sendBtn.classList.remove('is-countdown');
                    updateSendBtnLabel('Resend OTP');
                }
            }
        })
        .catch(function() {
            showOtpMessage('Could not send OTP. Please try again.', true);
            if (!isVerifyStep()) {
                sendBtn.disabled = false;
                updateSendBtnLabel('Send OTP');
            } else {
                clearResendTimer();
                sendBtn.disabled = false;
                sendBtn.classList.remove('is-countdown');
                updateSendBtnLabel('Resend OTP');
            }
        });
    }

    sendBtn.addEventListener('click', requestOtp);

    if (verifyBtn) {
        verifyBtn.addEventListener('click', submitOtpVerification);
    }

    if (changeBtn) {
        changeBtn.addEventListener('click', function() {
            clearResendTimer();
            clearMessageHideTimer();
            setOtpStep('phone');
            if (messageEl) {
                messageEl.classList.add('is-collapsed');
                messageEl.classList.remove('is-fading');
                messageEl.textContent = '';
            }
            phoneInput.focus();
        });
    }
})();
</script>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
