@extends('template.app')
@section('TITLE', 'Tambah Staff')

@section('KONTEN')
<div class="form-wrapper">
    <div class="form-card">
        <h3 class="form-title">Tambah Staff</h3>

        <form action="{{ route('staff.store') }}" method="POST">
            @csrf

            @include('staff.form')

            <div class="form-actions">
                <button class="btn btn-orange">Simpan Data</button>
                <a href="{{ route('staff.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection