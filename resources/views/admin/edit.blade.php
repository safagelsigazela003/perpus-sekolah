@extends('layouts.app')

@section('content')

<div class="mb-4">
    <a href="/admin" class="text-decoration-none text-muted small">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Dashboard
    </a>
</div>

<div class="row justify-content-center">

    <div class="col-md-8 col-lg-7">

        <div class="card border border-secondary-subtle shadow-none rounded-3">

            <div class="card-header bg-transparent pt-4 px-4 pb-3 border-bottom">
                <h5 class="mb-0 fw-semibold text-dark">
                    Tinjau Pengajuan Peminjaman
                </h5>
            </div>

            <div class="card-body p-4">

                <div class="row g-3 mb-4">

                    <div class="col-6">
                        <div class="bg-light border rounded-3 p-3 h-100 text-center">

                            <span class="d-block small text-muted fw-medium mb-2">
                                Foto Sampul Buku
                            </span>

                            <img
                                src="{{ asset('storage/' . $data->foto_buku) }}"
                                style="max-height: 150px; object-fit: contain;"
                                class="img-fluid rounded border bg-white mb-2 shadow-sm"
                            >

                            <p class="mb-0 small fw-bold text-dark">
                                {{ $data->judul_buku }}
                            </p>

                        </div>
                    </div>

                    <div class="col-6">
                        <div class="bg-light border rounded-3 p-3 h-100 text-center">

                            <span class="d-block small text-muted fw-medium mb-2">
                                Kartu Pelajar
                            </span>

                            <img
                                src="{{ asset('storage/' . $data->foto_kartu) }}"
                                style="max-height: 150px; object-fit: contain;"
                                class="img-fluid rounded border bg-white mb-2 shadow-sm"
                            >

                            <p class="mb-0 small fw-bold text-dark">
                                {{ $data->nama_siswa }}
                            </p>

                            <p class="mb-0 text-muted" style="font-size: 0.75rem;">
                                NIS: {{ $data->nis }} | {{ $data->kelas }}
                            </p>

                        </div>
                    </div>

                </div>

                <form action="/admin/update/{{ $data->id }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label class="form-label fw-medium small text-dark">
                            Keputusan Status
                        </label>

                        <select name="status" class="form-select rounded-2" required>

                            <option value="Menunggu" {{ $data->status == 'Menunggu' ? 'selected' : '' }}>
                                Menunggu (Belum Diproses)
                            </option>

                            <option value="Disetujui" {{ $data->status == 'Disetujui' ? 'selected' : '' }}>
                                Disetujui
                            </option>

                            <option value="Ditolak" {{ $data->status == 'Ditolak' ? 'selected' : '' }}>
                                Ditolak
                            </option>

                        </select>

                    </div>

                    <div class="mb-4">

                        <label class="form-label fw-medium small text-dark">
                            Catatan Pustakawan (Opsional)
                        </label>

                        <textarea
                            name="catatan_admin"
                            class="form-control rounded-2"
                            rows="3"
                            placeholder="Contoh: Buku tersedia, silakan ambil di meja admin."
                        >{{ $data->catatan_admin }}</textarea>

                    </div>

                    <hr class="border-secondary-subtle my-4">

                    <div class="d-flex justify-content-end gap-2">

                        <a
                            href="/admin"
                            class="btn btn-outline-secondary rounded-2 px-4 py-2"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-dark rounded-2 px-4 py-2"
                        >
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection