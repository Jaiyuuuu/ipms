<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IPMS – Create Account</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{ font-family:'Segoe UI',sans-serif; min-height:100vh; display:flex; justify-content:center; align-items:center; padding:30px 20px; background:linear-gradient(135deg,#8B2E2E 0%,#4A1414 50%,#7A2E2E 100%); }
.container{ width:100%;max-width:520px; background:rgba(255,255,255,0.97); border-radius:24px;padding:40px; box-shadow:0 24px 64px rgba(0,0,0,0.25); color:#3d1a1a; }
.logo{display:flex;justify-content:center;margin-bottom:20px;}
.logo img{width:72px;height:72px;border-radius:50%;object-fit:cover;border:3px solid rgba(122,56,56,0.3);}
h2{text-align:center;font-size:24px;font-weight:700;margin-bottom:8px;}
.subtitle{text-align:center;color:#666;font-size:14px;margin-bottom:30px;}
.input-row{display:flex;gap:15px;margin-bottom:20px;}
.input-group{flex:1;display:flex;flex-direction:column;gap:8px;}
.input-group.full{margin-bottom:20px;}
label{font-size:13px;font-weight:600;color:#555;}
input,select{padding:14px;border:2px solid #e1e1e1;border-radius:12px;font-size:15px;transition:all 0.3s;background:#fafafa;}
input:focus,select:focus{border-color:#8B2E2E;background:#fff;outline:none;}
.role-hint{font-size:12px;color:#888;margin-top:4px;}
.btn-submit{width:100%;padding:16px;background:#8B2E2E;color:white;border:none;border-radius:12px;font-size:16px;font-weight:600;cursor:pointer;transition:background 0.3s;margin-top:10px;box-shadow:0 8px 20px rgba(139,46,46,0.3);}
.btn-submit:hover{background:#6B1E1E;}
.login-link{text-align:center;margin-top:24px;font-size:14px;color:#666;}
.login-link a{color:#8B2E2E;font-weight:600;text-decoration:none;}
.error-message{background:#ffebee;color:#c62828;padding:12px;border-radius:8px;font-size:13px;margin-bottom:20px;border-left:4px solid #c62828;}
@media (max-width:480px){ .input-row{flex-direction:column;gap:20px;} .container{padding:30px 20px;} }
</style>
</head>
<body>

<div class="container">
    <h2>Create Your Account</h2>
    <p class="subtitle">Join the Integrated Performance Management System</p>

    <?php if($errors->any()): ?>
        <div class="error-message">
            <ul style="list-style:none; padding:0;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>• <?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="/register">
        <?php echo csrf_field(); ?>
        <div class="input-row">
            <div class="input-group">
                <label>First Name</label>
                <input type="text" name="firstName" placeholder="e.g. Juan" value="<?php echo e(old('firstName')); ?>" required>
            </div>
            <div class="input-group">
                <label>Last Name</label>
                <input type="text" name="lastName" placeholder="e.g. Dela Cruz" value="<?php echo e(old('lastName')); ?>" required>
            </div>
        </div>

        <div class="input-group full">
            <label>University Email</label>
            <input type="email" name="email" placeholder="name@ua.edu.ph" value="<?php echo e(old('email')); ?>" required>
        </div>

        <div class="input-group full">
            <label>Password</label>
            <input type="password" name="password" placeholder="Minimum 6 characters" required>
        </div>

        <div class="input-group full">
            <label>Position / Role</label>
            <select name="role" required>
                <option value="" disabled <?php echo e(old('role') ? '' : 'selected'); ?>>Select your role...</option>
                <option value="hr"         <?php echo e(old('role')=='hr'         ? 'selected' : ''); ?>>HR Personnel</option>
                <option value="director"   <?php echo e(old('role')=='director'   ? 'selected' : ''); ?>>Director</option>
                <option value="faculty"    <?php echo e(old('role')=='faculty'    ? 'selected' : ''); ?>>Faculty</option>
                <option value="staff"      <?php echo e(old('role')=='staff'      ? 'selected' : ''); ?>>Staff / Employee</option>
                <option value="evaluator"  <?php echo e(old('role')=='evaluator'  ? 'selected' : ''); ?>>Supervisor</option>
                <option value="head"       <?php echo e(old('role')=='head'       ? 'selected' : ''); ?>>Program Head</option>
                <option value="dean"       <?php echo e(old('role')=='dean'       ? 'selected' : ''); ?>>Dean</option>
                <option value="it"         <?php echo e(old('role')=='it'         ? 'selected' : ''); ?>>IT Personnel</option>
            </select>
            <span class="role-hint">Select the role that matches your position.</span>
        </div>

        <button type="submit" class="btn-submit">Create Account</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="<?php echo e(route('login')); ?>">Sign In</a>
    </div>
</div>

</body>
</html><?php /**PATH C:\Users\User\3D\3B\ipms-fixed\ipms-main\resources\views/register.blade.php ENDPATH**/ ?>