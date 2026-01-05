@extends('template.app')
@section('TITLE', 'Detail Staff')
@section('KONTEN')

<div class="container d-flex justify-content-center">
    <div style="width:100%; max-width:700px;">
        <h3 class="judul-orange text-center">Detail Staff</h3>

        <div class="card-orange">
            <table class="table">
                <tr>
                    <th>Nama</th>
                    <td>{{ $dta->nama }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $dta->alamat }}</td>
                </tr>
                <tr>
                    <th>Kota</th>
                    <td>{{ $dta->kota }}</td>
                </tr>
                <tr>
                    <th>No Telepon</th>
                    <td>{{ $dta->noTelphone }}</td>
                </tr>
            </table>

            <a href="{{ route('staff.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>
</div>

@endsection