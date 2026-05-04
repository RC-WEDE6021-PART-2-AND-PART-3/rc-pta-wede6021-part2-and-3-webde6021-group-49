<!DOCTYPE html>
<?php
 session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pasttimes · Login</title>
  <style>
        /* ── RESET & BASE ── */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FCF9F4;
            color: #2E241F;
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        h1,
        h2,
        h3,
        .logo {
            font-family: 'Space Grotesk', monospace;
            font-weight: 500;
            letter-spacing: -0.02em;
        }

        .login-wrapper {
            width: 100%;
            max-width: 480px;
        }

        /* ── CARD ── */
        .login-card {
            background: #FFFFFF;
            border-radius: 36px;
            padding: 44px 36px 40px;
            border: 1px solid #EFE5DC;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
        }

        .login-card .logo {
            font-size: 2rem;
            font-weight: 600;
            color: #5F4B3A;
            text-align: center;
            margin-bottom: 4px;
        }

        .login-card .logo span {
            font-size: 0.7rem;
            font-weight: 400;
            color: #AB8E6C;
            display: block;
            margin-top: 2px;
        }

        .login-card .subhead {
            text-align: center;
            color: #7B6856;
            font-size: 0.9rem;
            margin: 8px 0 28px;
        }

        /* ── FORM ELEMENTS ── */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            font-size: 0.85rem;
            margin-bottom: 6px;
            color: #4F3A2A;
        }

        .form-group .input-wrap {
            position: relative;
        }

        .form-group .input-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #AB8E6C;
            font-size: 1rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            background: #FCFAF7;
            border: 1px solid #E2D7CD;
            border-radius: 40px;
            font-size: 0.95rem;
            transition: border 0.2s, box-shadow 0.2s;
            font-family: 'Inter', sans-serif;
        }

        .form-group input:focus {
            outline: none;
            border-color: #D67E3A;
            box-shadow: 0 0 0 4px rgba(214, 126, 58, 0.12);
            background: #FFFFFF;
        }

        .form-group input::placeholder {
            color: #B59B82;
            font-weight: 300;
        }

        /* ── OPTIONS ROW ── */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 8px 0 24px;
            font-size: 0.85rem;
        }

        .form-options label {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            color: #5F4B3A;
        }

        .form-options a {
            color: #D67E3A;
            text-decoration: none;
            font-weight: 500;
        }

        .form-options a:hover {
            text-decoration: underline;
        }

        /* ── BUTTONS ── */
        .btn-primary {
            background-color: #D67E3A;
            border: none;
            padding: 14px 32px;
            border-radius: 40px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background 0.2s, transform 0.1s;
            width: 100%;
            font-family: 'Inter', sans-serif;
        }

        .btn-primary:hover {
            background-color: #C06E2F;
        }

        .btn-primary:active {
            transform: scale(0.97);
        }

        /* ── DIVIDER ── */
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 28px 0 24px;
            color: #B59B82;
            font-size: 0.8rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #EFE5DC;
        }

        /* ── SOCIAL / ALT ── */
        .alt-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-ghost {
            background: #F7F3EF;
            border: 1px solid #E5DCD2;
            padding: 12px;
            border-radius: 40px;
            font-weight: 500;
            color: #4F3A2A;
            cursor: pointer;
            transition: background 0.2s;
            text-align: center;
            text-decoration: none;
            font-size: 0.9rem;
            width: 100%;
            display: block;
            font-family: 'Inter', sans-serif;
        }

        .btn-ghost:hover {
            background: #EFE6DD;
        }

        .btn-ghost i {
            margin-right: 8px;
            color: #AB8E6C;
        }

        /* ── ALERT / MESSAGE ── */
        .alert {
            padding: 14px 18px;
            border-radius: 40px;
            margin-bottom: 24px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #FDF2F0;
            color: #B33C2A;
            border: 1px solid #F6D5CF;
        }

        .alert-success {
            background: #ECF6EB;
            color: #2D7A3A;
            border: 1px solid #CDE6C8;
        }

        .alert i {
            font-size: 1.1rem;
        }

        /* ── FOOTER TEXT ── */
        .footer-text {
            text-align: center;
            margin-top: 28px;
            font-size: 0.8rem;
            color: #9B8B7A;
        }

        .footer-text a {
            color: #D67E3A;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 480px) {
            .login-card {
                padding: 32px 20px 28px;
            }
            .form-options {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">
            <div class="logo">
                PASTTIMES
                <span>secondhand · timeless</span>
            </div>
            <p class="subhead">Welcome back — sign in to your account</p>
            <?php
           
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> ' . htmlspecialchars($_SESSION['error']) . '</div>';
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success"><i class="fas fa-circle-check"></i> ' . htmlspecialchars($_SESSION['success']) . '</div>';
                unset($_SESSION['success']);
            }
            ?>
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="email">Email address</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="your@email.com" required />
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="••••••••" required />
                    </div>
                </div>
                <div class="form-options">
                    <label>
                        <input type="checkbox" name="remember" /> Keep me signed in
                    </label>
                    <a href="#">Forgot password?</a>
                </div>
                <button type="submit" name="login" class="btn-primary">
                    <i class="fas fa-arrow-right-to-bracket" style="margin-right: 8px;"></i> Sign In
                </button>

            </form>
            <div class="divider">or continue with</div>
            <div class="alt-actions">
                <a href="create-Acc.php" class="btn-ghost">
                    <i class="fas fa-user-plus"></i> Create a new account
                </a>
                <a href="dashboard.php" class="btn-ghost">
                    <i class="fas fa-store"></i> Browse as guest
                </a>
            </div>
            <div class="footer-text">
                <i class="fas fa-leaf" style="color: #7B9E6C;"></i> Every sign‑up plants a tree &nbsp;·&nbsp; <a href="#">Learn more</a>
            </div>

        </div>

    </div>

</body>
</html>