<div class="form-group">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $dta->nama ?? '') }}">
</div>

<div class="form-group">
    <label>Alamat</label>
    <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $dta->alamat ?? '') }}">
</div>

<div class="form-group">
    <label>Kota</label>
    <input type="text" name="kota" class="form-control" value="{{ old('kota', $dta->kota ?? '') }}">
</div>

<div class="form-group">
    <label>No Telepon</label>
    <input type="text" name="noTelphone" class="form-control" value="{{ old('noTelphone', $dta->noTelphone ?? '') }}">
</div>