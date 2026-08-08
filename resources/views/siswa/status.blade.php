@extends('layouts.app')

@section('content')
<div class="card border border-secondary-subtle shadow-none rounded-3">

    <div
        class="card-header bg-transparent pt-4 pb-3 px-4 border-bottom d-flex justify-content-between align-items-center"
    >
        <div>
            <h5 class="mb-0 fw-semibold text-dark">
                Riwayat Pengajuan
            </h5>

            <p class="text-muted small mb-0 mt-1">
                Menampilkan data untuk NIS:
                <span class="fw-medium text-dark">
                    {{ $request->nis }}
                </span>
            </p>
        </div>

        <a href="/" class="btn btn-outline-secondary btn-sm rounded-2">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    <div class="card-body p-0">

        @if($riwayat->isEmpty())

            <div class="text-center py-5">
                <i
                    class="bi bi-inbox text-muted"
                    style="font-size: 3rem;"
                ></i>

                <h6 class="mt-3 fw-medium text-dark">
                    Data Tidak Ditemukan
                </h6>

                <p class="text-muted small mb-0">
                    Tidak ada riwayat peminjaman untuk NIS ini.
                </p>
            </div>

        @else

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 fw-medium text-muted small" width="15%">
                                Tanggal
                            </th>

                            <th class="fw-medium text-muted small" width="30%">
                                Judul Buku
                            </th>

                            <th class="fw-medium text-muted small" width="15%">
                                Status
                            </th>

                            <th class="pe-4 fw-medium text-muted small" width="40%">
                                Pesan Pustakawan
                            </th>
                        </tr>
                    </thead>

                    <tbody class="border-top-0">
                        @foreach($riwayat as $item)
                            <tr>

                                <td class="ps-4 text-muted small">
                                    {{ $item->created_at->format('d M Y') }}
                                </td>

                                <td class="fw-medium text-dark">
                                    {{ $item->judul_buku }}
                                </td>

                                <td>
                                    @if($item->status == 'Menunggu')
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 rounded-1 fw-medium">
                                            <i class="bi bi-clock me-1"></i>Menunggu
                                        </span>

                                    @elseif($item->status == 'Disetujui')
                                        <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-2 py-1 rounded-1 fw-medium">
                                            <i class="bi bi-check2-circle me-1"></i>Disetujui
                                        </span>

                                    @else
                                        <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle px-2 py-1 rounded-1 fw-medium">
                                            <i class="bi bi-x-circle me-1"></i>Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td class="pe-4 small">
                                    {{ $item->catatan_admin ?? '_' }}
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @endif

    </div>

</div>

@endsection