<?php
require_once 'auth.php';
$msg = ''; $error = '';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'])) {
    if ($_POST['action']==='add') {
        $lid  = sanitize($conn,$_POST['lecturer_id']);
        $name = sanitize($conn,$_POST['full_name']);
        $email= sanitize($conn,$_POST['email']);
        $phone= sanitize($conn,$_POST['phone']);
        $nic  = sanitize($conn,$_POST['nic']);
        $dept = sanitize($conn,$_POST['department']);
        $img  = '';
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);
            $img = 'lec_'.time().'.'.$ext;
            move_uploaded_file($_FILES['image']['tmp_name'],'../uploads/lecturers/'.$img);
        }
        $q = $conn->query("INSERT INTO lecturers (lecturer_id,full_name,email,phone,nic,image,department) VALUES ('$lid','$name','$email','$phone','$nic','$img','$dept')");
        if($q) $msg='Lecturer added successfully!'; else $error='Error: '.$conn->error;
    }
    if ($_POST['action']==='edit') {
        $id   = (int)$_POST['id'];
        $lid  = sanitize($conn,$_POST['lecturer_id']);
        $name = sanitize($conn,$_POST['full_name']);
        $email= sanitize($conn,$_POST['email']);
        $phone= sanitize($conn,$_POST['phone']);
        $nic  = sanitize($conn,$_POST['nic']);
        $dept = sanitize($conn,$_POST['department']);
        $img_sql='';
        if (!empty($_FILES['image']['name'])) {
            $ext = pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION);
            $img = 'lec_'.time().'.'.$ext;
            move_uploaded_file($_FILES['image']['tmp_name'],'../uploads/lecturers/'.$img);
            $img_sql=", image='$img'";
        }
        $conn->query("UPDATE lecturers SET lecturer_id='$lid',full_name='$name',email='$email',phone='$phone',nic='$nic',department='$dept'$img_sql WHERE id=$id");
        $msg='Lecturer updated!';
    }
}
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM lecturers WHERE id=".(int)$_GET['delete']);
    header('Location: lecturers.php?msg=deleted'); exit;
}
$lecturers = $conn->query("SELECT * FROM lecturers ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturers — Admin | UniVerse</title>
    <link rel="stylesheet" href="../assets/css/panel.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <button class="hamburger" onclick="openSidebar()"><i class="fas fa-bars"></i></button>
        <div class="topbar-title"><h2>Lecturers</h2><p>Manage all lecturer records</p></div>
        <div class="topbar-actions">
            <button class="btn btn-print no-print" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
            <button class="btn btn-gold no-print" onclick="openModal('addModal')"><i class="fas fa-plus"></i> Add Lecturer</button>
        </div>
    </div>
    <div class="page-content">
        <?php if($msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?=$msg?></div><?php endif; ?>
        <?php if($error): ?><div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?=$error?></div><?php endif; ?>
        <?php if(isset($_GET['msg'])&&$_GET['msg']==='deleted'): ?><div class="alert alert-info">Lecturer deleted.</div><?php endif; ?>

        <div class="card">
            <div class="card-header"><div><div class="card-title">All Lecturers</div><div class="card-subtitle">Full lecturer registry</div></div></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Photo</th><th>Lecturer ID</th><th>Full Name</th><th>Department</th><th>Email</th><th>Phone</th><th>NIC</th><th>Account</th><th class="no-print">Actions</th></tr></thead>
                    <tbody>
                    <?php while($l=$lecturers->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if($l['image']&&file_exists('../uploads/lecturers/'.$l['image'])): ?>
                            <img src="../uploads/lecturers/<?=htmlspecialchars($l['image'])?>" class="table-avatar">
                            <?php else: ?>
                            <span class="avatar-placeholder"><?=strtoupper(substr($l['full_name'],0,1))?></span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge badge-gold"><?=htmlspecialchars($l['lecturer_id'])?></span></td>
                        <td><?=htmlspecialchars($l['full_name'])?></td>
                        <td><?=htmlspecialchars($l['department'])?></td>
                        <td style="font-size:12px;"><?=htmlspecialchars($l['email'])?></td>
                        <td><?=htmlspecialchars($l['phone'])?></td>
                        <td><?=htmlspecialchars($l['nic'])?></td>
                        <td><span class="badge <?=$l['registered']?'badge-green':'badge-red' ?>"><?=$l['registered']?'Active':'Not Registered'?></span></td>
                        <td class="no-print" style="white-space:nowrap;">
                            <button class="btn btn-info btn-sm" onclick='openEdit(<?=json_encode($l)?>'><i class="fas fa-edit"></i></button>
                            <a href="?delete=<?=$l['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this lecturer?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal-overlay" id="addModal">
<div class="modal">
    <div class="modal-header"><div class="modal-title">Add New Lecturer</div><button class="modal-close" onclick="closeModal('addModal')"><i class="fas fa-times"></i></button></div>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="add">
        <div class="form-grid">
            <div class="form-group"><label>Lecturer ID</label><input type="text" name="lecturer_id" class="form-control" required placeholder="e.g. LEC001"></div>
            <div class="form-group"><label>Full Name</label><input type="text" name="full_name" class="form-control" required></div>
        </div>
        <div class="form-grid">
            <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
        </div>
        <div class="form-grid">
            <div class="form-group"><label>NIC</label><input type="text" name="nic" class="form-control" required></div>
            <div class="form-group"><label>Department</label><input type="text" name="department" class="form-control" placeholder="e.g. Computer Science"></div>
        </div>
        <div class="form-group"><label>Lecturer Photo</label><input type="file" name="image" class="form-control" accept="image/*"></div>
        <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;">
            <button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Cancel</button>
            <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Save Lecturer</button>
        </div>
    </form>
</div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
<div class="modal">
    <div class="modal-header"><div class="modal-title">Edit Lecturer</div><button class="modal-close" onclick="closeModal('editModal')"><i class="fas fa-times"></i></button></div>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" id="edit_id">
        <div class="form-grid">
            <div class="form-group"><label>Lecturer ID</label><input type="text" name="lecturer_id" id="edit_lid" class="form-control" required></div>
            <div class="form-group"><label>Full Name</label><input type="text" name="full_name" id="edit_name" class="form-control" required></div>
        </div>
        <div class="form-grid">
            <div class="form-group"><label>Email</label><input type="email" name="email" id="edit_email" class="form-control" required></div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" id="edit_phone" class="form-control"></div>
        </div>
        <div class="form-grid">
            <div class="form-group"><label>NIC</label><input type="text" name="nic" id="edit_nic" class="form-control" required></div>
            <div class="form-group"><label>Department</label><input type="text" name="department" id="edit_dept" class="form-control"></div>
        </div>
        <div class="form-group"><label>New Photo (optional)</label><input type="file" name="image" class="form-control" accept="image/*"></div>
        <div style="display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;">
            <button type="button" class="btn btn-outline" onclick="closeModal('editModal')">Cancel</button>
            <button type="submit" class="btn btn-gold"><i class="fas fa-save"></i> Update Lecturer</button>
        </div>
    </form>
</div>
</div>

<script>
function openModal(id){document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
function openEdit(l){
    document.getElementById('edit_id').value=l.id;
    document.getElementById('edit_lid').value=l.lecturer_id;
    document.getElementById('edit_name').value=l.full_name;
    document.getElementById('edit_email').value=l.email;
    document.getElementById('edit_phone').value=l.phone;
    document.getElementById('edit_nic').value=l.nic;
    document.getElementById('edit_dept').value=l.department;
    openModal('editModal');
}
if(new URLSearchParams(location.search).get('action')==='add') openModal('addModal');
</script>
</body>
</html>
