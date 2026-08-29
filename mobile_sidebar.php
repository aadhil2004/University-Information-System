<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
<script>
function openSidebar(){
    document.querySelector('.sidebar').classList.add('open');
    document.getElementById('sidebarOverlay').classList.add('open');
    document.body.style.overflow='hidden';
}
function closeSidebar(){
    document.querySelector('.sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('open');
    document.body.style.overflow='';
}
</script>
