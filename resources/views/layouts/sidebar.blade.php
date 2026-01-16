<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon ">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" width="40" height="40">
        </div>

        <div class="sidebar-brand-text mx-3"> DDUDCB </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!---
        Heading
    <div class="sidebar-heading">
        Interface
    </div>
-->

    <li class="nav-item">
        <a class="nav-link" href="{{ route('employees.index') }}">
            <i class="fas fa-fw fa-user-tie"></i>
            <span>Employees</span></a>
    </li>

    <?php
    /*
    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
            aria-expanded="true" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-user-tie"></i>
            <span>Employees</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Manage Employees:</h6>
                <a class="collapse-item" href="{{ route('employees.index') }}">List</a>
                <a class="collapse-item" href="{{ route('employees.create')}}">Register</a>
                <!--
                <a class="collapse-item" href="cards.html">Deactivated</a>
                -->
            </div>
        </div>
    </li>

   
    
    <!-- Nav Item - Utilities Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
            aria-expanded="true" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-calendar-check"></i>
            <span>Attendances</span>
        </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Manage Attendanes:</h6>
                <a class="collapse-item" href="utilities-color.html">List</a>
                <a class="collapse-item" href="utilities-border.html">Update</a>
                <a class="collapse-item" href="utilities-border.html">Report</a>
            </div>
        </div>
    </li>
*/
    ?>
    <!-- Divider -->
    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="{{ route('departments.index') }}">
            <i class="fas fa-fw fa-folder"></i>
            <span>Departments</span>
    </li>

    <hr class="sidebar-divider">
    <?php
    /*
 <li class="nav-item">
        <a class="nav-link" href="{{ route('leave.create') }}">
           <i class="fas fa-calendar-minus"></i>

                    <span>Request Leave</span>
    </li>

<!--
    <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="true" aria-controls="collapsePages">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>Departments</span>
                </a>
                <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Manage Departments:</h6>
                <a class="collapse-item" href="{{ route('departments.index') }}">List</a>
                <a class="collapse-item" href="{{ route('departments.create')}}">Register</a>
                       
                    </div>
                </div>
            </li>
        -->
    <!-- Heading -->
    <div class="sidebar-heading">
        Others
    </div>

    
    <!-- Nav Item  -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('attendance.scan') }}">
            <i class="fas fa-fw fa-camera"></i>
            <span>Scanner</span></a>
    </li>
*/
    ?>

    <li class="nav-item">
        <a class="nav-link" href=" {{ route('users.create') }}">
            <i class="fas fa-fw fa-user-lock"></i>
            <span>Admins</span></a>
    </li>

<li class="nav-item">
        <a class="nav-link" href="{{ route('feedback.reportform') }}">
            <i class="fas fa-fw fa-user-lock"></i>
            <span>Feedback Report</span></a>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <!-- Sidebar Message -->
    <!--
    <div class="sidebar-card d-none d-lg-flex">
        <img class="sidebar-card-illustration mb-2" src="img/undraw_rocket.svg" alt="...">
        <p class="text-center mb-2"><strong>Yeabsira Asaminew</strong> is the developer of this attendance system!</p>
        <a class="btn btn-success btn-sm" href="https://www.linkedin.com/in/yeabsira-asaminew/">Contact him.</a>
    </div>
-->

</ul>
<!-- End of Sidebar -->
