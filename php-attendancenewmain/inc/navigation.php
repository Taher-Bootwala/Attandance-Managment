<nav class="navbar navbar-expand-lg sticky-top" style="background-color: rgba(61, 128, 228, 1); border-radius: 10px margin:100px" data-bs-theme="dark ">
    <div class="container-fluid">
        <p style="margin: 5px; padding: 8px 12px; transition: all 0.3s; cursor: pointer; border-radius: 5px; " class="navbar-brand text-white" href="#">Attendance Management System</p>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Changed me-auto → ms-auto -->
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item" >
                    <a class="nav-link <?= (isset($page)) && $page == 'home' ? 'active' : '' ?> text-white" href="./">Home</a>
                </li>
                <li class="nav-item" >
                    <a class="nav-link <?= (isset($page)) && $page == 'class_list' ? 'active' : '' ?> text-white" href="./?page=class_list">Classes</a>
                </li>
                <li class="nav-item" >
                    <a class="nav-link <?= (isset($page)) && $page == 'student_list' ? 'active' : '' ?> text-white" href="./?page=student_list">Students</a>
                </li>
                <li class="nav-item" >
                    <a class="nav-link <?= (isset($page)) && $page == 'attendance' ? 'active' : '' ?> text-white" href="./?page=attendance">Attendance</a>
                </li>
                <li class="nav-item" >
                    <a class="nav-link <?= (isset($page)) && $page == 'attendance_report' ? 'active' : '' ?> text-white" href="./?page=attendance_report">Report</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
