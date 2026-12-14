<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel DRIC - Editar rol</title>
    <style>
        body { margin: 0; padding: 40px; background: #f7f7f7; color: #222; font-family: Arial, sans-serif; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 4px 18px rgba(0,0,0,.08); }
        .header { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; }
        h1, h2 { margin: 0; }
        h2 { margin-top: 24px; padding-top: 18px; border-top: 1px solid #e5e7eb; font-size: 18px; }
        .btn { display: inline-block; padding: 10px 16px; border-radius: 8px; text-decoration: none; font-weight: bold; border: 0; cursor: pointer; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #6b7280; color: #fff; }
        .muted { color: #6b7280; }
        .grid { display: grid; gap: 12px; margin-top: 14px; }
        label.permission { display: flex; gap: 10px; align-items: flex-start; padding: 12px; border: 1px solid #e5e7eb; border-radius: 10px; }
        input[type="checkbox"] { margin-top: 2px; }
        .actions { margin-top: 24px; display: flex; gap: 10px; }
        .role-permissions-form { display: grid; gap: 22px; }
        .role-permissions-form .permission-group { display: grid; gap: 20px; }
        .role-permissions-form .permission-group h2 { margin: 0; padding: 0; border: 0; }
        .role-permissions-form .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin: 0; }
        @media (max-width: 640px) {
            body { padding: 16px; }
            .container { padding: 18px; border-radius: 10px; }
            .header { align-items: stretch; flex-direction: column; }
            h1 { font-size: 28px; line-height: 1.15; }
            .actions { flex-direction: column; }
            .btn { box-sizing: border-box; text-align: center; width: 100%; }
            label.permission { line-height: 1.35; }
            .role-permissions-form .grid { grid-template-columns: 1fr; }
        }
    </style>
    @include('admin.partials.management-styles')
</head>
<body class="admin-content-view admin-management-view">
    @include('admin.partials.content-start', ['workspaceTitle' => 'Editar rol', 'workspaceParentLabel' => 'Roles y permisos', 'workspaceParentRoute' => 'admin.roles.index'])
    <main class="shell admin-content-shell" id="dashboard-content" tabindex="-1">
    <div class="container">
        <div class="header">
            <div>
                <h1>Editar rol</h1>
                <p class="muted">{{ $roleLabels[$role->name]['label'] ?? $role->name }}</p>
            </div>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Volver</a>
        </div>

        <form class="role-permissions-form" action="{{ route('admin.roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            @foreach ($permissions as $group)
                <section class="permission-group" aria-labelledby="role-permission-group-{{ $loop->index }}">
                <h2 id="role-permission-group-{{ $loop->index }}">{{ $group['label'] }}</h2>
                <div class="grid">
                    @foreach ($group['items'] as $permission => $label)
                        <label class="permission">
                            <input
                                type="checkbox"
                                name="permissions[]"
                                value="{{ $permission }}"
                                {{ $role->hasPermissionTo($permission) ? 'checked' : '' }}
                            >
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                </section>
            @endforeach

            <div class="actions">
                <button type="submit" class="btn btn-primary">Guardar permisos</button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
    </main>
    @include('admin.partials.content-end', [
        'unsavedFormSelector' => '.admin-content-shell .container > form',
        'unsavedSavedUrl' => route('admin.roles.index'),
    ])
</body>
</html>
