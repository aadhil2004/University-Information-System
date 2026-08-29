<?php
require_once 'auth.php';
$sid=$student['id'];
$days=['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$tt=$conn->query("SELECT t.*,sub.subject_name,sub.subject_code,l.full_name as lecturer_name FROM timetable t JOIN subjects sub ON t.subject_id=sub.id LEFT JOIN lecturers l ON sub.lecturer_id=l.id JOIN enrollments e ON e.subject_id=sub.id WHERE e.student_id=$sid ORDER BY FIELD(t.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'),t.start_time");
$grid=[]; while($r=$tt->fetch_assoc()) $grid[$r['day_of_week']][]=$r;
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Timetable — Student | UniVerse</title>
<link rel="stylesheet" href="../assets/css/panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
.tt-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch;padding-bottom:8px;}
.tt-grid{display:grid;grid-template-columns:repeat(7,minmax(130px,1fr));gap:12px;min-width:780px;}
.tt-head{background:rgba(201,168,76,.12);color:var(--gold);padding:9px;text-align:center;border-radius:8px;font-weight:600;font-size:12px;margin-bottom:10px;}
.tt-slot{background:rgba(74,158,255,.08);border:1px solid rgba(74,158,255,.22);border-radius:8px;padding:10px;margin-bottom:7px;}
.tt-slot .code{color:var(--info);font-weight:700;font-size:12px;}
.tt-slot .name{color:rgba(255,255,255,.8);font-size:11px;margin:3px 0;}
.tt-slot .time{color:var(--muted);font-size:11px;}
.tt-slot .meta{color:var(--muted);font-size:10px;margin-top:3px;}
</style>
</head><body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
    <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><h2>My Timetable</h2><p>Your weekly class schedule</p></div>
    <div class="topbar-actions"><button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
</div>
<div class="page-content">
    <div class="card">
        <div class="card-header"><div class="card-title">Weekly Schedule</div><span style="font-size:12px;color:var(--muted);">← Scroll horizontally on mobile</span></div>
        <div class="tt-scroll"><div class="tt-grid">
            <?php foreach($days as $day): ?>
            <div>
                <div class="tt-head"><?=$day?></div>
                <?php if(!empty($grid[$day])): foreach($grid[$day] as $slot): ?>
                <div class="tt-slot">
                    <div class="code"><?=htmlspecialchars($slot['subject_code'])?></div>
                    <div class="name"><?=htmlspecialchars($slot['subject_name'])?></div>
                    <div class="time"><?=date('g:i A',strtotime($slot['start_time']))?> – <?=date('g:i A',strtotime($slot['end_time']))?></div>
                    <?php if($slot['room']): ?><div class="meta">📍 <?=htmlspecialchars($slot['room'])?></div><?php endif; ?>
                    <?php if($slot['lecturer_name']): ?><div class="meta">👤 <?=htmlspecialchars($slot['lecturer_name'])?></div><?php endif; ?>
                </div>
                <?php endforeach; else: ?>
                <div style="text-align:center;color:var(--muted);font-size:11px;padding:18px 0;">Free</div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div></div>
    </div>
    <div class="card">
        <div class="card-header"><div class="card-title">Schedule List View</div></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Day</th><th>Subject</th><th>Code</th><th>Time</th><th>Room</th><th>Lecturer</th></tr></thead>
            <tbody>
            <?php foreach($days as $day): if(!empty($grid[$day])): foreach($grid[$day] as $slot): ?>
            <tr>
                <td><span class="badge badge-blue"><?=$day?></span></td>
                <td><?=htmlspecialchars($slot['subject_name'])?></td>
                <td><span class="badge badge-gold"><?=htmlspecialchars($slot['subject_code'])?></span></td>
                <td style="white-space:nowrap;"><?=date('g:i A',strtotime($slot['start_time']))?> – <?=date('g:i A',strtotime($slot['end_time']))?></td>
                <td><?=htmlspecialchars($slot['room'])?></td>
                <td><?=htmlspecialchars($slot['lecturer_name']??'N/A')?></td>
            </tr>
            <?php endforeach; endif; endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div></div>
</body></html>
