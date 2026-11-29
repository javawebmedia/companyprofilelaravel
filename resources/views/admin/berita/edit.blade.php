<form action="<?= url('admin/berita/proses-edit') ?>"
      method="post"
      enctype="multipart/form-data">

<?= csrf_field() ?>
<input type="hidden" name="id_berita" value="{{ $berita->id_berita }}">
<div class="mb-3 row">
    <label class="col-md-2">Judul Berita <span class="text-danger">*</span></label>
    <div class="col-md-10">
        <input type="text"
               name="judul_berita"
               class="form-control"
               value="<?= old('judul_berita', $berita->judul_berita) ?>"
               required>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2">Upload Gambar Berita</label>
    <div class="col-md-10">

        <?php if(!empty($berita->gambar)) { ?>
            <img src="<?= asset('assets/upload/berita/thumbs/'.$berita->gambar) ?>"
                 class="img-thumbnail mb-2"
                 style="max-height:150px;">
        <?php } ?>

        <input type="file"
               name="gambar"
               class="form-control">

        <small class="text-muted">
            Kosongkan jika tidak ingin mengganti gambar.
        </small>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2">
        Kategori, Jenis &amp; Status
        <span class="text-danger">*</span>
    </label>

    <div class="col-md-3">
        <select name="id_kategori" class="form-control">
            <?php foreach($kategori as $row) { ?>
                <option value="<?= $row->id_kategori ?>"
                    <?= old('id_kategori', $berita->id_kategori) == $row->id_kategori ? 'selected' : '' ?>>
                    <?= $row->nama_kategori ?>
                </option>
            <?php } ?>
        </select>
        <small class="text-secondary">Kategori</small>
    </div>

    <div class="col-md-2">
        <select name="jenis_berita" class="form-control">

            <?php
            $jenis = old('jenis_berita', $berita->jenis_berita);
            ?>

            <option value="Berita" <?= $jenis == 'Berita' ? 'selected' : '' ?>>
                Berita
            </option>

            <option value="Layanan" <?= $jenis == 'Layanan' ? 'selected' : '' ?>>
                Layanan
            </option>

            <option value="Profil" <?= $jenis == 'Profil' ? 'selected' : '' ?>>
                Profil
            </option>

            <option value="Keunggulan" <?= $jenis == 'Keunggulan' ? 'selected' : '' ?>>
                Keunggulan
            </option>
            <option value="FAQ" <?= $jenis == 'FAQ' ? 'selected' : '' ?>>FAQ</option>
        </select>

        <small class="text-secondary">Jenis konten</small>
    </div>

    <div class="col-md-2">
        <select name="status_berita" class="form-control">

            <?php
            $status = old('status_berita', $berita->status_berita);
            ?>

            <option value="Publish" <?= $status == 'Publish' ? 'selected' : '' ?>>
                Publish
            </option>

            <option value="Draft" <?= $status == 'Draft' ? 'selected' : '' ?>>
                Draft
            </option>

        </select>

        <small class="text-secondary">Status publikasi</small>
    </div>

    <div class="col-md-2">
        <input type="text"
               name="icon"
               class="form-control"
               value="<?= old('icon', $berita->icon) ?>">

        <small class="text-secondary">
            Icon
            <a href="https://fontawesome.com/icons" target="_blank">
                FontAwesome
            </a>
        </small>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2">
        Tanggal, Jam Publikasi &amp; Urutan
    </label>

    <div class="col-md-3">
        <input type="text"
               name="tanggal_publish"
               class="form-control tanggal"
               value="<?= old('tanggal_publish', date('d-m-Y', strtotime($berita->tanggal_publish))) ?>">

        <small class="text-secondary">
            Format <strong>dd-mm-yyyy</strong>
        </small>
    </div>

    <div class="col-md-3">
        <input type="text"
               name="jam"
               class="form-control jam"
               value="<?= old('jam', date('H:i:s',strtotime($berita->tanggal_publish))) ?>">

        <small class="text-secondary">
            Format <strong>HH:MM:SS</strong>
        </small>
    </div>

    <div class="col-md-3">
        <input type="number"
               name="urutan"
               class="form-control"
               value="<?= old('urutan', $berita->urutan) ?>">

        <small class="text-secondary">
            Nomor urut tampil
        </small>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2">Ringkasan</label>
    <div class="col-md-10">
        <textarea name="ringkasan"
                  class="form-control"><?= old('ringkasan', $berita->ringkasan) ?></textarea>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2">
        Isi Berita
        <span class="text-danger">*</span>
    </label>

    <div class="col-md-10">

        <button type="button"
                class="btn btn-secondary btn-sm mb-1"
                data-bs-toggle="modal"
                data-bs-target="#modal-media">
            <i class="fa fa-plus-circle"></i>
            Upload &amp; Kelola Media/File
        </button>

        <textarea name="isi"
                  class="form-control tinymce-editor"><?= old('isi', $berita->isi) ?></textarea>

    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2">
        Keyword Berita (untuk SEO Google)
    </label>

    <div class="col-md-10">
        <textarea name="keywords"
                  class="form-control"><?= old('keywords', $berita->keywords) ?></textarea>
    </div>
</div>

<div class="mb-3 row">
    <label class="col-md-2"></label>

    <div class="col-md-10">

        <a href="<?= url('admin/berita') ?>"
           class="btn btn-outline-info">
            <i class="fa fa-arrow-left"></i>
            Kembali
        </a>

        <button type="submit"
                class="btn btn-success">
            <i class="fa fa-save"></i>
            Update Berita
        </button>

    </div>
</div>

</form>

@include('admin.berita.media')