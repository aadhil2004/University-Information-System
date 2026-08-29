<?php
require_once 'auth.php';
$sid=$student['id'];
$msgs=$conn->query("SELECT m.*,CASE m.sender_type WHEN 'admin' THEN (SELECT full_name FROM admins WHERE id=m.sender_id) WHEN 'lecturer' THEN (SELECT full_name FROM lecturers WHERE id=m.sender_id) END as sender_name FROM messages m WHERE (m.receiver_type='student' AND m.receiver_id=$sid) OR m.receiver_type='all_students' OR m.receiver_type='all' ORDER BY m.sent_at DESC");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Messages — Student | UniVerse</title>
<link rel="stylesheet" href="../assets/css/panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head><body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
    <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><h2>Messages</h2><p>Messages from admin and lecturers</p></div>
    <div class="topbar-actions"><button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
</div>
<div class="page-content">
    <div class="card">
        <div class="card-header"><div class="card-title">Inbox</div></div>
        <?php $has=false; while($m=$msgs->fetch_assoc()): $has=true; ?>
        <div class="message-item">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
                <div style="flex:1;min-width:0;">
                    <div class="message-from">From: <strong><?=htmlspecialchars($m['sender_name']??'System')?></strong> <span class="badge badge-blue" style="font-size:10px;"><?=$m['sender_type']?></span></div>
                    <div class="message-subject"><?=htmlspecialchars($m['subject'])?></div>
                    <div style="font-size:13px;color:rgba(255,255,255,.7);line-height:1.5;margin-top:5px;"><?=nl2br(htmlspecialchars($m['message']))?></div>
                </div>
                <div class="message-time" style="flex-shrink:0;"><?=date('M j',strtotime($m['sent_at']))?><br><span style="font-size:10px;"><?=date('g:i A',strtotime($m['sent_at']))?></span></div>
            </div>
        </div>
        <?php endwhile; if(!$has): ?>
        <p style="color:var(--muted);text-align:center;padding:40px;"><i class="fas fa-inbox" style="font-size:36px;display:block;margin-bottom:12px;"></i>No messages yet.</p>
        <?php endif; ?>
    </div>
</div></div>
</body></html>
