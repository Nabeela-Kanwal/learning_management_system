@extends('layout.adminapp')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Manage Users</span> / Admin Users</h4>
    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Admin Users</h5>
            @if(auth('admin')->user()->hasAdminPermission('user_create'))
                <a href="{{ route('admin.user.create') }}" class="btn btn-primary"><i class="bx bx-plus"></i> Add Admin User</a>
            @endif
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-bordered">
                    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Created At</th><th>Actions</th></tr></thead>
                    <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td><td>{{ $user->email }}</td>
                            <td>{{ $user->is_super_admin ? 'Super Admin' : ($user->adminRole?->name ?? 'No role assigned') }}</td>
                            <td><span class="badge {{ $user->status == '1' ? 'bg-primary' : 'bg-danger' }}">{{ $user->status == '1' ? 'Active' : 'Inactive' }}</span></td>
                            <td>{{ $user->created_at?->format('d-m-Y') }}</td>
                            <td>
                                @if(auth('admin')->user()->hasAdminPermission('user_edit') && (auth('admin')->user()->is_super_admin || (!$user->is_super_admin && (!$user->adminRole || auth('admin')->user()->canAssignAdminRole($user->adminRole)))))
                                    <a href="{{ route('admin.user.edit', $user->id) }}" class="text-primary me-2" title="Edit" aria-label="Edit admin user"><i class="bx bxs-show"></i></a>
                                @endif
                                @if(auth('admin')->user()->hasAdminPermission('user_delete') && !$user->is_super_admin && $user->id !== auth('admin')->id() && (!$user->adminRole || auth('admin')->user()->canAssignAdminRole($user->adminRole)))
                                    <form action="{{ route('admin.user.destroy') }}" method="POST" class="d-inline delete-user-form">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $user->id }}">
                                        <button class="btn p-0 border-0 text-danger" type="submit" title="Delete" aria-label="Delete admin user"><i class="bx bx-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No admin users found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $users->links() }}</div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
$(function () {
    $('.delete-user-form').on('submit', function (event) {
        event.preventDefault();
        const form = this;
        Swal.fire({ title: 'Are you sure?', text: "You won't be able to revert this!", icon: 'warning', showCancelButton: true, confirmButtonText: 'Yes, delete it!' })
            .then(result => { if (result.isConfirmed) form.submit(); });
    });
});
</script>
@endsection
