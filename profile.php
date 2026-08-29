<?php require_once 'auth.php'; ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile — Student | UniVerse</title>
<link rel="stylesheet" href="../assets/css/panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head><body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
    <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><h2>My Profile</h2><p>Your personal information</p></div>
    <div class="topbar-actions"><button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
</div>
<div class="page-content">
    <div class="card" style="max-width:680px;">
        <div style="display:flex;align-items:center;gap:24px;margin-bottom:28px;flex-wrap:wrap;">
            <div style="width:90px;height:90px;border-radius:18px;overflow:hidden;background:rgba(201,168,76,.15);display:flex;align-items:center;justify-content:center;font-size:36px;font-weight:700;color:var(--gold);flex-shrink:0;">
                <?php if(!empty($student['image'])&&file_exists('../uploads/students/'.$student['image'])): ?>
                <img src="../uploads/students/<?=htmlspecialchars($student['image'])?>" style="width:100%;height:100%;object-fit:cover;">
                <?php else: echo strtoupper(substr($student['full_name'],0,1)); endif; ?>
            </div>
            <div>
                <h2 style="font-family:'Playfair Display',serif;font-size:24px;"><?=htmlspecialchars($student['full_name'])?></h2>
                <div style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;">
                    <span class="badge badge-blue"><?=htmlspecialchars($student['student_id'])?></span>
                    <span class="badge badge-green">Active Student</span>
                </div>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
            <?php $fields=[['Student ID',$student['student_id']],['Full Name',$student['full_name']],['Email Address',$student['email']],['Phone Number',$student['phone']],['NIC Number',$student['nic']],['Username',$student['username']],['Registered On',date('F j, Y',strtotime($student['created_at']))],['Account Status','Active']]; ?>
            <?php foreach($fields as [$label,$val]): ?>
            <div><div style="font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);margin-bottom:5px;"><?=$label?></div><div style="font-weight:600;"><?=$label==='Account Status'?'<span class="badge badge-green">'.$val.'</span>':htmlspecialchars($val)?></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</div></div>
</body></html>
