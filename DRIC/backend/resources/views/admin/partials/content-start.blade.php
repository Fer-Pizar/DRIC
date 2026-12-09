@include('admin.dashboard.sidebar', ['deferLogoutForm' => true])
<div class="dashboard-workspace">
    <header class="dashboard-topbar">
        <p><a href="{{ route('admin.dashboard') }}">Inicio</a> <span aria-hidden="true">/</span> @if (($workspaceParentLabel ?? 'Páginas') !== $workspaceTitle)<a href="{{ route($workspaceParentRoute ?? 'admin.pages.index') }}">{{ $workspaceParentLabel ?? 'Páginas' }}</a> <span aria-hidden="true">/</span> @endif<strong>{{ $workspaceTitle }}</strong></p>
        <div class="dashboard-topbar-actions">
            <span class="dashboard-role-pill">{{ auth()->user()->hasRole('Admin') ? 'Administrador' : 'Editor' }}</span>
        </div>
    </header>
