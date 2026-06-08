@extends('header.master')

@section('title', 'My Profile')

@section('content')

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <!-- MAIN CARD -->
            <div class="card border-0 shadow-sm rounded-3">

                <!-- HEADER -->
                <div class="card-header bg-white border-0 d-flex align-items-center gap-2">

                    <i class="bi bi-person-circle fs-4 text-primary"></i>

                    <h5 class="mb-0">My Profile</h5>

                </div>

                <!-- BODY -->
                <div class="card-body p-4">

                    <div class="row">

                        <!-- LEFT SIDE ICON -->
                        <div class="col-md-3 text-center mb-3 mb-md-0">

                            <i class="bi bi-person-circle text-primary" style="font-size: 80px;"></i>

                            <h6 class="mt-2 mb-0">
                                {{ auth()->user()->name }}
                            </h6>

                            <small class="text-muted">
                                {{ auth()->user()->role ?? 'User' }}
                            </small>

                        </div>

                        <!-- RIGHT SIDE DETAILS -->
                        <div class="col-md-9">

                            <div class="mb-3">
                                <label class="form-label text-muted">Full Name</label>
                                <div class="form-control bg-light">
                                    {{ auth()->user()->name }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted">Email Address</label>
                                <div class="form-control bg-light">
                                    {{ auth()->user()->email }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted">Role</label>
                                <div>
                                    <span class="badge bg-success px-3 py-2">
                                        {{ auth()->user()->role ?? 'User' }}
                                    </span>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection