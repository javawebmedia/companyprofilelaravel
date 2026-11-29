<form action="{{ url('admin/konfigurasi/proses-pesan') }}" method="post">
    @csrf
    <input type="hidden" name="id_konfigurasi" value="{{ $site->id_konfigurasi }}">

    <div class="form-group row mb-4">
        <label class="col-sm-3 control-label text-right">Status Pesan</label>
        <div class="col-sm-9">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status_pesan" id="status_pesan_1" value="1"
                    {{ $site->status_pesan ? 'checked' : '' }}>
                <label class="form-check-label" for="status_pesan_1">Buka (Aktif)</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status_pesan" id="status_pesan_0" value="0"
                    {{ !$site->status_pesan ? 'checked' : '' }}>
                <label class="form-check-label" for="status_pesan_0">Tutup (Non Aktif)</label>
            </div>
            <small class="text-muted d-block">Jika Tutup, fitur pesan tidak bisa diakses oleh siapapun</small>
        </div>
    </div>

    <div class="form-group row mb-4">
        <label class="col-sm-3 control-label text-right">Notifikasi Email</label>
        <div class="col-sm-9">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status_notifikasi_pesan" id="notif_1"
                    value="1" {{ $site->status_notifikasi_pesan ? 'checked' : '' }}>
                <label class="form-check-label" for="notif_1">Aktif</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status_notifikasi_pesan" id="notif_0"
                    value="0" {{ !$site->status_notifikasi_pesan ? 'checked' : '' }}>
                <label class="form-check-label" for="notif_0">Non Aktif</label>
            </div>
            <small class="text-muted d-block">Notifikasi akan dikirim ke email user saat ada pesan baru</small>
        </div>
    </div>

    <div class="form-group row mb-4">
        <label class="col-sm-3 control-label text-right">Ukuran File (KB)</label>
        <div class="col-sm-9">
            <input type="number" name="ukuran_file_pesan" class="form-control"
                value="{{ old('ukuran_file_pesan', $site->ukuran_file_pesan ?? 50240) }}">
            <small class="text-muted d-block">Maksimal ukuran file lampiran pesan dalam KB (1 MB = 1024 KB)</small>
        </div>
    </div>

    <div class="form-group row mb-4">
        <label class="col-sm-3 control-label text-right">Tipe File</label>
        <div class="col-sm-9">
            <input type="text" name="tipe_file_pesan" class="form-control"
                value="{{ old('tipe_file_pesan', $site->tipe_file_pesan) }}"
                placeholder="pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip,rar">
            <small class="text-muted d-block">Pisahkan dengan koma. Kosongkan untuk semua tipe.</small>
        </div>
    </div>

    <div class="form-group row mb-4">
        <label class="col-sm-3 control-label text-right">Akses Level Pembuat Pesan</label>
        <div class="col-sm-9">
            <?php $selectedLevels = $site->id_akses_level_pesan ? json_decode($site->id_akses_level_pesan, true) : []; ?>
            @foreach ($aksesLevel as $level)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="id_akses_level_pesan[]"
                        id="level_{{ $level->id_akses_level }}" value="{{ $level->id_akses_level }}"
                        {{ in_array($level->id_akses_level, $selectedLevels) ? 'checked' : '' }}>
                    <label class="form-check-label" for="level_{{ $level->id_akses_level }}">
                        {{ $level->nama_akses_level }}
                    </label>
                </div>
            @endforeach
            <small class="text-muted d-block">User dengan akses level terpilih dapat membuat pesan baru</small>
        </div>
    </div>

    <div class="form-group row mb-3">
        <label class="col-sm-3 control-label text-right"></label>
        <div class="col-sm-9">
            <button type="submit" class="btn btn-success">Simpan Setting</button>
        </div>
    </div>

</form>
