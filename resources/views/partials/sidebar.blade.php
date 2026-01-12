<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : 'collapsed' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('admin.pendakian') ? 'active' : 'collapsed' }}" href="{{ route('admin.pendakian.index') }}">
                <i class="bi bi-journal-bookmark"></i>
                <span>Data Booking</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('#') ? 'active' : 'collapsed' }}" href="#">
                <i class="bi bi-calendar-check"></i>
                <span>Kuota Pendakian</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('#') ? 'active' : 'collapsed' }}" href="#">
                <i class="bi bi-geo-alt-fill"></i>
                <span>Gunung & Jalur</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ Request::routeIs('admin.management.users') ? 'active' : 'collapsed' }}" href="{{ route('admin.management.users') }}">
                <i class="bi bi-people-fill"></i>
                <span>Management User</span>
            </a>
        </li>

    </ul>
</aside>
<!-- End Sidebar -->
