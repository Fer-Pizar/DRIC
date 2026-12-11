</div>
<form id="admin-shared-logout-form" method="POST" action="{{ route('admin.logout') }}" hidden>
    @csrf
</form>
@include('admin.partials.auto-dismiss-messages')
@include('admin.partials.unsaved-changes', [
    'unsavedFormSelector' => $unsavedFormSelector ?? (request()->routeIs('admin.users.edit') ? '.admin-content-shell .container > form' : null),
    'unsavedSavedUrl' => $unsavedSavedUrl ?? route('admin.users.index'),
])
