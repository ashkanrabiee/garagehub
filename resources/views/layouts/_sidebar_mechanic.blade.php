<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.dashboard') ? 'active' : '' }}" href="{{ route('mechanic.dashboard') }}">
        <i class="bi bi-speedometer2"></i> داشبورد
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.customers.*') ? 'active' : '' }}" href="{{ route('mechanic.customers.index') }}">
        <i class="bi bi-people"></i> مشتریان
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.vehicles.*') ? 'active' : '' }}" href="{{ route('mechanic.vehicles.index') }}">
        <i class="bi bi-car-front"></i> خودروها
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.appointments.*') ? 'active' : '' }}" href="{{ route('mechanic.appointments.index') }}">
        <i class="bi bi-calendar-check"></i> نوبت‌دهی
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.repairs.*') ? 'active' : '' }}" href="{{ route('mechanic.repairs.index') }}">
        <i class="bi bi-wrench"></i> تعمیرات
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.invoices.*') ? 'active' : '' }}" href="{{ route('mechanic.invoices.index') }}">
        <i class="bi bi-receipt"></i> فاکتورها
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.parts.*') ? 'active' : '' }}" href="{{ route('mechanic.parts.index') }}">
        <i class="bi bi-box-seam"></i> قطعات
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.services.*') ? 'active' : '' }}" href="{{ route('mechanic.services.index') }}">
        <i class="bi bi-gear"></i> خدمات
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.reports') ? 'active' : '' }}" href="{{ route('mechanic.reports') }}">
        <i class="bi bi-graph-up"></i> گزارش‌ها
    </a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('mechanic.sms.*') ? 'active' : '' }}" href="{{ route('mechanic.sms.index') }}">
        <i class="bi bi-chat-dots"></i> پیامک
    </a>
</li>
