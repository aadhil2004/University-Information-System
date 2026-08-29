<?php
require_once 'auth.php';
$msg=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'])) {
    if ($_POST['action']==='add') {
        $sid=(int)$_POST['student_id']; $subid=(int)$_POST['subject_id'];
        $q=$conn->query("INSERT IGNORE INTO enrollments (student_id,subject_id) VALUES ($sid,$subid)");
        if($q) $msg='Student enrolled successfully!'; else $error='Error: '.$conn->error;
    }
}
if (isset($_GET['delete'])) { $conn->query("DELETE FROM enrollments WHERE id=".(int)$_GET['delete']); header('Location: enrollments.php?msg=deleted'); exit; }
$enrollments=$conn->query("SELECT e.*,s.full_name as student_name,s.student_id as stu_id,sub.subject_name,sub.subject_code FROM enrollments e JOIN students s ON e.student_id=s.id JOIN subjects sub ON e.subject_id=sub.id ORDER BY e.enrolled_date DESC");
$students_list=$conn->query("SELECT id,full_name,student_id FROM students ORDER BY full_name");
$subjects_list=$conn->query("SELECT id,subject_name,subject_code FROM subjects ORDER BY subject_name");
$stus=[]; while($s=$students_list->fetch_assoc()) $stus[]=$s;
$subs=[]; while($s=$subjects_list->fetch_assoc()) $subs[]=$s;
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Enrollments — Admin | UniVerse</title>
<link rel="stylesheet" href="../assets/css/panel.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head><body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
<div class="topbar">
    <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
    <div class="topbar-title"><h2>Enrollments</h2><p>Manage student subject enrollments</p></div>
    <div class="topbar-actions">
        <button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
        <button class="btn btn-gold no-print" onclick="openModal('addModal')"><i class="fas fa-plus"></i> Enroll Student</button>
    </div>
</div>
<div class="page-content">
    <?php if($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?=$msg?></div><?php endif; ?>
    <?php if($error): ?><div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?=$error?></div><?php endif; ?>
    <?php if(isset($_GET['msg'])): ?><div class="alert alert-info">Enrollment removed.</div><?php endif; ?>
    <div class="card">
        <div class="card-header"><div class="card-title">All Enrollments</div></div>
        <div class="table-wrap"><table>
            <thead><tr><th>Student</th><th>Student ID</th><th>Subject</th><th>Code</th><th>Enrolled Date</th><th class="no-print">Actions</th></tr></thead>
            <tbody>
            <?php while($e=$enrollments->fetch_assoc()): ?>
            <tr>
                <td><?=htmlspecialchars($e['student_name'])?></td>
                <td><span class="badge badge-blue"><?=htmlspecialchars($e['stu_id'])?></span></td>
                <td><?=htmlspecialchars($e['subject_name'])?></td>
                <td><span class="badge badge-gold"><?=htmlspecialchars($e['subject_code'])?></span></td>
                <td><?=date('M j, Y',strtotime($e['enrolled_date']))?></td>
                <td class="no-print"><a href="?delete=<?=$e['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Remove enrollment?')"><i class="fas fa-trash"></i></a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table></div>
    </div>
</div></div>

<div class="modal-overlay" id="addModal"><div class="modal">
    <div class="modal-header"><div class="modal-title">Enroll Student in Subject</div><button class="modal-close" onclick="closeModal('addModal')"><i class="fas fa-times"></i></button></div>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="form-group"><label>Select Student</label>
            <select name="student_id" class="form-control" required><option value="">-- Select Student --</option>
            <?php foreach($stus as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['full_name'])?> (<?=htmlspecialchars($s['student_id'])?>)</option><?php endforeach; ?>
            </select></div>
        <div class="form-group"><label>Select Subject</label>
            <select name="subject_id" class="form-control" required><option value="">-- Select Subject --</option>
            <?php foreach($subs as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['subject_name'])?> (<?=htmlspecialchars($s['subject_code'])?>)</option><?php endforeach; ?>
            </select></div>
        <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;">
            <button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Cancel</button>
            <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Enroll</button>
        </div>
    </form>
</div></div>
<script>
function openModal(id){document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
if(new URLSearchParams(location.search).get('action')==='add') openModal('addModal');
</script>
</body></html>
