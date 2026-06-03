<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IPMS Login</title>
<style>

*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI','Trebuchet MS',sans-serif;
    min-height:100vh;
    background:#f5f5f5;
    overflow-y:auto; /* FIXED: was overflow:hidden which broke mobile scrolling */
}

/* ===================== LAYOUT ===================== */
.main-container{
    display:flex;
    width:100%;
    min-height:100vh;
}

/* ===================== LEFT PANEL ===================== */
.left-panel{
    width:50%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:60px 40px;
    background:linear-gradient(135deg,#8B2E2E 0%,#6B1E1E 25%,#4A1414 50%,#5C2323 75%,#7A2E2E 100%);
    position:relative;
    overflow:hidden;
    gap:40px;
}

.left-panel::before{
    content:'';
    position:absolute;
    top:0;left:0;right:0;bottom:0;
    background:
        radial-gradient(circle at 20% 30%,rgba(255,107,107,0.15) 0%,transparent 50%),
        radial-gradient(circle at 80% 70%,rgba(179,65,65,0.12) 0%,transparent 50%);
    pointer-events:none;
    z-index:1;
}

.left-panel::after{
    content:'';
    position:absolute;
    top:-50%;right:-30%;
    width:400px;height:400px;
    background:radial-gradient(circle,rgba(255,255,255,0.08) 0%,transparent 70%);
    border-radius:50%;
    animation:float 25s ease-in-out infinite;
    z-index:0;
}

.geometric-shapes{position:absolute;width:100%;height:100%;top:0;left:0;overflow:hidden;z-index:0;pointer-events:none;}
.shape{position:absolute;border-radius:50%;opacity:0.06;animation:pulse 6s ease-in-out infinite;}
.shape-1{width:300px;height:300px;background:rgba(255,255,255,0.3);top:10%;left:10%;animation-delay:0s;}
.shape-2{width:200px;height:200px;background:rgba(255,200,200,0.2);bottom:20%;right:15%;animation-delay:1s;border-radius:30%;}
.shape-3{width:150px;height:150px;background:rgba(255,255,255,0.2);top:50%;right:10%;animation-delay:2s;}

.wave-container{position:absolute;bottom:0;left:0;right:0;height:150px;z-index:0;opacity:0.1;}
.wave{position:absolute;bottom:0;left:0;width:200%;height:100px;
    background:url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 60"><path d="M0,30 Q300,0 600,30 T1200,30 L1200,60 L0,60 Z" fill="rgba(255,255,255,0.3)"/></svg>');
    background-size:600px 100%;animation:wave 15s linear infinite;}
.wave:nth-child(2){bottom:10px;opacity:0.5;animation:wave 10s linear infinite reverse;}

@keyframes float{0%,100%{transform:translate(0,0) rotate(0deg);}33%{transform:translate(-40px,-40px) rotate(120deg);}66%{transform:translate(40px,-20px) rotate(240deg);}}
@keyframes pulse{0%,100%{transform:scale(1);opacity:0.06;}50%{transform:scale(1.1);opacity:0.12;}}
@keyframes wave{0%{transform:translateX(0);}100%{transform:translateX(600px);}}

.branding-content{
    position:relative;z-index:2;text-align:center;color:white;
    max-width:100%;display:flex;flex-direction:column;align-items:center;gap:25px;
}

/* ===================== BRANDING ===================== */
.branding-icon{
    width:140px;height:140px;margin:0 auto;
    background:rgba(255,255,255,0.95);border-radius:30px;
    display:flex;justify-content:center;align-items:center;
    backdrop-filter:blur(10px);border:2px solid rgba(255,255,255,0.3);
    box-shadow:0 8px 32px rgba(0,0,0,0.3),inset 0 1px 0 rgba(255,255,255,0.6);
    transition:all 0.4s ease;
}
.branding-icon:hover{transform:translateY(-5px);box-shadow:0 12px 40px rgba(0,0,0,0.4),inset 0 1px 0 rgba(255,255,255,0.6);}
.branding-icon img{width:90px;height:90px;object-fit:contain;}

.branding-title{
    font-size:48px;font-weight:800;line-height:1.2;margin:0;color:white;
    text-shadow:0 2px 8px rgba(0,0,0,0.4);letter-spacing:-0.5px;
}
.branding-title-highlight{color:#FFD700;font-weight:900;text-shadow:0 2px 8px rgba(255,215,0,0.4);display:inline;}
.branding-subtitle{font-size:15px;font-weight:300;color:rgba(255,255,255,0.85);line-height:1.7;max-width:380px;margin:0 auto;}

/* ===================== FEATURE CARDS ===================== */
.features-section{
    position:relative;z-index:2;width:100%;
    display:grid;grid-template-columns:repeat(3,1fr);gap:18px;
    margin-top:30px;padding-top:30px;border-top:1px solid rgba(255,255,255,0.15);
}

/* Feature cards — informational only, not interactive */
.feature-card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.15);
    border-radius:16px;padding:20px;text-align:center;
    display:flex;flex-direction:column;align-items:center;gap:12px;
    cursor:default;
}

.feature-icon{
    width:48px;height:48px;
    background:linear-gradient(135deg,#FFD700,#FFA500);
    border-radius:12px;display:flex;justify-content:center;align-items:center;
    font-size:24px;box-shadow:0 4px 12px rgba(255,215,0,0.3);
}
.feature-title{font-size:13px;font-weight:700;color:white;margin:0;}
.feature-description{font-size:11px;font-weight:400;color:rgba(255,255,255,0.75);line-height:1.4;margin:0;}

/* ===================== RIGHT PANEL ===================== */
.right-panel{
    width:50%;display:flex;justify-content:center;align-items:center;
    padding:40px 30px;
    background-image:linear-gradient(rgba(255,252,252,0.55),rgba(245,245,245,0.55));
    background-size:cover;background-position:center;background-repeat:no-repeat;
}

/* ===================== LOGIN CARD ===================== */
.login-container{
    width:100%;max-width:400px;padding:40px 32px;
    border-radius:20px;background:rgba(255,255,255,0.95);
    backdrop-filter:blur(25px);border:1px solid rgba(122,56,56,0.15);
    box-shadow:0 20px 60px rgba(122,56,56,0.12);
}

.logo{display:flex;justify-content:center;margin-bottom:20px;}
.logo img{width:90px;height:90px;border-radius:50%;object-fit:cover;border:3px solid rgba(122,56,56,0.3);}

h2{color:#3d1a1a;text-align:center;font-size:28px;margin-bottom:8px;font-weight:700;}
.subtitle{color:#7a7a7a;text-align:center;font-size:14px;margin-bottom:30px;font-weight:400;}

form{display:flex;flex-direction:column;gap:16px;}
.input-group{display:flex;flex-direction:column;}
label{color:#3d1a1a;font-size:13px;margin-bottom:7px;font-weight:600;}

input{
    width:100%;height:48px;border:1.5px solid #e0e0e0;
    outline:none;border-radius:10px;padding:0 15px;
    background:#fafafa;font-size:14px;transition:all 0.3s ease;
}
input:focus{border-color:#7a3838;background:white;box-shadow:0 0 0 3px rgba(122,56,56,0.1);}

/* ===================== FORGOT PASSWORD ===================== */
.forgot{text-align:right;margin-top:-5px;}
.forgot a{color:#7a3838;text-decoration:none;font-size:12px;font-weight:600;transition:0.3s;cursor:pointer;}
.forgot a:hover{color:#5c2a2a;}

/* FORGOT PASSWORD MODAL */
.modal-overlay{
    display:none;position:fixed;top:0;left:0;width:100%;height:100%;
    background:rgba(0,0,0,0.5);z-index:1000;
    justify-content:center;align-items:center;
}
.modal-overlay.active{display:flex;}
.modal-box{
    background:white;border-radius:16px;padding:32px;
    max-width:380px;width:90%;text-align:center;
    box-shadow:0 20px 60px rgba(0,0,0,0.2);
}
.modal-box h3{color:#3d1a1a;font-size:20px;margin-bottom:10px;}
.modal-box p{color:#666;font-size:14px;line-height:1.6;margin-bottom:20px;}
.modal-close{
    padding:10px 24px;background:#7a3838;color:white;
    border:none;border-radius:8px;font-size:14px;font-weight:600;
    cursor:pointer;transition:0.3s;
}
.modal-close:hover{background:#5c2a2a;}

/* ===================== BUTTONS ===================== */
.login-btn{
    width:100%;height:50px;border:none;border-radius:10px;
    background:linear-gradient(135deg,#7a3838,#5c2a2a);
    color:white;font-size:15px;font-weight:700;cursor:pointer;transition:all 0.3s ease;
}
.login-btn:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(122,56,56,0.3);}
.login-btn:active{transform:translateY(0);}

/* ===================== REGISTER LINK ===================== */
.register-link{
    margin-top:24px;text-align:center;color:#888;font-size:13px;
    padding:16px 0;border-top:1px solid #f0e8e8;
}
.register-btn{
    display:block;width:100%;height:46px;line-height:46px;
    border:2px solid #7a3838;border-radius:10px;
    color:#7a3838;font-size:14px;font-weight:700;
    text-decoration:none;text-align:center;
    transition:all 0.3s ease;
}
.register-btn:hover{background:#7a3838;color:white;}

/* ===================== ERROR/SUCCESS ===================== */
.error-message{background:#fee;color:#a10000;padding:12px;border-radius:10px;font-size:13px;text-align:center;border:1px solid #fcc;}

/* ===================== RESPONSIVE ===================== */
@media(max-width:1024px){
    .left-panel,.right-panel{width:100%;height:auto;min-height:auto;}
    .main-container{flex-direction:column;}
    .branding-title{font-size:36px;}
    .features-section{grid-template-columns:repeat(3,1fr);gap:12px;}
    .right-panel{padding:40px 30px 60px;}
}
@media(max-width:768px){
    .left-panel{padding:40px 30px;gap:30px;}
    .branding-title{font-size:32px;}
    .branding-icon{width:120px;height:120px;}
    .branding-icon img{width:80px;height:80px;}
    .features-section{grid-template-columns:repeat(3,1fr);gap:12px;padding-top:20px;margin-top:20px;}
    .feature-title{font-size:12px;}
    .feature-description{font-size:10px;}
    .feature-icon{width:40px;height:40px;font-size:20px;}
}
@media(max-width:600px){
    .left-panel{padding:30px 20px;gap:20px;}
    .login-container{max-width:95%;padding:28px 22px;}
    h2{font-size:24px;}
    .branding-title{font-size:24px;}
    .branding-subtitle{font-size:13px;}
    .branding-icon{width:100px;height:100px;}
    .branding-icon img{width:70px;height:70px;}
    .features-section{grid-template-columns:1fr;gap:10px;padding-top:15px;margin-top:15px;}
    .feature-card{padding:15px;flex-direction:row;text-align:left;gap:15px;}
    .feature-icon{flex-shrink:0;}
}

</style>
</head>
<body>

<!-- FORGOT PASSWORD MODAL -->
<div class="modal-overlay" id="forgotModal">
    <div class="modal-box">
        <h3>Forgot Password?</h3>
        <p>
            Password reset via email is not yet configured in this environment.<br><br>
            Please contact your <strong>System Administrator</strong> to reset your password.
        </p>
        <button class="modal-close" onclick="document.getElementById('forgotModal').classList.remove('active')">
            Got it
        </button>
    </div>
</div>

<div class="main-container">

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="geometric-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="wave-container">
            <div class="wave"></div>
            <div class="wave"></div>
        </div>

        <div class="branding-content">
            <div class="branding-icon">
                <img src="<?php echo e(asset('logo.png')); ?>" alt="University of Antique Logo">
            </div>
            <h1 class="branding-title">
                Integrated<br><span class="branding-title-highlight">Performance</span><br>Management<br>System
            </h1>
            <p class="branding-subtitle">
                A unified platform for evaluation, monitoring, and performance management
            </p>

            <!-- FEATURE CARDS — informational, hover shows detail -->
            <div class="features-section">

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3 class="feature-title">Evaluate</h3>
                    <p class="feature-description">Track and assess performance</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3 class="feature-title">Manage</h3>
                    <p class="feature-description">Monitor goals and accomplishments</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📈</div>
                    <h3 class="feature-title">Improve</h3>
                    <p class="feature-description">Support continuous growth</p>
                </div>

            </div>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <div class="login-container">

            <div class="logo">
                <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo">
            </div>

            <h2>Welcome Back</h2>
            <p class="subtitle">Sign in to your account</p>

            <?php if($errors->any()): ?>
                <div class="error-message"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <form method="POST" action="/login">
                <?php echo csrf_field(); ?>

                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email"
                           value="<?php echo e(old('email')); ?>" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>

                <!-- FIXED: Forgot password now shows modal instead of doing nothing -->
                <div class="forgot">
                    <a onclick="document.getElementById('forgotModal').classList.add('active')" href="#">
                        Forgot password?
                    </a>
                </div>

                <button type="submit" class="login-btn">SIGN IN</button>

            </form>

            <!-- REGISTER LINK — prominent button -->
            <div class="register-link">
                <p style="margin-bottom:10px;">New to IPMS?</p>
                <a href="<?php echo e(route('register')); ?>" class="register-btn">Create an Account</a>
            </div>

        </div>
    </div>

</div>

</body>
</html>
<?php /**PATH C:\Users\Acer\Downloads\ipms-fixed-v2\ipms-main\resources\views/index.blade.php ENDPATH**/ ?>