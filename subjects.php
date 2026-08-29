<?php
require_once 'auth.php';
$lid=$lecturer['id'];
$subjects=$conn->query("SELECT s.*,(SELECT COUNT(*) FROM enrollments e WHERE e.subject_id=s.id) as enrolled_count FROM subjects s WHERE s.lecturer_id=$lid ORDER BY s.subject_name");
$rows=[]; while($s=$subjects->fetch_assoc()) $rows[]=$s;
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Subjects — Lecturer | UniVerse</title>
<link rel="stylesheet" href="../assets/css/panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head><body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
    <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><h2>My Subjects</h2><p>Subjects assigned to you</p></div>
    <div class="topbar-actions"><button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
</div>
<div class="page-content">
    <?php if(empty($rows)): ?>
    <div class="card" style="text-align:center;padding:60px;">
        <i class="fas fa-book" style="font-size:44px;color:var(--muted);display:block;margin-bottom:14px;"></i>
        <p style="color:var(--muted);">No subjects assigned yet. Please contact admin.</p>
    </div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px;">
    <?php foreach($rows as $s): ?>
    <div class="card" style="margin-bottom:0;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
            <span class="badge badge-gold"><?=htmlspecialchars($s['subject_code'])?></span>
            <span class="badge badge-blue"><?=$s['credits']?> Credits</span>
        </div>
        <h3 style="font-family:'Playfair Display',serif;font-size:17px;margin-bottom:8px;"><?=htmlspecialchars($s['subject_name'])?></h3>
        <p style="font-size:12px;color:var(--muted);margin-bottom:12px;"><?=htmlspecialchars(substr($s['description'],0,80)).(strlen($s['description'])>80?'...':'')?></p>
        <div style="display:flex;align-items:center;gap:8px;font-size:13px;"><i class="fas fa-user-graduate" style="color:var(--info);"></i><strong><?=$s['enrolled_count']?></strong>&nbsp;Students Enrolled</div>
    </div>
    <?php endforeach; ?>
    </div>
    <div class="card">
        <div class="card-header"><div class="card-title">Subject List</div></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Code</th><th>Subject Name</th><th>Credits</th><th>Students</th><th>Description</th></tr></thead>
            <tbody>
            <?php foreach($rows as $s): ?>
            <tr>
                <td><span class="badge badge-gold"><?=htmlspecialchars($s['subject_code'])?></span></td>
                <td><?=htmlspecialchars($s['subject_name'])?></td>
                <td><?=$s['credits']?></td>
                <td><span class="badge badge-blue"><?=$s['enrolled_count']?></span></td>
                <td style="font-size:12px;color:var(--muted);"><?=htmlspecialchars(substr($s['description'],0,60))?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
    <?php endif; ?>
</div></div>
</body></html>
