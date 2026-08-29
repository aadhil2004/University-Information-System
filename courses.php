<?php
require_once 'auth.php';
$sid=$student['id'];
$courses=$conn->query("SELECT e.*,sub.subject_name,sub.subject_code,sub.credits,sub.description,l.full_name as lecturer_name FROM enrollments e JOIN subjects sub ON e.subject_id=sub.id LEFT JOIN lecturers l ON sub.lecturer_id=l.id WHERE e.student_id=$sid ORDER BY sub.subject_name");
$rows=[]; while($c=$courses->fetch_assoc()) $rows[]=$c;
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Courses — Student | UniVerse</title>
<link rel="stylesheet" href="../assets/css/panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head><body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
    <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><h2>My Courses</h2><p>Enrolled subjects this semester</p></div>
    <div class="topbar-actions"><button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
</div>
<div class="page-content">
    <?php if(empty($rows)): ?>
    <div class="card" style="text-align:center;padding:60px;">
        <i class="fas fa-book" style="font-size:44px;color:var(--muted);display:block;margin-bottom:14px;"></i>
        <p style="color:var(--muted);">You are not enrolled in any courses yet. Please contact your administrator.</p>
    </div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px;">
    <?php foreach($rows as $c): ?>
    <div class="card" style="margin-bottom:0;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px;">
            <span class="badge badge-gold"><?=htmlspecialchars($c['subject_code'])?></span>
            <span class="badge badge-blue"><?=$c['credits']?> Credits</span>
        </div>
        <h3 style="font-family:'Playfair Display',serif;font-size:17px;margin-bottom:8px;"><?=htmlspecialchars($c['subject_name'])?></h3>
        <p style="font-size:12px;color:var(--muted);margin-bottom:12px;"><?=htmlspecialchars(substr($c['description'],0,80)).(strlen($c['description'])>80?'...':'')?></p>
        <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:var(--muted);"><i class="fas fa-chalkboard-teacher"></i><?=htmlspecialchars($c['lecturer_name']??'Unassigned')?></div>
        <div style="margin-top:8px;font-size:11px;color:var(--muted);">Enrolled: <?=date('M j, Y',strtotime($c['enrolled_date']))?></div>
    </div>
    <?php endforeach; ?>
    </div>
    <div class="card">
        <div class="card-header"><div class="card-title">All Enrolled Courses</div></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Code</th><th>Subject Name</th><th>Credits</th><th>Lecturer</th><th>Enrolled Date</th></tr></thead>
            <tbody>
            <?php foreach($rows as $c): ?>
            <tr>
                <td><span class="badge badge-gold"><?=htmlspecialchars($c['subject_code'])?></span></td>
                <td><?=htmlspecialchars($c['subject_name'])?></td>
                <td><?=$c['credits']?></td>
                <td><?=htmlspecialchars($c['lecturer_name']??'Unassigned')?></td>
                <td><?=date('M j, Y',strtotime($c['enrolled_date']))?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
    <?php endif; ?>
</div></div>
</body></html>
