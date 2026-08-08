@extends('layouts.app')

@section('content')

<div class="row justify-content-center align-items-center mt-4">

    <div class="col-md-5 col-lg-4">

        <div class="text-center mb-4">
            <i
                class="bi bi-shield-lock text-dark"
                style="font-size: 2.5rem;"
            ></i>

            <h4 class="fw-bold mt-2">
                Akses Admin
            </h4>

            <p class="text-muted small">
                Silakan masuk untuk mengelola data perpus.
            </p>
        </div>

        <div class="card border border-secondary-subtle shadow-none rounded-3">

            <div class="card-body p-4">

                @if($errors->any())
                    <div
                        class="alert alert-danger border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-2 py-2 small"
                        role="alert"
                    >
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Email atau Password salah.
                    </div>
                @endif

                <form action="/login-admin" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-medium small text-dark">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control rounded-2"
                            placeholder="admin@sekolah.com"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-medium small text-dark">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control rounded-2"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn btn-dark w-100 py-2 fw-medium rounded-2"
                    >
                        Masuk Sistem
                        <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection