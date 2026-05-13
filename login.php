<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");

include 'db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$login_error      = '';
$register_error   = '';
$register_success = false;
$open_modal       = '';

if (isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$username || !$password) {
        $login_error = 'Please fill in all fields.';
        $open_modal  = 'login';
    } else {
        $u      = mysqli_real_escape_string($conn, $username);
        $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' OR email='$u'");
        $user   = mysqli_fetch_assoc($result);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $login_error = 'Invalid username/email or password.';
            $open_modal  = 'login';
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'register') {
    $username  = trim($_POST['reg_username']  ?? '');
    $email     = trim($_POST['reg_email']     ?? '');
    $password  = $_POST['reg_password']       ?? '';
    $password2 = $_POST['reg_password2']      ?? '';
    $open_modal = 'register';
    if (!$username || !$email || !$password || !$password2) {
        $register_error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $register_error = 'Password must be at least 6 characters.';
    } elseif ($password !== $password2) {
        $register_error = 'Passwords do not match.';
    } else {
        $u     = mysqli_real_escape_string($conn, $username);
        $e     = mysqli_real_escape_string($conn, $email);
        $check = mysqli_query($conn, "SELECT user_id FROM users WHERE username='$u' OR email='$e'");
        if (mysqli_num_rows($check) > 0) {
            $register_error = 'Username or email is already taken.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $h      = mysqli_real_escape_string($conn, $hashed);
            mysqli_query($conn, "INSERT INTO users (username, email, password) VALUES ('$u','$e','$h')");
            $register_success = true;
            $open_modal       = 'login';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATRS – Welcome</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        :root {
            --blue:   #3d6fd4;
            --purple: #7c5cbf;
            --light:  #5b7cf6;
            --text:   #1a1f3a;
            --muted:  #64748b;
            --border: #e2e8f0;
            --white:  #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #dce8ff 0%, #e4d9f7 45%, #cfe0ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* ── Background blobs ── */
        .bg-blob {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            animation: blobDrift 12s ease-in-out infinite alternate;
        }
        .bg-blob-1 { width:550px; height:550px; top:-120px; left:-120px; background:radial-gradient(circle,rgba(150,175,255,0.45),transparent 68%); animation-duration:14s; }
        .bg-blob-2 { width:450px; height:450px; bottom:-100px; right:160px; background:radial-gradient(circle,rgba(190,155,255,0.38),transparent 68%); animation-duration:11s; animation-delay:-3s; }
        .bg-blob-3 { width:220px; height:220px; top:8%; right:4%; background:radial-gradient(circle,rgba(170,205,255,0.55),transparent 68%); animation-duration:9s; animation-delay:-6s; }
        .bg-blob-4 { width:300px; height:300px; bottom:12%; left:6%; background:radial-gradient(circle,rgba(155,185,255,0.38),transparent 68%); border-radius:60% 40% 70% 30%; animation-duration:16s; animation-delay:-2s; }

        @keyframes blobDrift {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(18px,12px) scale(1.04); }
        }

        /* Floating dots */
        .dot {
            position: fixed; border-radius: 50%; pointer-events: none;
            animation: dotFloat 6s ease-in-out infinite alternate;
        }
        @keyframes dotFloat {
            from { transform: translateY(0); opacity:0.5; }
            to   { transform: translateY(-14px); opacity:1; }
        }

        /* ── Page layout ── */
        .page {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 64px;
            width: 100%;
            max-width: 1160px;
            padding: 48px 32px;
            position: relative;
            z-index: 5;
        }

        /* ══════════════════════════
           LEFT SIDE
        ══════════════════════════ */
        .left {
            flex: 1;
            max-width: 480px;
            animation: fadeInLeft 0.7s ease both;
        }

        @keyframes fadeInLeft {
            from { opacity:0; transform:translateX(-28px); }
            to   { opacity:1; transform:translateX(0); }
        }

        /* Logo row */
        .logo-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 36px;
        }

        .logo-circle {
            width: 48px; height: 48px;
            border-radius: 50%;
            border: 2px solid var(--blue);
            background: white;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(61,111,212,0.18);
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }
        .logo-text .abbr {
            font-size: 1rem;
            font-weight: 800;
            color: var(--blue);
            letter-spacing: 0.12em;
            line-height: 1;
        }
        .logo-text .full {
            font-size: 0.65rem;
            font-weight: 600;
            color: var(--text);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            line-height: 1.3;
            margin-top: 2px;
        }

        /* Headline */
        .headline {
            margin-bottom: 18px;
        }
        .headline .line-plain {
            display: block;
            font-size: 2.75rem;
            font-weight: 800;
            color: var(--text);
            line-height: 1.15;
            letter-spacing: -0.02em;
        }
        .headline .line-gradient {
            display: block;
            font-size: 2.75rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Subtitle */
        .subtitle {
            font-size: 0.93rem;
            color: var(--muted);
            line-height: 1.75;
            margin-bottom: 32px;
            max-width: 380px;
        }

        /* CTA Buttons */
        .cta-row {
            display: flex;
            gap: 12px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .btn-login {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px;
            background: linear-gradient(135deg, var(--blue), var(--light));
            color: white; border: none; border-radius: 12px;
            font-family: 'Poppins', sans-serif; font-size: 0.9rem; font-weight: 600;
            cursor: pointer; letter-spacing: 0.01em;
            box-shadow: 0 6px 22px rgba(61,111,212,0.38);
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(61,111,212,0.45);
        }
        .btn-login:active { transform: translateY(0); }

        .btn-register {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 13px 28px;
            background: white; color: var(--blue);
            border: 2px solid var(--blue); border-radius: 12px;
            font-family: 'Poppins', sans-serif; font-size: 0.9rem; font-weight: 600;
            cursor: pointer; letter-spacing: 0.01em;
            transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 14px rgba(61,111,212,0.12);
        }
        .btn-register:hover {
            background: #f0f5ff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(61,111,212,0.18);
        }
        .btn-register:active { transform: translateY(0); }

        /* Feature chips */
        .chips {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .chip {
            display: inline-flex; align-items: center; gap: 7px;
            background: rgba(255,255,255,0.82);
            border: 1px solid rgba(61,111,212,0.15);
            border-radius: 999px;
            padding: 7px 15px;
            font-size: 0.76rem; font-weight: 500; color: var(--text);
            backdrop-filter: blur(6px);
            box-shadow: 0 2px 10px rgba(80,100,200,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .chip:hover { transform:translateY(-2px); box-shadow:0 6px 16px rgba(80,100,200,0.15); }

        /* ══════════════════════════
           RIGHT SIDE
        ══════════════════════════ */
        .right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeInRight 0.7s ease 0.15s both;
        }

        @keyframes fadeInRight {
            from { opacity:0; transform:translateX(28px); }
            to   { opacity:1; transform:translateX(0); }
        }

        .img-card {
            position: relative;
            width: 100%;
            max-width: 500px;
        }

        /* Glass card behind image */
        .img-card-bg {
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.4);
            border-radius: 28px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.7);
            box-shadow: 0 24px 64px rgba(61,111,212,0.14);
        }

        .img-card img {
            width: 100%;
            height: auto;
            border-radius: 24px;
            display: block;
            position: relative;
            z-index: 1;
        }

        /* Floating badges */
        .badge {
            position: absolute;
            z-index: 3;
            background: white;
            border-radius: 14px;
            padding: 10px 16px;
            display: flex; align-items: center; gap: 10px;
            box-shadow: 0 8px 28px rgba(61,111,212,0.18);
            border: 1px solid rgba(255,255,255,0.9);
        }

        .badge-top {
            top: -20px; left: 20px;
            animation: badgeFloat 3.2s ease-in-out infinite;
        }
        .badge-bottom {
            bottom: -20px; right: 20px;
            animation: badgeFloat 3.2s ease-in-out infinite;
            animation-delay: -1.6s;
        }

        @keyframes badgeFloat {
            0%,100% { transform: translateY(0px); }
            50%      { transform: translateY(-8px); }
        }

        .badge-icon {
            width: 34px; height: 34px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .badge-text .label {
            font-size: 0.68rem;
            color: var(--muted);
            font-weight: 400;
            display: block;
            line-height: 1;
        }
        .badge-text .value {
            font-size: 0.88rem;
            font-weight: 700;
            display: block;
            margin-top: 2px;
            line-height: 1;
        }

        /* ══════════════════════════
           MODAL
        ══════════════════════════ */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(15,25,60,0.48);
            backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
            z-index: 300;
            display: flex; align-items: center; justify-content: center;
            padding: 20px;
            opacity: 0; pointer-events: none;
            transition: opacity 0.28s ease;
        }
        .modal-overlay.open { opacity:1; pointer-events:all; }

        .modal {
            background: white;
            border-radius: 22px;
            padding: 38px 42px;
            width: 100%; max-width: 420px;
            box-shadow: 0 28px 70px rgba(20,40,140,0.2);
            position: relative;
            transform: translateY(30px) scale(0.96);
            transition: transform 0.35s cubic-bezier(0.34,1.56,0.64,1), opacity 0.28s ease;
            opacity: 0;
            max-height: 92vh;
            overflow-y: auto;
        }
        .modal-overlay.open .modal {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        /* Scrollbar inside modal */
        .modal::-webkit-scrollbar { width: 4px; }
        .modal::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 4px; }

        .modal-close {
            position: absolute; top: 14px; right: 14px;
            width: 30px; height: 30px;
            background: #f1f5f9; border: none; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: #64748b;
            transition: background 0.18s, color 0.18s, transform 0.18s;
        }
        .modal-close:hover { background:#e2e8f0; color:var(--text); transform:rotate(90deg); }

        /* Modal header */
        .modal-head {
            text-align: center;
            margin-bottom: 24px;
        }
        .modal-head .modal-logo-icon {
            width: 52px; height: 52px;
            border-radius: 50%;
            border: 2px solid var(--blue);
            background: #f0f5ff;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px;
        }
        .modal-head h2 {
            font-size: 1.3rem; font-weight: 700;
            color: var(--text); margin-bottom: 4px;
        }
        .modal-head p {
            font-size: 0.8rem; color: var(--muted);
        }

        /* Divider */
        .modal-divider {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 20px;
        }
        .modal-divider::before,
        .modal-divider::after { content:''; flex:1; height:1px; background:var(--border); }
        .modal-divider span { font-size:0.72rem; color:#94a3b8; white-space:nowrap; }

        /* Alerts */
        .alert-success {
            background:#f0fdf4; border:1px solid #86efac; color:#16a34a;
            padding:11px 14px; border-radius:10px; font-size:0.81rem;
            margin-bottom:16px; display:flex; align-items:flex-start; gap:9px;
            animation: slideDown 0.4s ease;
        }
        .alert-error {
            background:#fff0f0; border:1px solid #fecaca; color:#dc2626;
            padding:10px 14px; border-radius:10px; font-size:0.81rem;
            margin-bottom:14px; display:flex; align-items:center; gap:9px;
            animation: shakeX 0.45s ease;
        }

        @keyframes slideDown {
            from { opacity:0; transform:translateY(-8px); }
            to   { opacity:1; transform:translateY(0); }
        }
        @keyframes shakeX {
            0%,100%{ transform:translateX(0); }
            18%    { transform:translateX(-7px); }
            36%    { transform:translateX(7px); }
            54%    { transform:translateX(-5px); }
            72%    { transform:translateX(5px); }
        }

        /* Input */
        .field { margin-bottom: 13px; }

        .field label {
            display: block;
            font-size: 0.74rem; font-weight: 600;
            color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.07em;
            margin-bottom: 6px;
        }

        .input-wrap { position: relative; }

        .input-icon {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8; display: flex; align-items: center;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            padding: 11px 40px 11px 42px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: 'Poppins', sans-serif; font-size: 0.87rem;
            color: var(--text); background: #f8fafc;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .input-wrap input:focus {
            border-color: var(--light);
            background: white;
            box-shadow: 0 0 0 3px rgba(91,124,246,0.13);
        }
        .input-wrap input::placeholder { color: #b0bac9; }

        .pw-toggle {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            cursor: pointer; color: #94a3b8;
            display: flex; align-items: center; padding: 0;
            transition: color 0.18s;
        }
        .pw-toggle:hover { color: var(--blue); }

        .pw-hint {
            font-size: 0.7rem; color: #94a3b8;
            margin-top: 5px; padding-left: 2px;
            display: flex; align-items: center; gap: 5px;
            min-height: 16px;
        }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, var(--blue), var(--light));
            color: white; border: none; border-radius: 11px;
            font-family: 'Poppins', sans-serif; font-size: 0.93rem; font-weight: 600;
            cursor: pointer; letter-spacing: 0.02em;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 8px;
            box-shadow: 0 5px 18px rgba(61,111,212,0.32);
            transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 24px rgba(61,111,212,0.4);
            opacity: 0.93;
        }
        .btn-submit:active { transform: translateY(0); }

        /* Switch */
        .modal-switch {
            text-align: center; margin-top: 18px;
            font-size: 0.81rem; color: var(--muted);
        }
        .modal-switch button {
            background: none; border: none;
            color: var(--blue); font-family: 'Poppins', sans-serif;
            font-size: 0.81rem; font-weight: 600; cursor: pointer; padding: 0;
        }
        .modal-switch button:hover { text-decoration: underline; }

        /* ── Responsive ── */
        @media (max-width: 920px) {
            .right { display: none; }
            .page  { justify-content: center; }
            .left  { max-width: 560px; }
        }
        @media (max-width: 480px) {
            .headline .line-plain,
            .headline .line-gradient { font-size: 2rem; }
            .modal { padding: 28px 20px; }
            .page  { padding: 32px 20px; }
        }
    </style>
</head>
<body>

<!-- Background -->
<div class="bg-blob bg-blob-1"></div>
<div class="bg-blob bg-blob-2"></div>
<div class="bg-blob bg-blob-3"></div>
<div class="bg-blob bg-blob-4"></div>
<div class="dot" style="width:10px;height:10px;top:20%;left:24%;background:rgba(100,130,230,0.5);animation-delay:0s;animation-duration:5s"></div>
<div class="dot" style="width:7px;height:7px;top:38%;left:16%;background:rgba(100,130,230,0.4);animation-delay:-2s;animation-duration:7s"></div>
<div class="dot" style="width:13px;height:13px;top:70%;left:34%;background:rgba(100,130,230,0.3);animation-delay:-1s;animation-duration:8s"></div>
<div class="dot" style="width:9px;height:9px;bottom:30%;left:20%;background:rgba(255,148,80,0.55);animation-delay:-3s;animation-duration:6s"></div>
<div class="dot" style="width:14px;height:14px;bottom:24%;right:16%;background:rgba(192,130,255,0.45);animation-delay:-4s;animation-duration:9s"></div>
<div class="dot" style="width:8px;height:8px;top:14%;right:38%;background:rgba(100,130,230,0.45);animation-delay:-1.5s;animation-duration:6.5s"></div>

<!-- ══════════ PAGE ══════════ -->
<div class="page">

    <!-- ── LEFT ── -->
    <div class="left">

        <!-- Logo -->
        <div class="logo-row">
            <div class="logo-circle">
                <svg width="26" height="26" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g transform="translate(40,40)">
                        <circle r="11" fill="#3d6fd4"/>
                        <circle r="6.5" fill="white"/>
                        <rect x="-3" y="-17" width="6" height="7" rx="1.5" fill="#3d6fd4"/>
                        <rect x="-3" y="10"  width="6" height="7" rx="1.5" fill="#3d6fd4"/>
                        <rect x="10"  y="-3" width="7" height="6" rx="1.5" fill="#3d6fd4"/>
                        <rect x="-17" y="-3" width="7" height="6" rx="1.5" fill="#3d6fd4"/>
                        <rect x="6"  y="-15" width="6" height="7" rx="1.5" fill="#3d6fd4" transform="rotate(45)"/>
                        <rect x="6"  y="8"   width="6" height="7" rx="1.5" fill="#3d6fd4" transform="rotate(45)"/>
                        <rect x="-12" y="-15" width="6" height="7" rx="1.5" fill="#3d6fd4" transform="rotate(45)"/>
                        <rect x="-12" y="8"   width="6" height="7" rx="1.5" fill="#3d6fd4" transform="rotate(45)"/>
                        <line x1="-1" y1="-1" x2="7" y2="-9" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                    </g>
                    <path d="M7 40 Q4 33 7 26 Q9 33 7 40Z" fill="#5b7cf6" opacity="0.75"/>
                    <path d="M7 40 Q3 44 6 52 Q9 45 7 40Z" fill="#5b7cf6" opacity="0.75"/>
                    <path d="M73 40 Q76 33 73 26 Q71 33 73 40Z" fill="#5b7cf6" opacity="0.75"/>
                    <path d="M73 40 Q77 44 74 52 Q71 45 73 40Z" fill="#5b7cf6" opacity="0.75"/>
                </svg>
            </div>
            <div class="logo-text">
                <span class="abbr">ATRS</span>
                <span class="full">Academic Task &amp;<br>Record System</span>
            </div>
        </div>

        <!-- Headline -->
        <div class="headline">
            <span class="line-plain">Manage Your</span>
            <span class="line-gradient">Academic Life</span>
            <span class="line-plain">Smarter</span>
        </div>

        <!-- Subtitle -->
        <p class="subtitle">
            Track tasks, monitor deadlines, manage grades, and stay on top of your academic progress — all in one place.
        </p>

        <!-- CTA Buttons -->
        <div class="cta-row">
            <button class="btn-login" onclick="openModal('login')">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" y1="12" x2="3" y2="12"/>
                </svg>
                Log In
            </button>
            <button class="btn-register" onclick="openModal('register')">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <line x1="20" y1="8" x2="20" y2="14"/>
                    <line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
                Create Account
            </button>
        </div>

        <!-- Feature chips -->
        <div class="chips">
            <div class="chip">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#3d6fd4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
                Task Tracking
            </div>
            <div class="chip">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#7c5cbf" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10"/>
                    <line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6"  y1="20" x2="6"  y2="14"/>
                </svg>
                Grade Records
            </div>
            <div class="chip">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0ea5e9" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
                Deadline Alerts
            </div>
        </div>

    </div><!-- end .left -->

    <!-- ── RIGHT ── -->
    <div class="right">
        <div class="img-card">
            <div class="img-card-bg"></div>

            <!-- Badge top -->
            <div class="badge badge-top">
                <div class="badge-icon" style="background:#eff6ff">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#3d6fd4" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                </div>
                <div class="badge-text">
                    <span class="label">Tasks Done</span>
                    <span class="value" style="color:#3d6fd4">Keep it up!</span>
                </div>
            </div>

            <!-- Image -->
            <img src="learning.png" alt="Student remote learning illustration">

            <!-- Badge bottom -->
            <div class="badge badge-bottom">
                <div class="badge-icon" style="background:#f0fdf4">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"/>
                        <line x1="12" y1="20" x2="12" y2="4"/>
                        <line x1="6"  y1="20" x2="6"  y2="14"/>
                    </svg>
                </div>
                <div class="badge-text">
                    <span class="label">Grade Average</span>
                    <span class="value" style="color:#16a34a">Excellent!</span>
                </div>
            </div>

        </div>
    </div><!-- end .right -->

</div><!-- end .page -->

<!-- ══════════════════════════════
     LOGIN MODAL
══════════════════════════════ -->
<div class="modal-overlay" id="loginOverlay">
    <div class="modal">
        <button class="modal-close" onclick="closeModal('login')">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        <div class="modal-head">
            <div class="modal-logo-icon">
                <svg width="26" height="26" viewBox="0 0 80 80" fill="none">
                    <g transform="translate(40,40)">
                        <circle r="11" fill="#3d6fd4"/><circle r="6.5" fill="white"/>
                        <rect x="-3" y="-17" width="6" height="7" rx="1.5" fill="#3d6fd4"/>
                        <rect x="-3" y="10"  width="6" height="7" rx="1.5" fill="#3d6fd4"/>
                        <rect x="10"  y="-3" width="7" height="6" rx="1.5" fill="#3d6fd4"/>
                        <rect x="-17" y="-3" width="7" height="6" rx="1.5" fill="#3d6fd4"/>
                        <line x1="-1" y1="-1" x2="7" y2="-9" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                    </g>
                </svg>
            </div>
            <h2>Welcome Back</h2>
            <p>Sign in to your ATRS account</p>
        </div>

        <?php if ($register_success): ?>
        <div class="alert-success">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            Account created! You can now log in below.
        </div>
        <?php endif; ?>

        <?php if ($login_error): ?>
        <div class="alert-error">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <?= htmlspecialchars($login_error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="action" value="login">

            <div class="field">
                <label>Username or Email</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input type="text" name="username" placeholder="Enter your username or email"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
                </div>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input type="password" name="password" id="login_pw" placeholder="Enter your password" required>
                    <button type="button" class="pw-toggle" onclick="togglePw('login_pw',this)" tabindex="-1">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                    <polyline points="10 17 15 12 10 7"/>
                    <line x1="15" y1="12" x2="3" y2="12"/>
                </svg>
                Log In
            </button>
        </form>

        <div class="modal-switch">
            Don't have an account?
            <button onclick="switchModal('login','register')">Create one here →</button>
        </div>
    </div>
</div>

<!-- ══════════════════════════════
     REGISTER MODAL
══════════════════════════════ -->
<div class="modal-overlay" id="registerOverlay">
    <div class="modal">
        <button class="modal-close" onclick="closeModal('register')">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>

        <div class="modal-head">
            <div class="modal-logo-icon">
                <svg width="26" height="26" viewBox="0 0 80 80" fill="none">
                    <g transform="translate(40,40)">
                        <circle r="11" fill="#3d6fd4"/><circle r="6.5" fill="white"/>
                        <rect x="-3" y="-17" width="6" height="7" rx="1.5" fill="#3d6fd4"/>
                        <rect x="-3" y="10"  width="6" height="7" rx="1.5" fill="#3d6fd4"/>
                        <rect x="10"  y="-3" width="7" height="6" rx="1.5" fill="#3d6fd4"/>
                        <rect x="-17" y="-3" width="7" height="6" rx="1.5" fill="#3d6fd4"/>
                        <line x1="-1" y1="-1" x2="7" y2="-9" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
                    </g>
                </svg>
            </div>
            <h2>Create Account</h2>
            <p>Join ATRS and manage your academics</p>
        </div>

        <?php if ($register_error): ?>
        <div class="alert-error">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <?= htmlspecialchars($register_error) ?>
        </div>
        <?php endif; ?>

        <?php if (!$register_success): ?>
        <form method="POST" action="">
            <input type="hidden" name="action" value="register">

            <div class="field">
                <label>Username</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <input type="text" name="reg_username" placeholder="Choose a username"
                           value="<?= htmlspecialchars($_POST['reg_username'] ?? '') ?>" required>
                </div>
            </div>

            <div class="field">
                <label>Email Address</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input type="email" name="reg_email" placeholder="your@email.com"
                           value="<?= htmlspecialchars($_POST['reg_email'] ?? '') ?>" required>
                </div>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input type="password" name="reg_password" id="reg_pw"
                           placeholder="Min. 6 characters" required
                           oninput="checkStrength(this.value)">
                    <button type="button" class="pw-toggle" onclick="togglePw('reg_pw',this)" tabindex="-1">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                <div class="pw-hint" id="pw-strength"></div>
            </div>

            <div class="field">
                <label>Confirm Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input type="password" name="reg_password2" id="reg_pw2"
                           placeholder="Repeat your password" required
                           oninput="checkMatch()">
                    <button type="button" class="pw-toggle" onclick="togglePw('reg_pw2',this)" tabindex="-1">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                <div class="pw-hint" id="pw-match"></div>
            </div>

            <button type="submit" class="btn-submit">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <line x1="20" y1="8" x2="20" y2="14"/>
                    <line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
                Create Account
            </button>
        </form>
        <?php endif; ?>

        <div class="modal-switch">
            Already have an account?
            <button onclick="switchModal('register','login')">Sign in here →</button>
        </div>
    </div>
</div>

<script>
// ── Modal ──
function openModal(type) {
    document.getElementById(type + 'Overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeModal(type) {
    document.getElementById(type + 'Overlay').classList.remove('open');
    document.body.style.overflow = '';
}
function switchModal(from, to) {
    closeModal(from);
    setTimeout(() => openModal(to), 220);
}

document.querySelectorAll('.modal-overlay').forEach(o => {
    o.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('open');
            document.body.style.overflow = '';
        }
    });
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay.open').forEach(o => {
            o.classList.remove('open');
        });
        document.body.style.overflow = '';
    }
});

// Auto-open on load
window.addEventListener('DOMContentLoaded', () => {
    <?php if ($register_success): ?>   openModal('login');
    <?php elseif (!empty($login_error)): ?> openModal('login');
    <?php elseif (!empty($register_error)): ?> openModal('register');
    <?php endif; ?>
});

// ── Password show/hide ──
function togglePw(id, btn) {
    const inp = document.getElementById(id);
    const hidden = inp.type === 'password';
    inp.type = hidden ? 'text' : 'password';
    btn.innerHTML = hidden
        ? `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`
        : `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
}

// ── Password strength ──
function checkStrength(val) {
    const el = document.getElementById('pw-strength');
    if (!val) { el.innerHTML = ''; return; }
    if (val.length < 6) {
        el.style.color = '#ef4444';
        el.innerHTML = `<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg> Too short`;
    } else if (val.length < 10 || !/[0-9]/.test(val)) {
        el.style.color = '#f59e0b';
        el.innerHTML = `<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> Fair — add numbers`;
    } else {
        el.style.color = '#16a34a';
        el.innerHTML = `<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Strong password`;
    }
}

// ── Password match ──
function checkMatch() {
    const p1 = document.getElementById('reg_pw').value;
    const p2 = document.getElementById('reg_pw2').value;
    const el  = document.getElementById('pw-match');
    if (!p2) { el.innerHTML = ''; return; }
    if (p1 === p2) {
        el.style.color = '#16a34a';
        el.innerHTML = `<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> Passwords match`;
    } else {
        el.style.color = '#ef4444';
        el.innerHTML = `<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> Passwords do not match`;
    }
}
</script>

</body>
</html>