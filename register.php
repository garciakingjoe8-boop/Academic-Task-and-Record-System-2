<?php
session_start();
include 'db.php';

if (isset($_SESSION['user_id'])) {
header('Location: login.php');
exit;
?
}

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username']  ?? '');
    $email     = trim($_POST['email']     ?? '');
    $password  = $_POST['password']       ?? '';
    $password2 = $_POST['password2']      ?? '';

    if (!$username || !$email || !$password || !$password2) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $password2) {
        $error = 'Passwords do not match.';
    } else {
        $u = mysqli_real_escape_string($conn, $username);
        $e = mysqli_real_escape_string($conn, $email);
        $check = mysqli_query($conn, "SELECT user_id FROM users WHERE username='$u' OR email='$e'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'Username or email is already taken.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $h = mysqli_real_escape_string($conn, $hashed);
            mysqli_query($conn, "INSERT INTO users (username, email, password) VALUES ('$u','$e','$h')");
            $success = 'Account created! You can now log in.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATRS – Register</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #c8d8f8 0%, #d8cbf5 40%, #b8d4f8 70%, #e8d5f8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -100px; left: -100px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(160,180,255,0.5) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -80px; right: 200px;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(200,160,255,0.4) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .blob1 { position:fixed; top:10%; right:5%; width:200px; height:200px; background:radial-gradient(circle, rgba(180,210,255,0.6) 0%, transparent 70%); border-radius:50%; pointer-events:none; }
        .blob2 { position:fixed; bottom:15%; left:8%; width:280px; height:280px; background:radial-gradient(circle, rgba(160,190,255,0.4) 0%, transparent 70%); border-radius:60% 40% 70% 30%; pointer-events:none; }

        .deco { position:fixed; pointer-events:none; border-radius:50%; }

        .page-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 1100px;
            padding: 20px;
            position: relative;
            z-index: 10;
            gap: 0;
        }

        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: 44px 44px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 60px rgba(80,100,200,0.15);
        }

        .logo-wrap { text-align:center; margin-bottom:20px; }
        .logo-icon  { width:64px; height:64px; margin:0 auto 12px; display:flex; align-items:center; justify-content:center; }
        .logo-icon svg { width:64px; height:64px; }
        .logo-wrap h1 { font-size:1.2rem; font-weight:700; color:#1a1f3a; line-height:1.3; }

        .alert-success { background:#f0fdf4; border:1px solid #86efac; color:#16a34a; padding:10px 14px; border-radius:10px; font-size:0.82rem; margin-bottom:16px; }
        .alert-success a { color:#16a34a; font-weight:600; }
        .error-box { background:#fff0f0; border:1px solid #fecaca; color:#dc2626; padding:10px 14px; border-radius:10px; font-size:0.82rem; margin-bottom:16px; }

        .input-group { position:relative; margin-bottom:14px; }
        .input-group .input-icon { position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:0.95rem; pointer-events:none; }
        .input-group input {
            width:100%; padding:13px 16px 13px 44px;
            border:1.5px solid #e2e8f0; border-radius:10px;
            font-family:'Poppins',sans-serif; font-size:0.88rem; color:#1a1f3a;
            background:#f8fafc; outline:none; transition:border-color 0.2s, box-shadow 0.2s;
        }
        .input-group input::placeholder { color:#94a3b8; }
        .input-group input:focus { border-color:#5b7cf6; background:#fff; box-shadow:0 0 0 3px rgba(91,124,246,0.12); }

        .hint { font-size:0.72rem; color:#94a3b8; margin-top:4px; padding-left:4px; }

        .btn-login {
            width:100%; padding:13px;
            background:linear-gradient(135deg,#3d6fd4,#5b7cf6);
            color:#fff; border:none; border-radius:10px;
            font-family:'Poppins',sans-serif; font-size:0.95rem; font-weight:600;
            cursor:pointer; transition:opacity 0.2s,transform 0.2s;
            margin-top:6px; letter-spacing:0.02em;
        }
        .btn-login:hover { opacity:0.92; transform:translateY(-1px); }

        .card-footer { text-align:center; margin-top:18px; }
        .card-footer a { color:#5b7cf6; text-decoration:none; font-size:0.85rem; font-weight:500; }
        .card-footer a:hover { color:#3d6fd4; }

        .illustration-side { flex:1; display:flex; align-items:center; justify-content:center; padding:20px 0 20px 40px; }
        .illustration-side svg { width:100%; max-width:480px; height:auto; }

        @media (max-width:820px) {
            .illustration-side { display:none; }
        }
    </style>
</head>
<body>

<div class="blob1"></div>
<div class="blob2"></div>
<div class="deco" style="width:12px;height:12px;top:18%;left:22%;background:rgba(100,130,230,0.4)"></div>
<div class="deco" style="width:8px;height:8px;top:35%;left:15%;background:rgba(100,130,230,0.35)"></div>
<div class="deco" style="width:14px;height:14px;top:70%;left:30%;background:rgba(100,130,230,0.25)"></div>
<div class="deco" style="width:10px;height:10px;bottom:35%;left:18%;background:rgba(255,150,80,0.5)"></div>
<div class="deco" style="width:16px;height:16px;bottom:20%;right:12%;background:rgba(200,130,255,0.4)"></div>

<div class="page-wrap">

    <div class="login-card">
        <div class="logo-wrap">
            <div class="logo-icon">
                <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="40" cy="40" r="38" stroke="#3d6fd4" stroke-width="2" fill="none"/>
                    <g transform="translate(40,40)">
                        <circle r="9" fill="#3d6fd4"/>
                        <circle r="5.5" fill="white"/>
                        <rect x="-3" y="-14" width="6" height="6" rx="1" fill="#3d6fd4"/>
                        <rect x="-3" y="8"  width="6" height="6" rx="1" fill="#3d6fd4"/>
                        <rect x="8"  y="-3" width="6" height="6" rx="1" fill="#3d6fd4"/>
                        <rect x="-14" y="-3" width="6" height="6" rx="1" fill="#3d6fd4"/>
                        <rect x="5.5" y="-11.5" width="6" height="6" rx="1" fill="#3d6fd4" transform="rotate(45)"/>
                        <rect x="5.5" y="5.5"   width="6" height="6" rx="1" fill="#3d6fd4" transform="rotate(45)"/>
                        <rect x="-11.5" y="-11.5" width="6" height="6" rx="1" fill="#3d6fd4" transform="rotate(45)"/>
                        <rect x="-11.5" y="5.5"   width="6" height="6" rx="1" fill="#3d6fd4" transform="rotate(45)"/>
                        <line x1="-1" y1="-1" x2="7" y2="-9" stroke="white" stroke-width="2.2" stroke-linecap="round"/>
                    </g>
                    <path d="M14 40 Q10 34 14 28 Q16 34 14 40Z" fill="#5b7cf6" opacity="0.7"/>
                    <path d="M14 40 Q8 36 9 30 Q13 35 14 40Z" fill="#5b7cf6" opacity="0.5"/>
                    <path d="M14 40 Q9 44 12 50 Q15 45 14 40Z" fill="#5b7cf6" opacity="0.7"/>
                    <path d="M14 40 Q8 42 10 49 Q14 44 14 40Z" fill="#5b7cf6" opacity="0.5"/>
                    <path d="M66 40 Q70 34 66 28 Q64 34 66 40Z" fill="#5b7cf6" opacity="0.7"/>
                    <path d="M66 40 Q72 36 71 30 Q67 35 66 40Z" fill="#5b7cf6" opacity="0.5"/>
                    <path d="M66 40 Q71 44 68 50 Q65 45 66 40Z" fill="#5b7cf6" opacity="0.7"/>
                    <path d="M66 40 Q72 42 70 49 Q66 44 66 40Z" fill="#5b7cf6" opacity="0.5"/>
                </svg>
            </div>
            <h1>Academic Task &amp;<br>Record System</h1>
        </div>

        <?php if ($success): ?>
        <div class="alert-success">
            ✅ <?= htmlspecialchars($success) ?> <a href="login.php">← Log In now</a>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" action="">
            <div class="input-group">
                <span class="input-icon">👤</span>
                <input type="text" name="username" placeholder="Username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
            </div>
            <div class="input-group">
                <span class="input-icon">✉️</span>
                <input type="email" name="email" placeholder="Email Address"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="input-group">
                <span class="input-icon">🔒</span>
                <input type="password" name="password" placeholder="Password (min. 6 characters)" required>
            </div>
            <div class="input-group">
                <span class="input-icon">🔒</span>
                <input type="password" name="password2" placeholder="Confirm Password" required>
            </div>
            <button type="submit" class="btn-login">🎓 Create Account</button>
        </form>
        <?php endif; ?>

        <div class="card-footer">
            <a href="login.php">← Already have an account? Sign in</a>
        </div>
    </div>

    <!-- Same illustration as login -->
    <div class="illustration-side">
        <svg viewBox="0 0 480 380" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="180" y="20" width="200" height="300" rx="20" fill="white" opacity="0.85"/>
            <rect x="190" y="35" width="180" height="270" rx="12" fill="#f0f4ff"/>
            <rect x="200" y="50" width="80" height="10" rx="5" fill="#5b7cf6" opacity="0.7"/>
            <rect x="200" y="68" width="120" height="8" rx="4" fill="#c7d4f8"/>
            <rect x="200" y="82" width="100" height="8" rx="4" fill="#c7d4f8"/>
            <rect x="200" y="100" width="155" height="42" rx="8" fill="white" opacity="0.9"/>
            <rect x="208" y="108" width="30" height="8" rx="4" fill="#5b7cf6" opacity="0.6"/>
            <rect x="208" y="120" width="50" height="6" rx="3" fill="#c7d4f8"/>
            <circle cx="340" cy="121" r="10" fill="#e8f0ff"/>
            <rect x="336" y="118" width="8" height="8" rx="2" fill="#5b7cf6" opacity="0.5"/>
            <rect x="200" y="150" width="155" height="42" rx="8" fill="white" opacity="0.9"/>
            <rect x="208" y="158" width="40" height="8" rx="4" fill="#22c55e" opacity="0.6"/>
            <rect x="208" y="170" width="60" height="6" rx="3" fill="#c7d4f8"/>
            <rect x="320" y="168" width="6" height="16" rx="2" fill="#22c55e" opacity="0.5"/>
            <rect x="328" y="162" width="6" height="22" rx="2" fill="#5b7cf6" opacity="0.5"/>
            <rect x="336" y="165" width="6" height="19" rx="2" fill="#f59e0b" opacity="0.5"/>
            <rect x="200" y="200" width="155" height="42" rx="8" fill="white" opacity="0.9"/>
            <rect x="208" y="208" width="55" height="8" rx="4" fill="#f59e0b" opacity="0.7"/>
            <rect x="208" y="220" width="70" height="6" rx="3" fill="#c7d4f8"/>
            <rect x="200" y="250" width="155" height="30" rx="8" fill="#5b7cf6" opacity="0.15"/>
            <rect x="215" y="260" width="90" height="8" rx="4" fill="#5b7cf6" opacity="0.5"/>
            <rect x="340" y="30" width="110" height="70" rx="12" fill="white" opacity="0.9"/>
            <rect x="352" y="42" width="50" height="7" rx="3" fill="#5b7cf6" opacity="0.6"/>
            <rect x="352" y="54" width="35" height="6" rx="3" fill="#c7d4f8"/>
            <circle cx="420" cy="58" r="14" fill="#e8f0ff"/>
            <path d="M420 58 L420 44 A14 14 0 0 1 430 70 Z" fill="#5b7cf6" opacity="0.6"/>
            <path d="M420 58 L430 70 A14 14 0 0 1 406 65 Z" fill="#22c55e" opacity="0.5"/>
            <rect x="60" y="200" width="105" height="65" rx="12" fill="white" opacity="0.9"/>
            <rect x="72" y="212" width="40" height="7" rx="3" fill="#f59e0b" opacity="0.7"/>
            <rect x="72" y="224" width="55" height="6" rx="3" fill="#c7d4f8"/>
            <rect x="72" y="236" width="45" height="6" rx="3" fill="#c7d4f8"/>
            <circle cx="148" cy="228" r="12" fill="#fff7e6"/>
            <text x="144" y="233" font-size="12" fill="#f59e0b">★</text>
            <circle cx="100" cy="130" r="16" fill="#fcd7b0"/>
            <rect x="84" y="146" width="32" height="40" rx="8" fill="#a78bfa"/>
            <rect x="80" y="155" width="12" height="28" rx="6" fill="#a78bfa"/>
            <rect x="108" y="155" width="12" height="28" rx="6" fill="#a78bfa"/>
            <rect x="87" y="186" width="11" height="22" rx="5" fill="#6d60c0"/>
            <rect x="102" y="186" width="11" height="22" rx="5" fill="#6d60c0"/>
            <rect x="112" y="150" width="14" height="20" rx="4" fill="#7c6ef5" opacity="0.7"/>
            <circle cx="155" cy="125" r="16" fill="#fcd7b0"/>
            <rect x="139" y="141" width="32" height="40" rx="8" fill="#fbbf24"/>
            <rect x="135" y="150" width="12" height="28" rx="6" fill="#fbbf24"/>
            <rect x="163" y="150" width="12" height="28" rx="6" fill="#fbbf24"/>
            <rect x="142" y="181" width="11" height="22" rx="5" fill="#92400e"/>
            <rect x="157" y="181" width="11" height="22" rx="5" fill="#92400e"/>
            <rect x="163" y="155" width="18" height="14" rx="3" fill="#5b7cf6" opacity="0.8"/>
            <circle cx="220" cy="128" r="16" fill="#c8a882"/>
            <rect x="204" y="144" width="32" height="40" rx="8" fill="#60a5fa"/>
            <rect x="200" y="153" width="12" height="28" rx="6" fill="#60a5fa"/>
            <rect x="228" y="153" width="12" height="28" rx="6" fill="#60a5fa"/>
            <rect x="207" y="184" width="11" height="22" rx="5" fill="#1e40af"/>
            <rect x="222" y="184" width="11" height="22" rx="5" fill="#1e40af"/>
            <rect x="196" y="148" width="14" height="20" rx="4" fill="#3b82f6" opacity="0.7"/>
            <circle cx="275" cy="130" r="16" fill="#c8a882"/>
            <rect x="259" y="146" width="32" height="40" rx="8" fill="#f87171"/>
            <rect x="255" y="155" width="12" height="28" rx="6" fill="#f87171"/>
            <rect x="283" y="155" width="12" height="28" rx="6" fill="#f87171"/>
            <rect x="262" y="186" width="11" height="22" rx="5" fill="#991b1b"/>
            <rect x="277" y="186" width="11" height="22" rx="5" fill="#991b1b"/>
            <rect x="255" y="158" width="16" height="12" rx="3" fill="#fb923c" opacity="0.8"/>
            <rect x="270" y="100" width="50" height="22" rx="8" fill="white" opacity="0.9"/>
            <polygon points="278,122 285,130 292,122" fill="white" opacity="0.9"/>
            <rect x="276" y="108" width="30" height="5" rx="2" fill="#94a3b8"/>
            <rect x="276" y="116" width="20" height="4" rx="2" fill="#c7d4f8"/>
        </svg>
    </div>

</div>
</body>
</html>