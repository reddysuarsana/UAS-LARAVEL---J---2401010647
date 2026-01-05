@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@extends('template.app')
@section('TITLE', 'Data Staff')
@section('KONTEN')

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-orange fw-bold">Data Staff</h3>
        <a class="btn btn-orange" href="{{ route('staff.create') }}">Tambah Data</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <div class="modal fade" id="detailModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header bg-warning text-white">
                                <h5 class="modal-title">Detail Staff</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <p><strong>Nama:</strong> <span id="dNama"></span></p>
                                <p><strong>Alamat:</strong> <span id="dAlamat"></span></p>
                                <p><strong>Kota:</strong> <span id="dKota"></span></p>
                                <p><strong>No Telp:</strong> <span id="dTelp"></span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <thead class="table-head">
                    <tr>
                        <th width="80" class="text-center">No</th>
                        <th class="text-center">Nama</th>
                        <th width="260" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dta as $dt)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">{{ $dt->nama }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2 aksi-wrapper">
                                <a href="{{ route('staff.edit',$dt->id) }}" class="btn btn-edit">
                                    ✏️ Ubah
                                </a>

                                <button class="btn btn-detail btn-detail-staff" data-nama="{{ $dt->nama }}"
                                    data-alamat="{{ $dt->alamat }}" data-kota="{{ $dt->kota }}"
                                    data-telp="{{ $dt->noTelphone }}">
                                    🔍 Detail
                                </button>

                                <form action="{{ route('staff.destroy', $dt->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-delete btn-hapus" data-id="{{ $dt->id }}">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                    @endforeach