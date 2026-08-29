<?php
require_once 'auth.php';
$sid=$student['id'];
$enrolled_count=$conn->query("SELECT COUNT(*) as c FROM enrollments WHERE student_id=$sid")->fetch_assoc()['c'];
$grades_count=$conn->query("SELECT COUNT(*) as c FROM grades WHERE student_id=$sid")->fetch_assoc()['c'];
$msg_count=$conn->query("SELECT COUNT(*) as c FROM messages WHERE (receiver_type='student' AND receiver_id=$sid) OR receiver_type='all_students' OR receiver_type='all'")->fetch_assoc()['c'];
$recent_grades=$conn->query("SELECT g.*,sub.subject_name,sub.subject_code FROM grades g JOIN subjects sub ON g.subject_id=sub.id WHERE g.student_id=$sid ORDER BY g.graded_at DESC LIMIT 5");
$recent_msgs=$conn->query("SELECT m.*,CASE m.sender_type WHEN 'admin' THEN (SELECT full_name FROM admins WHERE id=m.sender_id) WHEN 'lecturer' THEN (SELECT full_name FROM lecturers WHERE id=m.sender_id) END as sender_name FROM messages m WHERE (m.receiver_type='student' AND m.receiver_id=$sid) OR m.receiver_type='all_students' OR m.receiver_type='all' ORDER BY m.sent_at DESC LIMIT 4");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Student | UniVerse</title>
<link rel="stylesheet" href="../assets/css/panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head><body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
    <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title">
        <h2>Welcome, <?=htmlspecialchars(explode(' ',$student['full_name'])[0])?> 👋</h2>
        <p><?=date('l, F j, Y')?></p>
    </div>
    <div class="topbar-actions"><button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
</div>
<div class="page-content">
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-book"></i></div><div class="stat-info"><div class="stat-num"><?=$enrolled_count?></div><div class="stat-label">Enrolled Courses</div></div></div>
        <div class="stat-card"><div class="stat-icon gold"><i class="fas fa-star"></i></div><div class="stat-info"><div class="stat-num"><?=$grades_count?></div><div class="stat-label">Grades Received</div></div></div>
        <div class="stat-card"><div class="stat-icon green"><i class="fas fa-envelope"></i></div><div class="stat-info"><div class="stat-num"><?=$msg_count?></div><div class="stat-label">Messages</div></div></div>
        <div class="stat-card"><div class="stat-icon red"><i class="fas fa-id-card"></i></div><div class="stat-info"><div class="stat-num" style="font-size:16px;padding-top:4px;"><?=htmlspecialchars($student['student_id'])?></div><div class="stat-label">Student ID</div></div></div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;" class="two-col-grid">
        <div class="card">
            <div class="card-header"><div><div class="card-title">Recent Grades</div></div><a href="grades.php" class="btn btn-outline btn-sm">View All</a></div>
            <?php $has=false; while($g=$recent_grades->fetch_assoc()): $has=true; ?>
            <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);">
                <div><div style="font-weight:600;font-size:13px;"><?=htmlspecialchars($g['subject_name'])?></div><div style="font-size:11px;color:var(--muted);"><?=htmlspecialchars($g['test_name'])?></div></div>
                <div style="text-align:right;"><span class="badge <?=$g['grade']==='F'?'badge-red':'badge-green' ?>"><?=$g['grade']?></span><div style="font-size:11px;color:var(--muted);margin-top:3px;"><?=$g['marks']?>/100</div></div>
            </div>
            <?php endwhile; if(!$has): ?><p style="color:var(--muted);font-size:13px;text-align:center;padding:20px 0;">No grades yet.</p><?php endif; ?>
        </div>
        <div class="card">
            <div class="card-header"><div><div class="card-title">Recent Messages</div></div><a href="messages.php" class="btn btn-outline btn-sm">View All</a></div>
            <?php $has2=false; while($m=$recent_msgs->fetch_assoc()): $has2=true; ?>
            <div class="message-item" style="margin-bottom:8px;">
                <div class="message-from">From: <?=htmlspecialchars($m['sender_name']??'System')?></div>
                <div class="message-subject"><?=htmlspecialchars($m['subject'])?></div>
                <div class="message-time"><?=date('M j, g:i A',strtotime($m['sent_at']))?></div>
            </div>
            <?php endwhile; if(!$has2): ?><p style="color:var(--muted);font-size:13px;text-align:center;padding:20px 0;">No messages yet.</p><?php endif; ?>
        </div>
    </div>
</div></div>
</body></html>
