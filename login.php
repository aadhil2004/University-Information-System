<?php
session_start();
require_once '../includes/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($conn, $_POST['username']);
    $password = sanitize($conn, $_POST['password']);
    $result = $conn->query("SELECT * FROM admins WHERE username='$username' AND password='$password'");
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — UniVerse</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        :root{--navy:#0a1628;--gold:#c9a84c;--gold-light:#e8c876;--border:rgba(255,255,255,.08);}
        body{font-family:'DM Sans',sans-serif;background:var(--navy);color:white;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
        body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 30% 50%,#1a2d4d 0%,transparent 60%),radial-gradient(ellipse at 70% 20%,#162038 0%,transparent 50%),var(--navy);z-index:0;}
        .wrap{position:relative;z-index:1;display:flex;width:100%;max-width:860px;background:rgba(13,31,60,.95);border:1px solid var(--border);border-radius:22px;overflow:hidden;box-shadow:0 40px 80px rgba(0,0,0,.5);}
        .left{flex:1;background:linear-gradient(135deg,rgba(201,168,76,.14),rgba(201,168,76,.04));padding:56px 44px;display:flex;flex-direction:column;justify-content:center;border-right:1px solid var(--border);}
        .left .icon{font-size:44px;margin-bottom:22px;}
        .left h1{font-family:'Playfair Display',serif;font-size:32px;font-weight:900;line-height:1.1;margin-bottom:14px;}
        .left h1 span{color:var(--gold);}
        .left p{color:rgba(255,255,255,.5);font-size:14px;line-height:1.7;margin-bottom:6px;}
        .feat{display:flex;align-items:center;gap:10px;margin-top:16px;font-size:13px;color:rgba(255,255,255,.6);}
        .feat i{color:var(--gold);width:16px;}
        .right{flex:1;padding:56px 44px;}
        .right h2{font-family:'Playfair Display',serif;font-size:24px;margin-bottom:5px;}
        .right .sub{color:rgba(255,255,255,.4);font-size:13px;margin-bottom:32px;}
        label{display:block;font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:7px;font-weight:600;}
        .fg{margin-bottom:18px;}
        .iw{position:relative;}
        .iw i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.3);font-size:14px;}
        input{width:100%;padding:12px 14px 12px 42px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:11px;color:white;font-size:14px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s;-webkit-appearance:none;}
        input:focus{border-color:var(--gold);background:rgba(201,168,76,.05);}
        .btn{width:100%;padding:13px;background:linear-gradient(135deg,var(--gold),var(--gold-light));color:#0a1628;font-size:15px;font-weight:700;border:none;border-radius:12px;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .2s;margin-top:6px;}
        .btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(201,168,76,.3);}
        .alert{background:rgba(224,85,85,.1);border:1px solid rgba(224,85,85,.3);color:#f07070;border-radius:10px;padding:12px 16px;margin-bottom:20px;font-size:13px;display:flex;align-items:center;gap:8px;}
        .back{display:inline-flex;align-items:center;gap:7px;color:rgba(255,255,255,.35);text-decoration:none;font-size:13px;margin-top:22px;transition:color .2s;}
        .back:hover{color:var(--gold);}
        @media(max-width:680px){.left{display:none;}.right{padding:40px 28px;}.wrap{max-width:420px;}}
    </style>
</head>
<body>
<div class="wrap">
    <div class="left">
        <div class="icon">🛡️</div>
        <h1>Admin <span>Control</span><br>Center</h1>
        <p>Manage the entire university system from one powerful dashboard.</p>
        <div class="feat"><i class="fas fa-check"></i> Student &amp; Lecturer Management</div>
        <div class="feat"><i class="fas fa-check"></i> Timetable Creation</div>
        <div class="feat"><i class="fas fa-check"></i> Grade Monitoring</div>
        <div class="feat"><i class="fas fa-check"></i> Messaging System</div>
    </div>
    <div class="right">
        <h2>Welcome Back</h2>
        <p class="sub">Sign in to your admin account</p>
        <?php if($error): ?>
        <div class="alert"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="fg">
                <label>Username</label>
                <div class="iw"><i class="fas fa-user"></i><input type="text" name="username" placeholder="Enter admin username" required autocomplete="username"></div>
            </div>
            <div class="fg">
                <label>Password</label>
                <div class="iw"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="Enter password" required autocomplete="current-password"></div>
            </div>
            <button type="submit" class="btn">Sign In to Admin Panel</button>
        </form>
        <a href="../index.php" class="back"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>
</div>
</body>
</html>
