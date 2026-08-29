<?php
session_start();
if (!isset($_SESSION['pending_student_id'])) { header('Location: index.php'); exit; }
require_once '../includes/db.php';
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $uname=sanitize($conn,$_POST['username']); $pass=sanitize($conn,$_POST['password']); $pass2=sanitize($conn,$_POST['password2']);
    if($pass!==$pass2){$error='Passwords do not match.';}
    elseif(strlen($uname)<3){$error='Username must be at least 3 characters.';}
    elseif(strlen($pass)<4){$error='Password must be at least 4 characters.';}
    else{$check=$conn->query("SELECT id FROM students WHERE username='$uname'");
        if($check->num_rows>0) $error='Username already taken.';
        else{$sid=$_SESSION['pending_student_id'];$conn->query("UPDATE students SET username='$uname',password='$pass',registered=1 WHERE id=$sid");unset($_SESSION['pending_student_id']);header('Location: index.php?tab=login');exit;}}
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account — UniVerse</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'DM Sans',sans-serif;background:#0a1628;color:white;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 50% 50%,#0d2040 0%,transparent 70%),#0a1628;z-index:0;}
.box{position:relative;z-index:1;background:rgba(13,31,60,.95);border:1px solid rgba(255,255,255,.08);border-radius:22px;padding:48px 40px;width:100%;max-width:460px;box-shadow:0 40px 80px rgba(0,0,0,.5);}
.icon{font-size:38px;margin-bottom:14px;}
h2{font-family:'Playfair Display',serif;font-size:24px;margin-bottom:5px;}
p.sub{color:rgba(255,255,255,.4);font-size:13px;margin-bottom:26px;}
.ok{background:rgba(41,201,126,.1);border:1px solid rgba(41,201,126,.3);color:#5af0b4;padding:11px 14px;border-radius:10px;font-size:13px;margin-bottom:18px;}
.alert{padding:11px 14px;border-radius:10px;margin-bottom:18px;font-size:13px;display:flex;align-items:center;gap:8px;background:rgba(224,85,85,.1);border:1px solid rgba(224,85,85,.3);color:#f07070;}
label{display:block;font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:7px;}
.fg{margin-bottom:16px;}.iw{position:relative;}
.iw i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.3);font-size:14px;}
input{width:100%;padding:11px 14px 11px 42px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:10px;color:white;font-size:14px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s;-webkit-appearance:none;}
input:focus{border-color:#5baaf0;}
.btn{width:100%;padding:13px;background:linear-gradient(135deg,#2979c9,#5baaf0);color:white;font-size:15px;font-weight:700;border:none;border-radius:12px;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .2s;}
.btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(41,121,201,.4);}
a{color:#5baaf0;text-decoration:none;font-size:13px;}
</style>
</head><body>
<div class="box">
    <div class="icon">🔐</div>
    <h2>Create Your Account</h2>
    <p class="sub">Identity verified! Choose your login credentials.</p>
    <div class="ok"><i class="fas fa-check-circle"></i> &nbsp;Your details have been verified successfully.</div>
    <?php if($error): ?><div class="alert"><i class="fas fa-exclamation-circle"></i> <?=htmlspecialchars($error)?></div><?php endif; ?>
    <form method="POST">
        <div class="fg"><label>Username</label><div class="iw"><i class="fas fa-user"></i><input type="text" name="username" placeholder="Choose a username" required minlength="3" autocomplete="username"></div></div>
        <div class="fg"><label>Password</label><div class="iw"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="Choose a password" required minlength="4" autocomplete="new-password"></div></div>
        <div class="fg"><label>Confirm Password</label><div class="iw"><i class="fas fa-lock"></i><input type="password" name="password2" placeholder="Repeat password" required autocomplete="new-password"></div></div>
        <button type="submit" class="btn">Create Account &amp; Login</button>
    </form>
    <p style="margin-top:20px;text-align:center;"><a href="index.php">← Back to Login</a></p>
</div>
</body></html>
