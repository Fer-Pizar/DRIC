@php
    $user = auth()->user();
    $isAdmin = $isAdmin ?? $user->hasRole('Admin');
    $deferLogoutForm = $deferLogoutForm ?? false;
    $displayName = $user->name ?? $user->email;
    $roleLabel = $isAdmin ? 'Administrador' : 'Editor';
    $roleDescription = $isAdmin
        ? 'Acceso completo a paginas, usuarios, roles y permisos.'
        : 'Acceso limitado a las secciones asignadas por Direccion.';
    $photoUrl = ! $isAdmin && $user->profile_photo_path ? asset('storage/'.$user->profile_photo_path) : null;
    $onDashboard = request()->routeIs('admin.dashboard');
    $onPages = request()->routeIs('admin.pages.*', 'admin.agreement-lists.*', 'admin.project-funding.*', 'admin.news.detail.*', 'admin.scholarship-items.*', 'admin.mobility-programs.*', 'admin.home-testimonials.*');
@endphp

<svg class="dashboard-symbols" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <symbol id="dashboard-icon-home" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></symbol>
    <symbol id="dashboard-icon-pages" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="3"/><path d="M8 8h8M8 12h8M8 16h5"/></symbol>
    <symbol id="dashboard-icon-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 21v-3a6 6 0 0 1 12 0v3M16 5a3 3 0 0 1 0 6M21 21v-3a6 6 0 0 0-3-5"/></symbol>
    <symbol id="dashboard-icon-roles" viewBox="0 0 24 24"><path d="m12 3 8 4v5c0 4-3 7-8 9-5-2-8-5-8-9V7l8-4Z"/><path d="m8 12 3 3 5-6"/></symbol>
    <symbol id="dashboard-icon-key" viewBox="0 0 24 24"><circle cx="8" cy="9" r="5"/><path d="m12 13 8 8M16 17l3-3M18 19l3-3"/></symbol>
    <symbol id="dashboard-icon-image" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4"/><circle cx="8" cy="8" r="1"/><path d="m3 17 6-6 4 4 3-3 5 5"/></symbol>
    <symbol id="dashboard-icon-footer" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M3 15h18M8 18h2M14 18h2"/></symbol>
    <symbol id="dashboard-icon-menu" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
</svg>
<a class="dashboard-skip-link" href="#dashboard-content">Ir al contenido</a>
<button class="dashboard-nav-toggle" id="dashboard-nav-toggle" type="button" aria-label="Abrir navegación" aria-controls="dashboard-sidebar" aria-expanded="false">
    <svg aria-hidden="true"><use href="#dashboard-icon-menu"/></svg>
</button>
<button class="dashboard-nav-backdrop" id="dashboard-nav-backdrop" type="button" aria-label="Cerrar navegación" tabindex="-1"></button>
<aside class="dashboard-sidebar" id="dashboard-sidebar" aria-label="Navegación del panel">
    <a class="dashboard-brand" href="{{ route('admin.dashboard') }}" aria-label="DRIC UMSS, panel principal">
        <span class="dashboard-brand-mark"><img src="{{ asset('images/login/dric-logo.png') }}" alt=""></span>
        <span><strong>DRIC <span>· UMSS</span></strong><small>Panel administrativo</small></span>
    </a>
    <nav class="dashboard-navigation" aria-label="Herramientas disponibles">
        <p class="dashboard-nav-heading">General</p>
        <a class="dashboard-nav-link {{ $onDashboard ? 'is-current' : '' }}" href="{{ route('admin.dashboard') }}" @if ($onDashboard) aria-current="page" @endif>
            <svg aria-hidden="true"><use href="#dashboard-icon-home"/></svg><span>Panel principal</span>
        </a>
        <p class="dashboard-nav-heading">Contenido</p>
        <a class="dashboard-nav-link {{ $onPages ? 'is-current' : '' }}" href="{{ route('admin.pages.index') }}" @if ($onPages) aria-current="page" @endif>
            <svg aria-hidden="true"><use href="#dashboard-icon-pages"/></svg><span>Páginas y secciones</span>
        </a>
        @if ($onPages && isset($groupedPages) && $groupedPages->isNotEmpty())
            <p class="dashboard-nav-heading">En esta página</p>
            @foreach ($groupedPages as $groupKey => $items)
                <a class="dashboard-nav-link" href="#pages-group-{{ $loop->index }}">
                    <svg aria-hidden="true"><use href="#dashboard-icon-pages"/></svg><span>{{ $groupTitle($groupKey) }}</span>
                </a>
            @endforeach
        @endif
        @if ($isAdmin)
            <p class="dashboard-nav-heading">Administración</p>
            <a class="dashboard-nav-link {{ request()->routeIs('admin.users.*') ? 'is-current' : '' }}" href="{{ route('admin.users.index') }}" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#dashboard-icon-users"/></svg><span>Usuarios</span>
            </a>
            <a class="dashboard-nav-link {{ request()->routeIs('admin.roles.*') ? 'is-current' : '' }}" href="{{ route('admin.roles.index') }}" @if (request()->routeIs('admin.roles.*')) aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#dashboard-icon-roles"/></svg><span>Roles y permisos</span>
            </a>
            <a class="dashboard-nav-link {{ request()->routeIs('admin.permissions.*') ? 'is-current' : '' }}" href="{{ route('admin.permissions.index') }}" @if (request()->routeIs('admin.permissions.*')) aria-current="page" @endif>
                <svg aria-hidden="true"><use href="#dashboard-icon-key"/></svg><span>Permisos</span>
            </a>
            <p class="dashboard-nav-heading">Sitio público</p>
            <a class="dashboard-nav-link" href="{{ $onDashboard ? '' : route('admin.dashboard') }}#topbar-logo-title">
                <svg aria-hidden="true"><use href="#dashboard-icon-image"/></svg><span>Logo del topbar</span>
            </a>
            <a class="dashboard-nav-link" href="{{ $onDashboard ? '' : route('admin.dashboard') }}#footer-settings-title">
                <svg aria-hidden="true"><use href="#dashboard-icon-footer"/></svg><span>Footer</span>
            </a>
            <a class="dashboard-nav-link" href="{{ $onDashboard ? '' : route('admin.dashboard') }}#mobile-menu-title">
                <svg aria-hidden="true"><use href="#dashboard-icon-menu"/></svg><span>Menú principal</span>
            </a>
        @endif
    </nav>
    <div class="user-panel" aria-label="Sesión y permisos">
                <div>
                    <div class="identity">
                        <span class="avatar" aria-hidden="true">
                            @if ($photoUrl)
                                <img src="{{ $photoUrl }}" alt="">
                            @else
                                <svg viewBox="0 0 24 24"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
                            @endif
                        </span>
                        <div>
                            <h2>{{ $displayName }}</h2>
                            <p>{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="role-box">
                        <div class="role-title">
                            <span aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></span>
                            {{ $roleLabel }}
                        </div>
                        <p>{{ $roleDescription }}</p>
                    </div>
                </div>

                <div class="panel-actions">
                    @if ($isAdmin)
                        <a class="profile-link" href="{{ route('admin.users.edit', $user) }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/></svg>
                            Editar
                        </a>
                    @else
                        <a class="profile-link" href="{{ route('admin.profile.edit') }}">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
                            Perfil
                        </a>
                    @endif

                    @if ($deferLogoutForm)
                        <div class="logout">
                            <button type="submit" form="admin-shared-logout-form">Cerrar sesion</button>
                        </div>
                    @else
                    <form class="logout" method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit">Cerrar sesion</button>
                    </form>
                    @endif
                </div>
    </div>
</aside>
<script>
    const dashboardNavToggle = document.getElementById("dashboard-nav-toggle");
    const dashboardSidebar = document.getElementById("dashboard-sidebar");
    const dashboardNavBackdrop = document.getElementById("dashboard-nav-backdrop");
    const dashboardMobileNavigation = window.matchMedia("(max-width: 1023px)");

    function setDashboardNavigation(open, restoreFocus = false) {
        document.body.classList.toggle("dashboard-nav-open", open);
        dashboardNavToggle.setAttribute("aria-expanded", String(open));
        dashboardNavToggle.setAttribute("aria-label", open ? "Cerrar navegación" : "Abrir navegación");
        dashboardSidebar.inert = dashboardMobileNavigation.matches && !open;
        if (open) requestAnimationFrame(() => {
            if (document.body.classList.contains("dashboard-nav-open")) dashboardSidebar.querySelector("a")?.focus();
        });
        else if (restoreFocus) dashboardNavToggle.focus();
    }

    setDashboardNavigation(false);
    dashboardNavToggle.addEventListener("click", () => setDashboardNavigation(!document.body.classList.contains("dashboard-nav-open"), true));
    dashboardNavBackdrop.addEventListener("click", () => setDashboardNavigation(false, true));
    dashboardMobileNavigation.addEventListener("change", () => setDashboardNavigation(false));
    dashboardSidebar.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener("click", () => {
            if (dashboardMobileNavigation.matches) setDashboardNavigation(false, true);
        });
    });
    document.addEventListener("keydown", (event) => {
        if (!dashboardMobileNavigation.matches || !document.body.classList.contains("dashboard-nav-open")) return;
        if (event.key === "Escape") setDashboardNavigation(false, true);
        if (event.key === "Tab") {
            const items = [dashboardNavToggle, ...dashboardSidebar.querySelectorAll('a[href], button:not([disabled])')];
            const index = items.indexOf(document.activeElement);
            if (event.shiftKey && index <= 0) {
                event.preventDefault();
                items[items.length - 1].focus();
            } else if (!event.shiftKey && (index === items.length - 1 || index === -1)) {
                event.preventDefault();
                items[0].focus();
            }
        }
    });
</script>
