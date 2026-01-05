@extends('template.app')
@section('TITLE', 'Edit Staff')

@section('KONTEN')
<div class="form-wrapper">
    <div class="form-card">
        <h3 class="form-title">Edit Staff</h3>

        <form action="{{ route('staff.update', $dta->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('staff.form')

            <div class="form-actions">
                <button class="btn btn-orange">Update Data</button>
                <a href="{{ route('staff.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection