<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>IPMS Login</title>

<style>

/* =========================
   RESET
========================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI','Trebuchet MS', sans-serif;
    min-height:100vh;
    overflow:hidden;
    background:#f5f5f5;
}

/* =========================
   MAIN CONTAINER
========================= */
.main-container{
    display:flex;
    width:100%;
    height:100vh;
}

/* =========================
   LEFT PANEL - BRANDING (REDESIGNED)
========================= */
.left-panel{
    width:50%;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:60px 40px;
    background:linear-gradient(
        135deg,
        #8B2E2E 0%,
        #6B1E1E 25%,
        #4A1414 50%,
        #5C2323 75%,
        #7A2E2E 100%
    );
    position:relative;
    overflow:hidden;
    gap:40px;
}

/* Premium gradient overlay */
.left-panel::before{
    content:'';
    position:absolute;
    top:0;
    left:0;
    right:0;
    bottom:0;
    background:
        radial-gradient(
            circle at 20% 30%,
            rgba(255,107,107,0.15) 0%,
            transparent 50%
        ),
        radial-gradient(
            circle at 80% 70%,
            rgba(179,65,65,0.12) 0%,
            transparent 50%
        );
    pointer-events:none;
    z-index:1;
}

/* Animated floating shapes */
.left-panel::after{
    content:'';
    position:absolute;
    top:-50%;
    right:-30%;
    width:400px;
    height:400px;
    background:radial-gradient(
        circle,
        rgba(255,255,255,0.08) 0%,
        transparent 70%
    );
    border-radius:50%;
    animation:float 25s ease-in-out infinite;
    z-index:0;
}

/* Decorative geometric elements */
.geometric-shapes{
    position:absolute;
    width:100%;
    height:100%;
    top:0;
    left:0;
    overflow:hidden;
    z-index:0;
    pointer-events:none;
}

.shape{
    position:absolute;
    border-radius:50%;
    opacity:0.06;
    animation:pulse 6s ease-in-out infinite;
}

.shape-1{
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.3);
    top:10%;
    left:10%;
    animation-delay:0s;
}

.shape-2{
    width:200px;
    height:200px;
    background:rgba(255,200,200,0.2);
    bottom:20%;
    right:15%;
    animation-delay:1s;
    border-radius:30%;
}

.shape-3{
    width:150px;
    height:150px;
    background:rgba(255,255,255,0.2);
    top:50%;
    right:10%;
    animation-delay:2s;
}

/* Wave effect background */
.wave-container{
    position:absolute;
    bottom:0;
    left:0;
    right:0;
    height:150px;
    z-index:0;
    opacity:0.1;
}

.wave{
    position:absolute;
    bottom:0;
    left:0;
    width:200%;
    height:100px;
    background:url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 60"><path d="M0,30 Q300,0 600,30 T1200,30 L1200,60 L0,60 Z" fill="rgba(255,255,255,0.3)"/></svg>');
    background-size:600px 100%;
    animation:wave 15s linear infinite;
}

.wave:nth-child(2){
    bottom:10px;
    opacity:0.5;
    animation:wave 10s linear infinite reverse;
}

/* Animation keyframes */
@keyframes float{
    0%, 100%{
        transform:translate(0, 0) rotate(0deg);
    }
    33%{
        transform:translate(-40px, -40px) rotate(120deg);
    }
    66%{
        transform:translate(40px, -20px) rotate(240deg);
    }
}

@keyframes pulse{
    0%, 100%{
        transform:scale(1);
        opacity:0.06;
    }
    50%{
        transform:scale(1.1);
        opacity:0.12;
    }
}

@keyframes wave{
    0%{
        transform:translateX(0);
    }
    100%{
        transform:translateX(600px);
    }
}

/* Branding content - now properly positioned */
.branding-content{
    position:relative;
    z-index:2;
    text-align:center;
    color:white;
    max-width:100%;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:25px;
}

/* =========================
   RIGHT PANEL - LOGIN
========================= */
.right-panel{
    width:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 30px;
    background-image:
    linear-gradient(
        rgba(255, 252, 252, 0.55),
        rgba(245, 245, 245, 0.55)
    ),
    url('<?php echo e(asset("bg.jpg")); ?>');
    background-size:cover;
    background-position:center;
    background-repeat:no-repeat;
    background-attachment:fixed;
}

@keyframes float{
    0%, 100%{
        transform:translate(0, 0) rotate(0deg);
    }
    50%{
        transform:translate(-30px, -30px) rotate(180deg);
    }
}

.branding-content{
    position:relative;
    z-index:2;
    text-align:center;
    color:white;
    max-width:100%;
}

.branding-icon{
    width:140px;
    height:140px;
    margin:0 auto;
    background:rgba(255,255,255,0.95);
    border-radius:30px;
    display:flex;
    justify-content:center;
    align-items:center;
    backdrop-filter:blur(10px);
    border:2px solid rgba(255,255,255,0.3);
    box-shadow:
        0 8px 32px rgba(0,0,0,0.3),
        0 0 60px rgba(255,255,255,0.1),
        inset 0 1px 0 rgba(255,255,255,0.6);
    position:relative;
    overflow:hidden;
    transition:all 0.4s ease;
}

.branding-icon:hover{
    transform:translateY(-5px);
    box-shadow:
        0 12px 40px rgba(0,0,0,0.4),
        0 0 80px rgba(255,255,255,0.15),
        inset 0 1px 0 rgba(255,255,255,0.6);
}

.branding-icon::before{
    content:'';
    position:absolute;
    top:0;
    left:0;
    right:0;
    bottom:0;
    background:linear-gradient(
        135deg,
        rgba(255,255,255,0.5) 0%,
        transparent 50%
    );
    pointer-events:none;
}

.branding-icon img{
    width:90px;
    height:90px;
    object-fit:contain;
    position:relative;
    z-index:2;
}

/* Main title - enhanced typography */
.branding-title{
    font-size:48px;
    font-weight:800;
    line-height:1.2;
    margin:0;
    color:white;
    text-shadow:
        0 2px 8px rgba(0,0,0,0.4),
        0 8px 24px rgba(0,0,0,0.2);
    letter-spacing:-0.5px;
    font-family:'Segoe UI',Arial,sans-serif;
}

/* Highlight word in title */
.branding-title-highlight{
    color:#FFD700;
    font-weight:900;
    text-shadow:
        0 2px 8px rgba(255,215,0,0.4),
        0 0 20px rgba(255,215,0,0.2);
    display:inline;
}

.branding-subtitle{
    font-size:15px;
    font-weight:300;
    color:rgba(255,255,255,0.85);
    line-height:1.7;
    max-width:380px;
    margin:0 auto;
    letter-spacing:0.3px;
}

/* Feature cards section */
.features-section{
    position:relative;
    z-index:2;
    width:100%;
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:18px;
    margin-top:30px;
    padding-top:30px;
    border-top:1px solid rgba(255,255,255,0.15);
}

.feature-card{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.15);
    border-radius:16px;
    padding:20px;
    text-align:center;
    transition:all 0.3s ease;
    cursor:default;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:12px;
}

.feature-card:hover{
    background:rgba(255,255,255,0.12);
    border-color:rgba(255,255,255,0.25);
    transform:translateY(-4px);
    box-shadow:0 8px 24px rgba(0,0,0,0.2);
}

.feature-icon{
    width:48px;
    height:48px;
    background:linear-gradient(135deg, #FFD700, #FFA500);
    border-radius:12px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:24px;
    box-shadow:0 4px 12px rgba(255,215,0,0.3);
}

.feature-title{
    font-size:13px;
    font-weight:700;
    color:white;
    margin:0;
}

.feature-description{
    font-size:11px;
    font-weight:400;
    color:rgba(255,255,255,0.75);
    line-height:1.4;
    margin:0;
}

/* =========================
   LOGIN CARD
========================= */
.login-container{
    width:100%;
    max-width:400px;
    padding:40px 32px;
    border-radius:20px;
    background:rgba(255, 255, 255, 0.95);
    backdrop-filter:blur(25px);
    border:1px solid rgba(122, 56, 56, 0.15);
    box-shadow:
    0 20px 60px rgba(122, 56, 56, 0.12);
}

/* =========================
   LOGO
========================= */
.logo{
    display:flex;
    justify-content:center;
    margin-bottom:20px;
}

.logo img{
    width:90px;
    height:90px;
    border-radius:50%;
    object-fit:cover;

    border:3px solid rgba(122, 56, 56, 0.3);
}

/* =========================
   TITLES
========================= */
h2{
    color:#3d1a1a;
    text-align:center;
    font-size:28px;
    margin-bottom:8px;
    font-weight:700;
}

.subtitle{
    color:#7a7a7a;
    text-align:center;
    font-size:14px;
    margin-bottom:30px;
    font-weight:400;
}

/* =========================
   FORM
========================= */
form{
    display:flex;
    flex-direction:column;
    gap:16px;
}

.input-group{
    display:flex;
    flex-direction:column;
}

label{
    color:#3d1a1a;
    font-size:13px;
    margin-bottom:7px;
    font-weight:600;
}

input{
    width:100%;
    height:48px;
    border:1.5px solid #e0e0e0;
    outline:none;
    border-radius:10px;
    padding:0 15px;
    background:#fafafa;
    font-size:14px;
    transition:all 0.3s ease;
}

input:focus{
    border-color:#7a3838;
    background:white;
    box-shadow:0 0 0 3px rgba(122, 56, 56, 0.1);
}

/* =========================
   FORGOT PASSWORD
========================= */
.forgot{
    text-align:right;
    margin-top:-5px;
}

.forgot a{
    color:#7a3838;
    text-decoration:none;
    font-size:12px;
    font-weight:600;
    transition:0.3s;
}

.forgot a:hover{
    color:#5c2a2a;
}

/* =========================
   LOGIN BUTTON
========================= */
.login-btn{
    width:100%;
    height:50px;
    border:none;
    border-radius:10px;
    background:linear-gradient(
        135deg,
        #7a3838,
        #5c2a2a
    );
    color:white;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    transition:all 0.3s ease;
}

.login-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(122, 56, 56, 0.3);
}

.login-btn:active{
    transform:translateY(0);
}

/* =========================
   DIVIDER
========================= */
.divider{
    display:flex;
    align-items:center;
    gap:12px;
    margin:20px 0;
    color:#999;
    font-size:12px;
    font-weight:500;
}

.divider::before,
.divider::after{
    content:'';
    flex:1;
    height:1px;
    background:#e0e0e0;
}

/* =========================
   GOOGLE BUTTON
========================= */
.google-btn{
    width:100%;
    height:48px;
    border:1.5px solid #e0e0e0;
    border-radius:10px;
    background:white;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    font-size:14px;
    font-weight:600;
    color:#333;
    cursor:pointer;
    transition:all 0.3s ease;
}

.google-btn img{
    width:18px;
}

.google-btn:hover{
    border-color:#7a3838;
    background:#fafafa;
    transform:translateY(-1px);
}

/* =========================
   REGISTER LINK
========================= */
.register-link{
    margin-top:24px;
    text-align:center;
    color:#666;
    font-size:13px;
    font-weight:400;
}

.register-link a{
    color:#7a3838;
    font-weight:700;
    text-decoration:none;
    transition:0.3s;
}

.register-link a:hover{
    color:#5c2a2a;
    text-decoration:underline;
}

/* =========================
   ERROR MESSAGE
========================= */
.error-message{
    background:#fee;
    color:#a10000;
    padding:12px;
    border-radius:10px;
    font-size:13px;
    text-align:center;
    border:1px solid #fcc;
}

/* =========================
   RESPONSIVE
========================= */
@media(max-width:1024px){
    .left-panel,
    .right-panel{
        width:100%;
        height:auto;
        min-height:50vh;
    }
    
    .main-container{
        flex-direction:column;
    }
    
    .branding-title{
        font-size:36px;
    }

    .features-section{
        grid-template-columns:repeat(3, 1fr);
        gap:12px;
    }

    .branding-content{
        gap:25px;
    }
}

@media(max-width:768px){
    .left-panel{
        padding:40px 30px;
        gap:30px;
    }

    .branding-title{
        font-size:32px;
    }

    .branding-icon{
        width:120px;
        height:120px;
    }

    .branding-icon img{
        width:80px;
        height:80px;
    }

    .features-section{
        grid-template-columns:repeat(3, 1fr);
        gap:12px;
        padding-top:20px;
        margin-top:20px;
    }

    .feature-title{
        font-size:12px;
    }

    .feature-description{
        font-size:10px;
    }

    .feature-icon{
        width:40px;
        height:40px;
        font-size:20px;
    }
}

@media(max-width:600px){
    .left-panel{
        padding:30px 20px;
        gap:20px;
    }

    .login-container{
        max-width:95%;
        padding:28px 22px;
    }

    h2{
        font-size:24px;
    }
    
    .branding-title{
        font-size:24px;
    }
    
    .branding-subtitle{
        font-size:13px;
    }

    .branding-icon{
        width:100px;
        height:100px;
    }
    
    .branding-icon img{
        width:70px;
        height:70px;
    }

    .features-section{
        grid-template-columns:1fr;
        gap:10px;
        padding-top:15px;
        margin-top:15px;
    }

    .feature-card{
        padding:15px;
    }

    .feature-title{
        font-size:11px;
    }

    .feature-description{
        font-size:9px;
    }
}</style>
</head>

<body>

<div class="main-container">

    <!-- LEFT PANEL - BRANDING (REDESIGNED) -->
    <div class="left-panel">

        <!-- Geometric shapes decoration -->
        <div class="geometric-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>

        <!-- Wave effect -->
        <div class="wave-container">
            <div class="wave"></div>
            <div class="wave"></div>
        </div>

        <div class="branding-content">

            <!-- BRANDING ICON -->
            <div class="branding-icon">
                <img src="<?php echo e(asset('logo.png')); ?>" alt="University of Antique Logo">
            </div>

            <!-- SYSTEM TITLE with highlight -->
            <h1 class="branding-title">
                Integrated<br><span class="branding-title-highlight">Performance</span><br>Management<br>System
            </h1>

            <!-- SUBTITLE -->
            <p class="branding-subtitle">
                A unified platform for evaluation, monitoring, and performance management
            </p>

            <!-- FEATURE CARDS -->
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

    <!-- RIGHT PANEL - LOGIN FORM -->
    <div class="right-panel">

        <div class="login-container">

            <!-- LOGO -->
            <div class="logo">
                <img src="<?php echo e(asset('logo.png')); ?>" alt="Logo">
            </div>

            <!-- TITLE -->
            <h2>Welcome Back</h2>

            <p class="subtitle">
                Sign in to your account
            </p>

            <!-- ERROR -->
            <?php if($errors->any()): ?>
                <div class="error-message">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <!-- FORM -->
            <form method="POST" action="/login">
                <?php echo csrf_field(); ?>

                <!-- EMAIL -->
                <div class="input-group">
                    <label>Email Address</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <!-- PASSWORD -->
                <div class="input-group">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                </div>

                <!-- FORGOT -->
                <div class="forgot">
                    <a href="#">Forgot password?</a>
                </div>

                <!-- LOGIN BUTTON -->
                <button type="submit" class="login-btn">
                    SIGN IN
                </button>

                <!-- DIVIDER -->
                <div class="divider">OR</div>

                <!-- GOOGLE BUTTON -->
                <button type="button" class="google-btn">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                    Sign in with Google
                </button>

            </form>

            <!-- REGISTER LINK -->
            <div class="register-link">
                New user? <a href="<?php echo e(route('register')); ?>">Create an Account</a>
            </div>

        </div>

    </div>

</div>

</body>
</html><?php /**PATH C:\Users\User\Downloads\ipms-fixed\ipms-main\resources\views/index.blade.php ENDPATH**/ ?>