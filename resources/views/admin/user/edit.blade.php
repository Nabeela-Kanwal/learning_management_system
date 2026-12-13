@extends('layout.adminapp')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4">
                <span class="text-muted fw-light">
                    <a href="{{ route('admin.user.index') }}" class="text-muted">Admin Users</a> /
                </span>
                Edit Admin User
            </h4>
            <div class="row">
                <div class="col-xxl">
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h5 class="mb-0">Edit Admin User</h5>
                        </div>
                        <div class="card-body">
                            <form id="userForm" method="POST" action="{{ route('admin.user.update', $user->id) }}">
                            @method('PUT')
                                @include('admin.user.form')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
