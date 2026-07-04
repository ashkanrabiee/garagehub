<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">
        <i class="bi bi-speedometer2"></i> داشبورد
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('customer.vehicles.*') ? 'active' : '' }}" href="{{ route('customer.vehicles.index') }}">
        <i class="bi bi-car-front"></i> خودروهای من
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('customer.appointments.*') ? 'active' : '' }}" href="{{ route('customer.appointments.index') }}">
        <i class="bi bi-calendar-check"></i> نوبت‌ها
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('customer.repairs.*') ? 'active' : '' }}" href="{{ route('customer.repairs.index') }}">
        <i class="bi bi-wrench"></i> تعمیرات
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('customer.invoices.*') ? 'active' : '' }}" href="{{ route('customer.invoices.index') }}">
        <i class="bi bi-receipt"></i> فاکتورها
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('customer.reminders') ? 'active' : '' }}" href="{{ route('customer.reminders') }}">
        <i class="bi bi-bell"></i> یادآوری‌ها
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('customer.emergency.*') ? 'active' : '' }}" href="{{ route('customer.emergency.create') }}">
        <i class="bi bi-exclamation-triangle"></i> درخواست امداد
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('customer.profile.*') ? 'active' : '' }}" href="{{ route('customer.profile.edit') }}">
        <i class="bi bi-person"></i> پروفایل
    </a>
</li>
