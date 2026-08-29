<?php $current = basename($_SERVER['PHP_SELF']); ?>
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-title">Uni<span>Verse</span></div>
        <div class="logo-sub">Student Portal</div>
    </div>
    <div class="sidebar-user">
        <div class="sidebar-avatar">
            <?php if(!empty($student['image'])&&file_exists('../uploads/students/'.$student['image'])): ?>
            <img src="../uploads/students/<?=htmlspecialchars($student['image'])?>" alt="">
            <?php else: ?><?=strtoupper(substr($student['full_name'],0,1))?><?php endif; ?>
        </div>
        <div>
            <div class="sidebar-user-name"><?=htmlspecialchars($student['full_name'])?></div>
            <div class="sidebar-user-role"><?=htmlspecialchars($student['student_id'])?></div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">My Portal</div>
        <a href="dashboard.php" class="nav-item <?=$current==='dashboard.php'?'active':''?>" onclick="closeSidebar()"><i class="fas fa-home"></i> Dashboard</a>
        <a href="profile.php"   class="nav-item <?=$current==='profile.php'?'active':''?>"   onclick="closeSidebar()"><i class="fas fa-user"></i> My Profile</a>
        <a href="courses.php"   class="nav-item <?=$current==='courses.php'?'active':''?>"   onclick="closeSidebar()"><i class="fas fa-book"></i> My Courses</a>
        <a href="timetable.php" class="nav-item <?=$current==='timetable.php'?'active':''?>" onclick="closeSidebar()"><i class="fas fa-calendar-alt"></i> Timetable</a>
        <a href="grades.php"    class="nav-item <?=$current==='grades.php'?'active':''?>"    onclick="closeSidebar()"><i class="fas fa-star"></i> My Grades</a>
        <a href="messages.php"  class="nav-item <?=$current==='messages.php'?'active':''?>"  onclick="closeSidebar()"><i class="fas fa-envelope"></i> Messages</a>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>
<?php include '../includes/mobile_sidebar.php'; ?>
