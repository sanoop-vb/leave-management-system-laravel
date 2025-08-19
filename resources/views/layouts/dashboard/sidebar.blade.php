<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center">
        <div class="sidebar-brand-text mx-3">Seidor</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Charts -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-home"></i>
            <span>Homepage</span></a>
    </li>
    <li class="nav-item dropdown">
        <a class="dropdown-toggle nav-link" type="button" id="dropdownMenuButton" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-fw fa-home"></i><span class="ms-1 d-none d-sm-inline">Leave Management</span>
        </a>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">

            @can('has-permission', 'request_leave')
                <a class="dropdown-item" href="{{ route('leaves.create') }}">Request Leave </a>
            @endcan

            @can('has-permission', 'pending_leaves')
                <a class="dropdown-item" href="{{ route('leave.pending') }}">My leaves</a>
            @endcan

            @can('has-permission', 'get_users_leaves')
                <a class="dropdown-item" href="{{ route('leaves.index') }}">Manage leaves</a>
            @endcan

            @can('has-permission', 'users_leave_history')
                <a class="dropdown-item" href="{{ route('users.leaves') }}">Leave history</a>
            @endcan
        </ul>

    </li>

    @can('has-permission', 'user_list')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('users.create') }}">
                <i class="fas fa-fw fa-user"></i>
                <span>User Accounts</span></a>
        </li>
    @endcan

    @can('has-permission', 'list_roles')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('roles.index') }}">
                <i class="fas fa-fw fa-user"></i>
                <span>Roles</span></a>
        </li>
    @endcan

    <li class="nav-item">
        <a class="nav-link" href="{{ route('logout') }}">
            <i class="fas fa-fw fa-power-off"></i>
            <span>Logout</span></a>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <!-- Sidebar Message -->


</ul>
<!-- End of Sidebar -->
