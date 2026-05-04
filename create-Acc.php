<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pasttimes · Create Account</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #FCF9F4;
            color: #2E241F;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        h1, h2, h3, .logo { font-family: 'Space Grotesk', monospace; font-weight:500; letter-spacing:-0.02em; }
        .register-wrapper { width:100%; max-width:520px; }
        .register-card {
            background:#FFFFFF;
            border-radius:36px;
            padding:44px 36px 40px;
            border:1px solid #EFE5DC;
            box-shadow:0 8px 24px rgba(0,0,0,0.04);
        }
        .register-card .logo {
            font-size:2rem; font-weight:600; color:#5F4B3A; text-align:center; margin-bottom:4px;
        }
        .register-card .logo span {
            font-size:0.7rem; font-weight:400; color:#AB8E6C; display:block; margin-top:2px;
        }
        .register-card .subhead {
            text-align:center; color:#7B6856; font-size:0.9rem; margin:8px 0 28px;
        }
        .form-group { margin-bottom:18px; }
        .form-group label {
            display:block; font-weight:500; font-size:0.85rem; margin-bottom:6px; color:#4F3A2A;
        }
        .form-group .input-wrap { position:relative; }
        .form-group .input-wrap i {
            position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#AB8E6C; font-size:1rem;
        }
        .form-group input {
            width:100%; padding:12px 16px 12px 44px; background:#FCFAF7; border:1px solid #E2D7CD;
            border-radius:40px; font-size:0.95rem; transition:border 0.2s, box-shadow 0.2s;
            font-family:'Inter', sans-serif;
        }
        .form-group input:focus {
            outline:none; border-color:#D67E3A; box-shadow:0 0 0 4px rgba(214,126,58,0.12); background:#FFFFFF;
        }
        .btn-primary {
            background-color:#D67E3A; border:none; padding:14px 32px; border-radius:40px; font-weight:600;
            color:white; cursor:pointer; font-size:0.95rem; transition:background 0.2s, transform 0.1s; width:100%;
            font-family:'Inter', sans-serif;
        }
        .btn-primary:hover 
        { 
        background-color:#C06E2F; 
        }
        .btn-primary:active 
        { 
        transform:scale(0.97); 
        }
        .alert {
            padding:14px 18px; border-radius:40px; margin-bottom:24px; font-size:0.85rem; font-weight:500;
            display:flex; align-items:center; gap:10px;
        }
        .alert-error 
        { 
        background:#FDF2F0; color:#B33C2A; border:1px solid #F6D5CF; 
        }
        .alert-success 
        { 
        background:#ECF6EB; color:#2D7A3A; border:1px solid #CDE6C8; 
    }
        .alert-info 
        { 
        background:#EEF2F8; color:#1F4A7A; border:1px solid #CDD9E8; 
    }
        .alert i { 
            font-size:1.1rem; 
        }
        .footer-text {
            text-align:center; margin-top:24px; font-size:0.8rem; color:#9B8B7A;
        }
        .footer-text a { 
            color:#D67E3A; text-decoration:none; font-weight:500;
         }
        .footer-text a:hover { 
            text-decoration:underline; 
        }

        @media (max-width:480px) {
            .register-card { padding:32px 20px 28px; }
        }
    </style>
</head>
<body>

    <div class="register-wrapper">

        <div class="register-card">

            <div class="logo">
                PASTTIMES
                <span>secondhand · timeless</span>
            </div>
            <p class="subhead">Join the circular fashion community</p>
            <?php
            session_start();
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-error"><i class="fas fa-circle-exclamation"></i> ' . htmlspecialchars($_SESSION['error']) . '</div>';
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success"><i class="fas fa-circle-check"></i> ' . htmlspecialchars($_SESSION['success']) . '</div>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['info'])) {
                echo '<div class="alert alert-info"><i class="fas fa-circle-info"></i> ' . htmlspecialchars($_SESSION['info']) . '</div>';
                unset($_SESSION['info']);
            }
            ?>

            <form action="register.php" method="POST">
                <div class="form-group">
                    <label for="fullname">Full name</label>
                    <div class="input-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" name="fullname" placeholder="e.g. Alex Rivera" required />
                    </div>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <i class="fas fa-at"></i>
                        <input type="text"name="username" placeholder="Choose a username" required />
                    </div>
                </div>
                <div class="form-group">
                    <label for="email">Email address</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email"name="email" placeholder="your@email.com" required />
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password"name="password" placeholder="Min. 8 characters" required />
                    </div>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="confirm_password" placeholder="Re-enter password" required />
                    </div>
                </div>
                <button type="submit" name="register" class="btn-primary">
                    <i class="fas fa-user-plus" style="margin-right:8px;"></i> Create account
                </button>
            </form>
            <div class="footer-text">
                Already have an account? <a href="login.php">Sign in</a> &nbsp;·&nbsp; <a href="dashboard.php">Browse as guest</a>
            </div>
        </div>
    </div>
</body>
</html>


<?php

