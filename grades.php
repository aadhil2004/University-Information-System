<?php
require_once 'auth.php';
$sid=$student['id'];
$grades=$conn->query("SELECT g.*,sub.subject_name,sub.subject_code,l.full_name as lecturer_name FROM grades g JOIN subjects sub ON g.subject_id=sub.id JOIN lecturers l ON g.lecturer_id=l.id WHERE g.student_id=$sid ORDER BY sub.subject_name,g.graded_at DESC");
$rows=[]; while($g=$grades->fetch_assoc()) $rows[]=$g;
$total_marks=0; $count=count($rows);
foreach($rows as $r) $total_marks+=$r['marks'];
$avg=$count>0?round($total_marks/$count,1):0;
$avg_grade=$count>0?getGrade($avg):'N/A';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Grades — Student | UniVerse</title>
<link rel="stylesheet" href="../assets/css/panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head><body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
    <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><h2>My Grades</h2><p>Results and academic performance</p></div>
    <div class="topbar-actions"><button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
</div>
<div class="page-content">
    <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);">
        <div class="stat-card"><div class="stat-icon gold"><i class="fas fa-star"></i></div><div class="stat-info"><div class="stat-num"><?=$count?></div><div class="stat-label">Total Grades</div></div></div>
        <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-chart-line"></i></div><div class="stat-info"><div class="stat-num"><?=$avg?>%</div><div class="stat-label">Average Marks</div></div></div>
        <div class="stat-card"><div class="stat-icon green"><i class="fas fa-graduation-cap"></i></div><div class="stat-info"><div class="stat-num"><?=$avg_grade?></div><div class="stat-label">Average Grade</div></div></div>
    </div>
    <div class="card">
        <div class="card-header"><div class="card-title">All Results</div></div>
        <?php if(empty($rows)): ?>
        <p style="color:var(--muted);text-align:center;padding:40px;">No grades recorded yet.</p>
        <?php else: ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Subject</th><th>Code</th><th>Test / Exam</th><th>Marks</th><th>Grade</th><th>Lecturer</th><th>Remarks</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach($rows as $g): ?>
            <tr>
                <td><?=htmlspecialchars($g['subject_name'])?></td>
                <td><span class="badge badge-gold"><?=htmlspecialchars($g['subject_code'])?></span></td>
                <td><?=htmlspecialchars($g['test_name'])?></td>
                <td>
                    <strong><?=$g['marks']?>/100</strong>
                    <div style="width:70px;height:3px;background:rgba(255,255,255,.1);border-radius:3px;margin-top:4px;"><div style="width:<?=$g['marks']?>%;height:3px;border-radius:3px;background:<?=$g['marks']>=50?'var(--success)':'var(--danger)'?>;"></div></div>
                </td>
                <td><?php $bc=$g['grade']==='F'?'badge-red':($g['grade'][0]==='A'?'badge-green':'badge-gold'); ?><span class="badge <?=$bc?>"><?=$g['grade']?></span></td>
                <td><?=htmlspecialchars($g['lecturer_name'])?></td>
                <td style="font-size:12px;color:var(--muted);"><?=htmlspecialchars($g['remarks'])?></td>
                <td style="white-space:nowrap;"><?=date('M j, Y',strtotime($g['graded_at']))?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </div>
</div></div>
</body></html>
