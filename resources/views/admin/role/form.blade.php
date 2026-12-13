@csrf
@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="row mb-3">
    <label class="col-sm-2 col-form-label" for="role-name">Name</label>
    <div class="col-sm-10">
        <div class="input-group input-group-merge">
            <span class="input-group-text"><i class="bx bx-user" aria-hidden="true"></i></span>
            <input required maxlength="255" type="text" id="role-name" name="name" class="form-control"
                value="{{ old('name', $role->name) }}" placeholder="Role Name">
        </div>
    </div>
</div>
<div class="row mb-3">
    <div class="col-sm-2 col-form-label" id="role-permissions-label">Permissions</div>
    <div class="col-sm-10" role="group" aria-labelledby="role-permissions-label">
@php
    $selectedPermissions = old('permissions', session()->hasOldInput() ? [] : $assignedIds);
@endphp
@if ($permissions->isNotEmpty())
    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="select-all-permissions">
        <label class="form-check-label" for="select-all-permissions">Select All</label>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead><tr><th>Module</th><th>Permissions</th></tr></thead>
            <tbody>
                @foreach ($permissions as $module => $modulePermissions)
                    <tr>
                        <th scope="row" class="text-capitalize">{{ str_replace('_', ' ', $module) }}</th>
                        <td>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach ($modulePermissions as $permission)
                                    <div class="form-check">
                                        <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]"
                                            id="permission-{{ $permission->id }}" value="{{ $permission->id }}"
                                            @checked(in_array($permission->id, (array) $selectedPermissions))>
                                        <label class="form-check-label text-capitalize" for="permission-{{ $permission->id }}">
                                            {{ str_replace('_', ' ', $permission->name) }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="text-muted">No permissions are configured yet.</p>
@endif
    </div>
</div>
<div class="row justify-content-end">
    <div class="col-sm-10">
        <button type="submit" class="btn btn-primary">
            {{ $role->exists ? 'Update' : 'Save' }}
            <x-loader-icon />
        </button>
        <a href="{{ route('admin.role.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</div>
@section('script')
    <script>
        $(function() {
            const boxes = $('.permission-checkbox');
            const selectAll = $('#select-all-permissions');

            function updateSelectAll() {
                const count = boxes.filter(':checked').length;
                selectAll.prop('checked', boxes.length > 0 && count === boxes.length);
                selectAll.prop('indeterminate', count > 0 && count < boxes.length);
            }
            selectAll.on('change', function() {
                boxes.prop('checked', this.checked);
                updateSelectAll();
            });
            boxes.on('change', updateSelectAll);
            updateSelectAll();
        });
    </script>
@endsection
