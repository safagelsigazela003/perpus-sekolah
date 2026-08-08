@extends('layouts.app')

@section('content')

<div class="py-5 text-center mb-4">
    <h1 class="display-6 fw-bold text-dark mb-3 tracking-tight">
        Sistem Peminjaman Perpustakaan
    </h1>

    <p class="text-muted mb-4 mx-auto" style="max-width: 600px;">
        Platform digital terpadu untuk pengajuan peminjaman buku.
        Cepat, terorganisir, dan mudah digunakan.
    </p>

    <div
        class="d-inline-flex align-items-center bg-white border rounded-2 px-3 py-2 shadow-sm"
        style="font-size: 0.875rem;"
    >
        <i class="bi bi-info-circle text-muted me-2"></i>
        <span class="fw-medium text-dark">Informasi:</span>
        <span class="text-muted ms-1">
            Buku dikhususkan untuk dibaca di area perpustakaan.
        </span>
    </div>
</div>

<div class="row g-4 mb-5">

    <div class="col-md-8">
        <div class="card border border-secondary-subtle shadow-none rounded-3 h-100">

            <div class="card-header bg-transparent border-bottom-0 pt-4 px-4 pb-0">
                <div class="d-flex align-items-center mb-1">
                    <i class="bi bi-file-earmark-text text-dark fs-5 me-2"></i>
                    <h5 class="mb-0 fw-semibold text-dark">
                        Form Pengajuan
                    </h5>
                </div>

                <p class="text-muted small mt-1">
                    Lengkapi data identitas dan buku yang ingin dipinjam.
                </p>
            </div>

            <div class="card-body p-4 pt-3">

                @if(session('success'))
                    <div
                        class="alert alert-success border border-success-subtle bg-success-subtle text-success-emphasis rounded-2 d-flex align-items-center"
                        role="alert"
                    >
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div
                        class="alert alert-danger border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-2"
                        role="alert"
                    >
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Terdapat kesalahan:</strong>
                        </div>

                        <ul class="mb-0 small">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="/ajukan" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row mb-3 g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">
                                Nomor Induk Siswa (NIS)
                            </label>
                            <input
                                type="number"
                                name="nis"
                                class="form-control rounded-2"
                                placeholder="Misal: 12345"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">
                                Nama Lengkap
                            </label>
                            <input
                                type="text"
                                name="nama_siswa"
                                class="form-control rounded-2"
                                placeholder="Nama sesuai kartu pelajar"
                                required
                            >
                        </div>
                    </div>

                    <div class="row mb-3 g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">
                                Kelas
                            </label>
                            <input
                                type="text"
                                name="kelas"
                                class="form-control rounded-2"
                                placeholder="Misal: X RPL 1"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">
                                Judul Buku
                            </label>
                            <input
                                type="text"
                                name="judul_buku"
                                class="form-control rounded-2"
                                placeholder="Buku yang dituju"
                                required
                            >
                        </div>
                    </div>

                    <div class="row mb-4 g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">
                                Foto Sampul Buku
                            </label>
                            <input
                                type="file"
                                name="foto_buku"
                                class="form-control rounded-2"
                                accept="image/*"
                                required
                            >
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">
                                Foto Kartu Pelajar
                            </label>
                            <input
                                type="file"
                                name="foto_kartu"
                                class="form-control rounded-2"
                                accept="image/*"
                                required
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="btn btn-dark w-100 py-2 fw-medium rounded-2"
                    >
                        Kirim Pengajuan
                        <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border border-secondary-subtle shadow-none rounded-3 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column">

                <div class="mb-4">
                    <div
                        class="d-inline-flex align-items-center justify-content-center border rounded-2 mb-3"
                        style="width: 40px; height: 40px; background-color: #f8f9fa;"
                    >
                        <i class="bi bi-search text-dark"></i>
                    </div>

                    <h5 class="fw-semibold text-dark mb-2">
                        Cek Status Pengajuan
                    </h5>

                    <p class="small text-muted mb-0">
                        Pantau proses persetujuan pengajuan peminjamanmu oleh pustakawan.
                    </p>
                </div>

                <form action="/cek-status" method="GET" class="mt-auto">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-dark small">
                            NIS Anda
                        </label>

                        <input
                            type="number"
                            name="nis"
                            class="form-control rounded-2"
                            placeholder="Masukkan NIS..."
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn btn-outline-dark w-100 py-2 fw-medium rounded-2"
                    >
                        Lacak Status
                        <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>
                </form>

            </div>
        </div>
    </div>

</div>

@endsection