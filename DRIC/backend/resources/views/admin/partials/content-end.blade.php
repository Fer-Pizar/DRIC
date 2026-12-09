</div>
<form id="admin-shared-logout-form" method="POST" action="{{ route('admin.logout') }}" hidden>
    @csrf
</form>
@include('admin.partials.auto-dismiss-messages')
