@extends('layout.adminapp')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4">
                <span class="text-muted fw-light">Manage Roles</span> / Roles
            </h4>
            @if (session('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Roles</h5>
                    @if(auth('admin')->user()->hasAdminPermission('role_create'))
                    <a href="{{ route('admin.role.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus" aria-hidden="true"></i> Add Role
                    </a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table id="rolesTable" class="table table-bordered">
                            <thead>
                                <tr><th>Name</th><th>Created At</th><th>Actions</th></tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(function () {
            $('#rolesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: @json(route('admin.role.yajra')),
                columns: [
                    { data: 'name', name: 'name' },
                    { data: 'created_at', name: 'created_at' },
                    { data: 'action', name: 'action', searchable: false, orderable: false }
                ],
                responsive: true,
                language: { searchPlaceholder: 'Search...', search: '' }
            });
            $('#rolesTable').on('submit', '.delete-role-form', function (event) {
                event.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then(function (result) {
                    if (result.isConfirmed) form.submit();
                });
            });
        });
    </script>
@endsection
