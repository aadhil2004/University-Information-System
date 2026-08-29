<?php
session_start();
if (isset($_SESSION['student_id'])) { header('Location: dashboard.php'); exit; }
require_once '../includes/db.php';
$error=''; $tab=isset($_GET['tab'])?$_GET['tab']:'login';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'])) {
    if ($_POST['action']==='login') {
        $uname=sanitize($conn,$_POST['username']); $pass=sanitize($conn,$_POST['password']);
        $r=$conn->query("SELECT * FROM students WHERE username='$uname' AND password='$pass' AND registered=1");
        if($r->num_rows>0){$s=$r->fetch_assoc();$_SESSION['student_id']=$s['id'];$_SESSION['student_name']=$s['full_name'];header('Location: dashboard.php');exit;}
        else $error='Invalid credentials.'; $tab='login';
    }
    if ($_POST['action']==='verify') {
        $sid=sanitize($conn,$_POST['student_id']); $name=sanitize($conn,$_POST['full_name']);
        $email=sanitize($conn,$_POST['email']); $phone=sanitize($conn,$_POST['phone']); $nic=sanitize($conn,$_POST['nic']);
        $r=$conn->query("SELECT * FROM students WHERE student_id='$sid' AND full_name='$name' AND email='$email' AND phone='$phone' AND nic='$nic'");
        if($r->num_rows>0){$s=$r->fetch_assoc();if($s['registered']){$error='Account exists. Please login.';$tab='register';}else{$_SESSION['pending_student_id']=$s['id'];header('Location: create_account.php');exit;}}
        else{$error='Details do not match our records.';$tab='register';}
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Portal — UniVerse</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{--navy:#0a1628;--blue:#2979c9;--blue-light:#5baaf0;--border:rgba(255,255,255,.08);}
body{font-family:'DM Sans',sans-serif;background:var(--navy);color:white;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 30% 50%,#0d2040 0%,transparent 60%),radial-gradient(ellipse at 70% 20%,#0a1930 0%,transparent 50%),var(--navy);z-index:0;}
.wrap{position:relative;z-index:1;width:100%;max-width:880px;background:rgba(13,31,60,.95);border:1px solid var(--border);border-radius:22px;overflow:hidden;box-shadow:0 40px 80px rgba(0,0,0,.5);display:flex;}
.left{flex:1;background:linear-gradient(135deg,rgba(41,121,201,.2),rgba(41,121,201,.04));padding:56px 44px;display:flex;flex-direction:column;justify-content:center;border-right:1px solid var(--border);}
.left .icon{font-size:46px;margin-bottom:22px;}
.left h1{font-family:'Playfair Display',serif;font-size:32px;font-weight:900;line-height:1.1;margin-bottom:14px;}
.left h1 span{color:var(--blue-light);}
.left p{color:rgba(255,255,255,.5);font-size:14px;line-height:1.7;}
.feat{display:flex;align-items:center;gap:10px;margin-top:16px;font-size:13px;color:rgba(255,255,255,.6);}
.feat i{color:var(--blue-light);width:16px;}
.right{flex:1;padding:50px 44px;}
.tabs{display:flex;margin-bottom:28px;background:rgba(255,255,255,.04);border-radius:12px;padding:4px;}
.tab-btn{flex:1;padding:10px;border:none;background:transparent;color:rgba(255,255,255,.5);font-family:'DM Sans',sans-serif;font-size:14px;font-weight:500;border-radius:9px;cursor:pointer;transition:all .2s;}
.tab-btn.active{background:var(--blue);color:white;}
.tab-content{display:none;}.tab-content.active{display:block;}
label{display:block;font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.45);margin-bottom:7px;font-weight:600;}
.fg{margin-bottom:16px;}.iw{position:relative;}
.iw i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,.3);font-size:14px;}
input{width:100%;padding:11px 14px 11px 42px;background:rgba(255,255,255,.05);border:1px solid var(--border);border-radius:10px;color:white;font-size:14px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s;-webkit-appearance:none;}
input:focus{border-color:var(--blue-light);}
.btn{width:100%;padding:13px;background:linear-gradient(135deg,var(--blue),var(--blue-light));color:white;font-size:15px;font-weight:700;border:none;border-radius:12px;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .2s;}
.btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(41,121,201,.4);}
.alert{padding:11px 14px;border-radius:10px;margin-bottom:18px;font-size:13px;display:flex;align-items:center;gap:8px;background:rgba(224,85,85,.1);border:1px solid rgba(224,85,85,.3);color:#f07070;}
.note{font-size:12px;color:rgba(255,255,255,.3);margin-top:14px;line-height:1.6;}
a.back{display:inline-flex;align-items:center;gap:7px;color:rgba(255,255,255,.35);text-decoration:none;font-size:13px;margin-top:22px;transition:color .2s;}
a.back:hover{color:var(--blue-light);}
@media(max-width:680px){.left{display:none;}.right{padding:36px 24px;}.wrap{max-width:420px;}}
</style>
</head><body>
<div class="wrap">
<div class="left">
    <div class="icon">🎓</div>
    <h1>Student <span>Portal</span></h1>
    <p>Access your academic world — courses, grades, timetable and more.</p>
    <div class="feat"><i class="fas fa-check"></i> View enrolled courses</div>
    <div class="feat"><i class="fas fa-check"></i> Check grades &amp; results</div>
    <div class="feat"><i class="fas fa-check"></i> View your timetable</div>
    <div class="feat"><i class="fas fa-check"></i> Receive messages</div>
    <div class="feat"><i class="fas fa-check"></i> Print your records</div>
</div>
<div class="right">
    <div class="tabs">
        <button class="tab-btn <?=$tab==='login'?'active':''?>" onclick="showTab('login',this)">Login</button>
        <button class="tab-btn <?=$tab==='register'?'active':''?>" onclick="showTab('register',this)">Create Account</button>
    </div>
    <?php if($error): ?><div class="alert"><i class="fas fa-exclamation-circle"></i> <?=htmlspecialchars($error)?></div><?php endif; ?>
    <div class="tab-content <?=$tab==='login'?'active':''?>" id="tab-login">
        <form method="POST">
            <input type="hidden" name="action" value="login">
            <div class="fg"><label>Username</label><div class="iw"><i class="fas fa-user"></i><input type="text" name="username" placeholder="Your username" required autocomplete="username"></div></div>
            <div class="fg"><label>Password</label><div class="iw"><i class="fas fa-lock"></i><input type="password" name="password" placeholder="Your password" required autocomplete="current-password"></div></div>
            <button type="submit" class="btn">Sign In</button>
            <p class="note">No account? Use "Create Account" tab with your student details provided by admin.</p>
        </form>
    </div>
    <div class="tab-content <?=$tab==='register'?'active':''?>" id="tab-register">
        <p style="color:rgba(255,255,255,.5);font-size:13px;margin-bottom:18px;">Enter the details exactly as provided by your administrator to verify your identity.</p>
        <form method="POST">
            <input type="hidden" name="action" value="verify">
            <div class="fg"><label>Student ID</label><div class="iw"><i class="fas fa-id-card"></i><input type="text" name="student_id" placeholder="e.g. STU001" required></div></div>
            <div class="fg"><label>Full Name</label><div class="iw"><i class="fas fa-user"></i><input type="text" name="full_name" placeholder="Exactly as registered" required></div></div>
            <div class="fg"><label>Email Address</label><div class="iw"><i class="fas fa-envelope"></i><input type="email" name="email" required></div></div>
            <div class="fg"><label>Phone Number</label><div class="iw"><i class="fas fa-phone"></i><input type="text" name="phone" required></div></div>
            <div class="fg"><label>NIC Number</label><div class="iw"><i class="fas fa-fingerprint"></i><input type="text" name="nic" required></div></div>
            <button type="submit" class="btn">Verify &amp; Continue</button>
        </form>
    </div>
    <a href="../index.php" class="back"><i class="fas fa-arrow-left"></i> Back to Home</a>
</div>
</div>
<script>
function showTab(t,btn){document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));document.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('active'));document.getElementById('tab-'+t).classList.add('active');btn.classList.add('active');}
</script>
</body></html>
