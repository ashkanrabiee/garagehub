<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}" href="{{ route('super-admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> داشبورد
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('super-admin.users.*') ? 'active' : '' }}" href="{{ route('super-admin.users.index') }}">
        <i class="bi bi-people"></i> کاربران
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('super-admin.workshops.*') ? 'active' : '' }}" href="{{ route('super-admin.workshops.index') }}">
        <i class="bi bi-shop"></i> تعمیرگاه‌ها
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('super-admin.plans.*') ? 'active' : '' }}" href="{{ route('super-admin.plans.index') }}">
        <i class="bi bi-card-list"></i> پلن‌ها
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('super-admin.reports') ? 'active' : '' }}" href="{{ route('super-admin.reports') }}">
        <i class="bi bi-graph-up"></i> گزارش‌ها
    </a>
</li>
