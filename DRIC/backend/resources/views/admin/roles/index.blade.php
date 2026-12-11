<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel DRIC - Roles y permisos</title>
    <style>
        body { margin: 0; padding: 40px; background: #f7f7f7; color: #222; font-family: Arial, sans-serif; }
        .container { max-width: 1100px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 4px 18px rgba(0,0,0,.08); }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; }
        h1 { margin: 0; }
        .btn { display: inline-block; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: bold; border: 0; cursor: pointer; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #6b7280; color: #fff; }
        .btn-edit { background: #f59e0b; color: #fff; padding: 8px 12px; border-radius: 6px; text-decoration: none; }
        .btn-danger { background: #b5121b; color: #fff; padding: 8px 12px; border-radius: 6px; font-weight: 700; border: 0; cursor: pointer; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; background: #dcfce7; color: #166534; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #e5e7eb; text-align: left; vertical-align: top; }
        th { background: #f3f4f6; }
        .muted { color: #6b7280; }
        .chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .chip { padding: 4px 8px; border-radius: 999px; background: #eef2ff; color: #164194; font-size: 12px; font-weight: 700; }
        .header-actions { display: flex; gap: 10px; }
        .row-actions { display: flex; gap: 8px; align-items: center; }
        .row-actions form { margin: 0; }
        .notice { padding: 14px 16px; border-radius: 10px; margin-bottom: 20px; background: #eff6ff; color: #164194; line-height: 1.5; }
        .table-wrap { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        @media (max-width: 640px) {
            body { padding: 16px; }
            .container { padding: 18px; border-radius: 10px; }
            .header { align-items: stretch; flex-direction: column; }
            .header-actions { flex-direction: column; }
            h1 { font-size: 28px; line-height: 1.15; }
            .btn { box-sizing: border-box; text-align: center; width: 100%; }
            table { min-width: 960px; }
            th, td { padding: 10px; }
        }
    </style>
    @include('admin.partials.management-styles')
    <style>
        .admin-management-view .row-actions .role-action { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; padding: 0; border: 0; border-radius: 10px; background: transparent; cursor: pointer; }
        .admin-management-view .row-actions .role-action.btn-edit { color: #367bb5; }
        .admin-management-view .row-actions .role-action.btn-danger { color: #c43c4a; }
        .admin-management-view .row-actions .role-action.btn-edit:hover { background: #eef4fa; }
        .admin-management-view .row-actions .role-action.btn-danger:hover { background: #fbf0f2; }
        .role-action svg { width: 21px; height: 21px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
        .role-permissions { width: 240px; max-width: 100%; }
        .role-permissions summary { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 44px; box-sizing: border-box; padding: 10px 14px; border: 1px solid #dce8f4; border-radius: 11px; background: #f5f8fc; color: #285176; font-weight: 600; cursor: pointer; list-style: none; }
        .role-permissions summary::-webkit-details-marker { display: none; }
        .role-permissions summary:hover { background: #eef4fa; }
        .role-permissions summary:focus-visible { outline: 3px solid #5ca6e9; outline-offset: 3px; }
        .role-permissions summary svg { width: 16px; height: 16px; flex-shrink: 0; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
        .role-permissions[open] summary svg { transform: rotate(180deg); }
        .role-permissions ul { display: grid; gap: 0; max-height: 240px; overflow-y: auto; overscroll-behavior: contain; margin: 8px 0 0; padding: 6px 14px; border: 1px solid #e2e9f1; border-radius: 11px; background: #fff; list-style: none; }
        .role-permissions li { padding: 9px 0; overflow-wrap: anywhere; }
        .role-permissions li + li { border-top: 1px solid #edf1f6; }
    </style>
</head>
<body class="admin-content-view admin-management-view">
    @include('admin.partials.content-start', ['workspaceTitle' => 'Roles y permisos', 'workspaceParentLabel' => 'Roles y permisos', 'workspaceParentRoute' => 'admin.roles.index'])
    <main class="shell admin-content-shell" id="dashboard-content" tabindex="-1">
    <div class="container">
        <div class="header">
            <h1>Roles y permisos</h1>
            <div class="header-actions">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Volver al panel</a>
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">Ver permisos</a>
                <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">Crear rol</a>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Crear usuario</a>
            </div>
        </div>

        <div class="notice">
            Los roles agrupan permisos. Puedes crear roles especiales, asignarles permisos y luego registrar usuarios desde <strong>Usuarios</strong>. El rol Admin no se puede eliminar.
        </div>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Rol</th>
                        <th>Descripción</th>
                        <th>Usuarios</th>
                        <th>Permisos activos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        @php
                            $roleData = $roleLabels[$role->name] ?? null;
                        @endphp
                        <tr>
                            <td><strong>{{ $roleData['label'] ?? $role->name }}</strong></td>
                            <td class="muted">{{ $roleData['description'] ?? 'Rol personalizado.' }}</td>
                            <td>{{ $role->users_count }}</td>
                            <td>
                                <details class="role-permissions">
                                    <summary aria-label="Ver permisos de {{ $roleData['label'] ?? $role->name }}">
                                        <span>{{ $role->permissions->count() }} {{ $role->permissions->count() === 1 ? 'permiso activo' : 'permisos activos' }}</span>
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                                    </summary>
                                    <ul>
                                        @forelse ($role->permissions as $permission)
                                            <li>{{ $permissionLabels[$permission->name] ?? $permission->name }}</li>
                                        @empty
                                            <li class="muted">Sin permisos asignados.</li>
                                        @endforelse
                                    </ul>
                                </details>
                            </td>
                            <td>
                                <div class="row-actions">
                                    @if ($role->name !== 'Admin')
                                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn-edit role-action" aria-label="Editar rol {{ $roleData['label'] ?? $role->name }}" title="Editar">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m16 3 5 5L8 21H3v-5L16 3ZM13 6l5 5"/></svg>
                                        </a>
                                    @endif
                                    @if ($role->name !== 'Admin' && $role->users_count === 0)
                                        <form
                                            action="{{ route('admin.roles.destroy', $role) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Seguro que deseas eliminar este rol?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger role-action" aria-label="Eliminar rol {{ $roleData['label'] ?? $role->name }}" title="Eliminar">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M5 6l1 14a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1l1-14M10 10v7M14 10v7"/></svg>
                                            </button>
                                        </form>
                                    @elseif ($role->name === 'Admin')
                                        <span class="muted">Protegido</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    </main>
    @include('admin.partials.content-end')
</body>
</html>
