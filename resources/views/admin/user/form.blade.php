@csrf
@if($errors->any())
    <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
@foreach(['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone'] as $field => $label)
    <div class="row mb-3">
        <label class="col-sm-2 col-form-label" for="{{ $field }}">{{ $label }}</label>
        <div class="col-sm-10"><input class="form-control" id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" value="{{ old($field, $user->$field) }}" maxlength="{{ $field === 'phone' ? 30 : 255 }}" @required($field !== 'phone')></div>
    </div>
@endforeach
<div class="row mb-3">
    <label class="col-sm-2 col-form-label" for="sw_role_id">Role</label>
    <div class="col-sm-10">
        @if($user->is_super_admin)
            <p class="form-control-plaintext">Super Admin</p>
        @else
            <select class="form-select" id="sw_role_id" name="sw_role_id" required>
                <option value="">Select Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" @selected(old('sw_role_id', $user->sw_role_id) == $role->id)>{{ $role->name }}</option>
                @endforeach
            </select>
        @endif
    </div>
</div>
@foreach(['password' => 'Password', 'password_confirmation' => 'Confirm Password'] as $field => $label)
    <div class="row mb-3">
        <label class="col-sm-2 col-form-label" for="{{ $field }}">{{ $label }}</label>
        <div class="col-sm-10"><input class="form-control" id="{{ $field }}" name="{{ $field }}" type="password" minlength="8" autocomplete="new-password" @required(!$user->exists)>
            @if($field === 'password' && $user->exists)<small class="text-muted">Leave blank to keep the current password.</small>@endif
        </div>
    </div>
@endforeach
<div class="row mb-3">
    <label class="col-sm-2 col-form-label" for="status">Status</label>
    <div class="col-sm-10">
        <select class="form-select" id="status" name="status" required>
            <option value="1" @selected(old('status', $user->status ?? '1') == '1')>Active</option>
            @unless($user->is_super_admin || ($user->exists && $user->id === auth('admin')->id()))
                <option value="0" @selected(old('status', $user->status) == '0')>Inactive</option>
            @endunless
        </select>
    </div>
</div>
<div class="row justify-content-end"><div class="col-sm-10">
    <button type="submit" class="btn btn-primary">{{ $user->exists ? 'Update' : 'Save' }} <x-loader-icon /></button>
    <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Cancel</a>
</div></div>
