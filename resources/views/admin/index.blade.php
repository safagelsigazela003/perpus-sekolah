@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-end mb-4">

    <div>
        <h3 class="fw-bold text-dark mb-1">
            Dashboard Pengajuan
        </h3>

        <p class="text-muted small mb-0">
            Kelola semua permintaan peminjaman buku dari siswa.
        </p>
    </div>

    <div>
        <span class="badge bg-dark text-white px-3 py-2 rounded-2 fw-medium border">
            Total Data: {{ $pengajuan->count() }}
        </span>
    </div>

</div>

<div class="card border border-secondary-subtle shadow-none rounded-3">

    <div class="card-body p-0">

        @if(session('success'))
            <div class="p-3 border-bottom border-success-subtle bg-success-subtle text-success-emphasis small">
                <i class="bi bi-check-circle me-1"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-4 fw-medium text-muted small">
                            Data Siswa
                        </th>

                        <th class="fw-medium text-muted small">
                            Buku & Kartu
                        </th>

                        <th class="fw-medium text-muted small">
                            Status
                        </th>

                        <th class="pe-4 fw-medium text-muted small text-end">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="border-top-0">

                    @forelse($pengajuan as $item)

                        <tr>

                            <td class="ps-4">
                                <div class="fw-medium text-dark">
                                    {{ $item->nama_siswa }}
                                </div>

                                <div class="text-muted small">
                                    NIS: {{ $item->nis }}
                                    &bull;
                                    Kls: {{ $item->kelas }}
                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">

                                    <img
                                        src="{{ asset('storage/' . $item->foto_buku) }}"
                                        alt="Buku"
                                        style="height: 40px; width: 30px; object-fit: cover;"
                                        class="rounded-1 border"
                                    >

                                    <img
                                        src="{{ asset('storage/' . $item->foto_kartu) }}"
                                        alt="Kartu"
                                        style="height: 40px; width: 60px; object-fit: cover;"
                                        class="rounded-1 border"
                                    >

                                    <span class="small fw-medium text-dark ms-1">
                                        {{ $item->judul_buku }}
                                    </span>

                                </div>
                            </td>

                            <td>

                                @if($item->status == 'Menunggu')

                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fw-medium rounded-1">
                                        Menunggu
                                    </span>

                                @elseif($item->status == 'Disetujui')

                                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle fw-medium rounded-1">
                                        Disetujui
                                    </span>

                                @else

                                    <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle fw-medium rounded-1">
                                        Ditolak
                                    </span>

                                @endif

                            </td>

                            <td class="pe-4 text-end">
                                <a
                                    href="/admin/proses/{{ $item->id }}"
                                    class="btn btn-sm btn-outline-dark rounded-2"
                                >
                                    Tinjau
                                    <i
                                        class="bi bi-chevron-right ms-1"
                                        style="font-size: 0.75rem;"
                                    ></i>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-clipboard-x fs-2 d-block mb-2"></i>
                                Belum ada data pengajuan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection