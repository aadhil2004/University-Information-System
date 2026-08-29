<?php
require_once 'auth.php';
$lid=$lecturer['id'];
$students=$conn->query("SELECT DISTINCT s.*,sub.subject_name,sub.subject_code FROM students s JOIN enrollments e ON e.student_id=s.id JOIN subjects sub ON e.subject_id=sub.id WHERE sub.lecturer_id=$lid ORDER BY s.full_name");
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Students — Lecturer | UniVerse</title>
<link rel="stylesheet" href="../assets/css/panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head><body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
    <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><h2>My Students</h2><p>Students enrolled in your subjects</p></div>
    <div class="topbar-actions"><button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button></div>
</div>
<div class="page-content">
    <div class="card">
        <div class="card-header"><div class="card-title">All My Students</div></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Photo</th><th>Student ID</th><th>Full Name</th><th>Subject</th><th>Email</th><th>Phone</th></tr></thead>
            <tbody>
            <?php while($s=$students->fetch_assoc()): ?>
            <tr>
                <td><?php if($s['image']&&file_exists('../uploads/students/'.$s['image'])): ?><img src="../uploads/students/<?=htmlspecialchars($s['image'])?>" class="table-avatar"><?php else: ?><span class="avatar-placeholder"><?=strtoupper(substr($s['full_name'],0,1))?></span><?php endif; ?></td>
                <td><span class="badge badge-blue"><?=htmlspecialchars($s['student_id'])?></span></td>
                <td><?=htmlspecialchars($s['full_name'])?></td>
                <td><span class="badge badge-gold"><?=htmlspecialchars($s['subject_code'])?></span> <span style="font-size:12px;"><?=htmlspecialchars($s['subject_name'])?></span></td>
                <td style="font-size:12px;"><?=htmlspecialchars($s['email'])?></td>
                <td><?=htmlspecialchars($s['phone'])?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table></div>
    </div>
</div></div>
</body></html>
