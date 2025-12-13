<!-- Sidebar -->
<nav id="sidebar" class="bg-light border-end vh-100 position-fixed" style="width: 250px;">
    <div class="sidebar-header text-center py-4 border-bottom">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-dark fw-bold">
            <img src="{{ asset('images/CIIFI_logo.png') }}" alt="CIIFI Logo" class="mb-2" style="height: 40px;">
            <!-- <div>CIIFI</div> -->
        </a>
    </div>

    <ul class="nav flex-column mt-3 px-2">
        <li class="nav-item">
            <a href="{{ route('dashboard') }}" 
               class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold bg-secondary text-white' : 'text-dark' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('partners.index') }}" 
               class="nav-link {{ request()->routeIs('partners.*') ? 'active fw-bold bg-secondary text-white' : 'text-dark' }}">
                <i class="bi bi-people me-2"></i> Partners
            </a>
        </li>
        <!-- <li class="nav-item">
            <a href="{{ route('programs.index') }}" 
               class="nav-link {{ request()->routeIs('programs.*') ? 'active fw-bold bg-secondary text-white' : 'text-dark' }}">
                <i class="bi bi-journal-text me-2"></i> Programs
            </a>
        </li> -->
        <!-- <li class="nav-item">
            <a href="{{ route('events.index') }}" 
               class="nav-link {{ request()->routeIs('events.*') ? 'active fw-bold bg-secondary text-white' : 'text-dark' }}">
                <i class="bi bi-calendar-event me-2"></i> Events
            </a>
        </li> -->
        <li class="nav-item">
            <a href="{{ route('volunteers.index') }}" 
               class="nav-link {{ request()->routeIs('volunteers.*') ? 'active fw-bold bg-secondary text-white' : 'text-dark' }}">
                <i class="bi bi-people me-2"></i> Volunteers
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('donations.index') }}" 
               class="nav-link {{ request()->routeIs('donations.*') ? 'active fw-bold bg-secondary text-white' : 'text-dark' }}">
                <i class="bi bi-currency-dollar me-2"></i> Donations
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('blogs.index') }}" 
               class="nav-link {{ request()->routeIs('blogs.*') ? 'active fw-bold bg-secondary text-white' : 'text-dark' }}">
                <i class="bi bi-journal me-2"></i> Blog
            </a>
        </li>

        <li class="nav-item mt-3 border-top pt-3">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="nav-link text-danger">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</nav>
