<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login — <?php echo e(config('app.name', 'Online Courses')); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset('css/all.min.css')); ?>">
  <style>
    :root {
      --navy: #0d1b2a;
      --navy-2: #1a2e42;
      --teal: #0e7c86;
      --teal-light: #1aa3b0;
      --gold: #e8a838;
      --red: #e74c3c;
      --white: #ffffff;
      --off-white: #f7f4ef;
      --text-dark: #1a1a2e;
      --text-mid: #4a5568;
      --text-light: #8a9bb0;
      --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--navy);
      min-height: 100vh;
      display: flex;
      overflow: hidden;
    }

    /* ---- LEFT PANEL ---- */
    .auth-left {
      flex: 1;
      position: relative;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 40px 48px;
      overflow: hidden;
      min-height: 100vh;
    }

    .auth-left-bg {
      position: absolute;
      inset: 0;
      background: linear-gradient(135deg, rgba(13, 27, 42, 0.94) 0%, rgba(13, 27, 42, 0.78) 60%, rgba(14, 124, 134, 0.45) 100%);
      z-index: 1;
    }

    .auth-left-video {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: 0;
    }

    .auth-left-shapes {
      position: absolute;
      inset: 0;
      z-index: 1;
      pointer-events: none;
    }

    .auth-shape {
      position: absolute;
      border-radius: 50%;
      filter: blur(70px);
      opacity: 0.2;
    }

    .as-1 {
      width: 400px;
      height: 400px;
      background: var(--teal);
      top: -80px;
      right: -80px;
      animation: floatShape 8s ease-in-out infinite;
    }

    .as-2 {
      width: 250px;
      height: 250px;
      background: var(--gold);
      bottom: 80px;
      left: -40px;
      animation: floatShape 6s ease-in-out infinite reverse;
    }

    @keyframes floatShape {

      0%,
      100% {
        transform: translateY(0) scale(1);
      }

      50% {
        transform: translateY(-20px) scale(1.04);
      }
    }

    .auth-left-top {
      position: relative;
      z-index: 2;
    }

    .auth-left-bottom {
      position: relative;
      z-index: 2;
    }

    .auth-brand {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
      color: var(--white);
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem;
      font-weight: 900;
      letter-spacing: -0.5px;
    }

    .auth-brand-icon {
      color: var(--gold);
    }

    .auth-left-headline {
      margin-top: 80px;
    }

    .auth-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: rgba(232, 168, 56, 0.15);
      border: 1px solid rgba(232, 168, 56, 0.4);
      color: var(--gold);
      font-size: 0.75rem;
      font-weight: 600;
      padding: 5px 14px;
      border-radius: 20px;
      margin-bottom: 22px;
      letter-spacing: 0.8px;
      text-transform: uppercase;
    }

    .auth-left-h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2.4rem, 3.5vw, 3.6rem);
      font-weight: 900;
      color: var(--white);
      line-height: 1.1;
      letter-spacing: -0.5px;
      margin-bottom: 20px;
    }

    .auth-left-h1 em {
      font-style: italic;
      color: var(--gold);
    }

    .auth-left-p {
      font-size: 0.95rem;
      color: rgba(255, 255, 255, 0.65);
      line-height: 1.7;
      max-width: 380px;
      font-weight: 300;
    }

    .auth-stats {
      display: flex;
      gap: 32px;
      margin-top: 48px;
    }

    .auth-stat strong {
      display: block;
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem;
      color: var(--white);
      font-weight: 700;
      line-height: 1;
    }

    .auth-stat span {
      font-size: 0.7rem;
      color: rgba(255, 255, 255, 0.5);
      text-transform: uppercase;
      letter-spacing: 0.8px;
    }

    .auth-left-footer {
      font-size: 0.75rem;
      color: rgba(255, 255, 255, 0.3);
    }

    /* ---- RIGHT PANEL ---- */
    .auth-right {
      width: 40%;
      flex-shrink: 0;
      background: var(--off-white);
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 56px 52px;
      position: relative;
      overflow-y: auto;
    }

    .auth-right::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      bottom: 0;
      width: 1px;
      background: linear-gradient(to bottom, transparent, rgba(14, 124, 134, 0.4), transparent);
    }

    .auth-form-header {
      margin-bottom: 36px;
    }

    .auth-form-tag {
      display: inline-block;
      background: rgba(14, 124, 134, 0.1);
      color: var(--teal);
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      padding: 5px 14px;
      border-radius: 20px;
      margin-bottom: 14px;
      border: 1px solid rgba(14, 124, 134, 0.2);
    }

    .auth-form-h2 {
      font-family: 'Playfair Display', serif;
      font-size: 2rem;
      font-weight: 900;
      color: var(--text-dark);
      line-height: 1.15;
      margin-bottom: 8px;
      letter-spacing: -0.3px;
    }

    .auth-form-sub {
      font-size: 0.88rem;
      color: var(--text-mid);
      line-height: 1.6;
    }

    .auth-form-sub a {
      color: var(--teal);
      font-weight: 600;
      text-decoration: none;
      transition: var(--transition);
    }

    .auth-form-sub a:hover {
      color: var(--teal-light);
    }

    /* ---- FORM FIELDS ---- */
    .auth-field {
      margin-bottom: 20px;
    }

    .auth-field label {
      display: block;
      font-size: 0.78rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--text-mid);
      margin-bottom: 8px;
    }

    .auth-input-wrap {
      position: relative;
    }

    .auth-input-wrap i {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-light);
      font-size: 0.88rem;
      pointer-events: none;
      transition: var(--transition);
    }

    .auth-field input {
      width: 100%;
      background: var(--white);
      border: 1.5px solid #e2e8f0;
      border-radius: 10px;
      padding: 13px 44px 13px 40px;
      color: var(--text-dark);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.92rem;
      outline: none;
      transition: var(--transition);
    }

    .auth-field input::placeholder {
      color: var(--text-light);
    }

    .auth-field input:focus {
      border-color: var(--teal);
      box-shadow: 0 0 0 3px rgba(14, 124, 134, 0.1);
    }

    .auth-field input:focus~i,
    .auth-input-wrap:focus-within i {
      color: var(--teal);
    }

    .auth-pw-toggle {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--text-light);
      font-size: 0.88rem;
      cursor: pointer;
      padding: 0;
      transition: var(--transition);
      pointer-events: all;
    }

    .auth-pw-toggle:hover {
      color: var(--teal);
    }

    .auth-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 28px;
      margin-top: -4px;
    }

    .auth-remember {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      font-size: 0.83rem;
      color: var(--text-mid);
    }

    .auth-remember input[type="checkbox"] {
      width: 16px;
      height: 16px;
      accent-color: var(--teal);
      cursor: pointer;
      border-radius: 4px;
      padding: 0;
      border: none;
      box-shadow: none;
    }

    .auth-forgot {
      font-size: 0.83rem;
      color: var(--teal);
      font-weight: 600;
      text-decoration: none;
      transition: var(--transition);
    }

    .auth-forgot:hover {
      color: var(--teal-light);
    }

    .btn-auth-submit {
      width: 100%;
      background: var(--navy);
      color: var(--white);
      border: none;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.95rem;
      font-weight: 700;
      padding: 14px;
      border-radius: 10px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      transition: var(--transition);
      letter-spacing: 0.2px;
      margin-bottom: 20px;
    }

    .btn-auth-submit:hover {
      background: var(--teal);
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(14, 124, 134, 0.35);
    }

    .auth-divider {
      display: flex;
      align-items: center;
      gap: 14px;
      margin-bottom: 20px;
      color: var(--text-light);
      font-size: 0.78rem;
    }

    .auth-divider::before,
    .auth-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #e2e8f0;
    }

    .auth-social-btns {
      display: flex;
      gap: 10px;
      margin-bottom: 28px;
    }

    .btn-social {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 11px;
      border: 1.5px solid #e2e8f0;
      border-radius: 10px;
      background: var(--white);
      color: var(--text-dark);
      font-family: 'DM Sans', sans-serif;
      font-size: 0.82rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: var(--transition);
    }

    .btn-social:hover {
      border-color: var(--teal);
      color: var(--teal);
      background: rgba(14, 124, 134, 0.04);
      text-decoration: none;
    }

    .btn-social i {
      font-size: 1rem;
    }

    .btn-social .fa-google {
      color: #ea4335;
    }

    .btn-social .fa-github {
      color: #333;
    }

    .auth-switch {
      text-align: center;
      font-size: 0.85rem;
      color: var(--text-mid);
    }

    .auth-switch a {
      color: var(--teal);
      font-weight: 600;
      text-decoration: none;
      transition: var(--transition);
    }

    .auth-switch a:hover {
      color: var(--teal-light);
    }

    /* ---- ALERTS ---- */
    .auth-alert {
      padding: 12px 16px;
      border-radius: 10px;
      font-size: 0.85rem;
      margin-bottom: 20px;
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }

    .auth-alert.error {
      background: rgba(231, 76, 60, 0.08);
      border: 1px solid rgba(231, 76, 60, 0.2);
      color: #c0392b;
    }

    .auth-alert.success {
      background: rgba(14, 124, 134, 0.08);
      border: 1px solid rgba(14, 124, 134, 0.2);
      color: var(--teal);
    }

    /* ---- RESPONSIVE ---- */
    @media (max-width: 900px) {
      .auth-left {
        display: none;
      }

      .auth-right {
        width: 100%;
        padding: 40px 32px;
      }
    }

    @media (max-width: 480px) {
      .auth-right {
        padding: 32px 24px;
      }

      .auth-social-btns {
        flex-direction: column;
      }
    }
  </style>
</head>

<body>

  <!-- LEFT PANEL -->
  <div class="auth-left">
    <video class="auth-left-video" playsinline autoplay muted loop>
      <source src="<?php echo e(asset('img/onlinecourse.mp4')); ?>">
    </video>
    <div class="auth-left-bg"></div>
    <div class="auth-left-shapes">
      <div class="auth-shape as-1"></div>
      <div class="auth-shape as-2"></div>
    </div>

    <div class="auth-left-top">
      <a href="<?php echo e(url('/')); ?>" class="auth-brand">
        <span class="auth-brand-icon">◈</span>
        Online Courses
      </a>
    </div>

    <div class="auth-left-headline">
      <div class="auth-eyebrow">🎓 Welcome Back</div>
      <h1 class="auth-left-h1">
        Continue Your<br>
        <em>Learning Journey</em>
      </h1>
      <p class="auth-left-p">
        Thousands of students are already building their future. Sign in and pick up right where you left off.
      </p>
      <div class="auth-stats">
        <div class="auth-stat"><strong>12K+</strong><span>Students</span></div>
        <div class="auth-stat"><strong>100+</strong><span>Courses</span></div>
        <div class="auth-stat"><strong>98%</strong><span>Satisfaction</span></div>
      </div>
    </div>

    <div class="auth-left-bottom">
      <p class="auth-left-footer">© 2024 Online Courses. All rights reserved.</p>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="auth-right">

    <?php if(session('status')): ?>
    <div class="auth-alert success"><i class="fas fa-check-circle"></i> <?php echo e(session('status')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
    <div class="auth-alert error"><i class="fas fa-exclamation-circle"></i>
      <div><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($error); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
    </div>
    <?php endif; ?>

    <div class="auth-form-header">
      <div class="auth-form-tag">Welcome Back</div>
      <h2 class="auth-form-h2">Sign In</h2>
      <p class="auth-form-sub">
        Don't have an account?
        <a href="<?php echo e(route('register')); ?>">Create one free</a>
      </p>
    </div>

    <form method="POST" action="<?php echo e(route('login')); ?>">
      <?php echo csrf_field(); ?>

      <!-- Email -->
      <div class="auth-field">
        <label for="email">Email Address</label>
        <div class="auth-input-wrap">
          <input
            id="email"
            type="email"
            name="email"
            value="<?php echo e(old('email')); ?>"
            placeholder="you@example.com"
            required
            autofocus
            autocomplete="email" />
          <i class="fas fa-envelope"></i>
        </div>
      </div>

      <!-- Password -->
      <div class="auth-field">
        <label for="password">Password</label>
        <div class="auth-input-wrap">
          <input
            id="password"
            type="password"
            name="password"
            placeholder="Enter your password"
            required
            autocomplete="current-password" />
          <i class="fas fa-lock"></i>
          <button type="button" class="auth-pw-toggle" onclick="togglePw('password', this)">
            <i class="fas fa-eye"></i>
          </button>
        </div>
      </div>

      <!-- Remember & Forgot -->
      <div class="auth-row">
        <label class="auth-remember">
          <input type="checkbox" name="remember" <?php echo e(old('remember') ? 'checked' : ''); ?>>
          Remember me
        </label>
        <?php if(Route::has('password.request')): ?>
        <a href="<?php echo e(route('password.request')); ?>" class="auth-forgot">Forgot password?</a>
        <?php endif; ?>
      </div>

      <button type="submit" class="btn-auth-submit">
        Sign In <i class="fas fa-arrow-right"></i>
      </button>
    </form>

    <div class="auth-divider">or continue with</div>

    <div class="auth-social-btns">
      <a href="<?php echo e(route('courses')); ?>" class="btn-social"><i class="fab fa-google"></i> Google</a>
      <a href="#" class="btn-social"><i class="fab fa-github"></i> GitHub</a>
    </div>

    <div class="auth-switch">
      New to Online Courses?
      <a href="<?php echo e(route('register')); ?>">Create a free account →</a>
    </div>

  </div>

  <script>
    function togglePw(fieldId, btn) {
      const input = document.getElementById(fieldId);
      const icon = btn.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
      } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
      }
    }
  </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\itschool\resources\views/auth/login.blade.php ENDPATH**/ ?>