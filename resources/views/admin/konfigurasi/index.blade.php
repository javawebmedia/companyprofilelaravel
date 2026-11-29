<form action="{{ asset('admin/konfigurasi/proses') }}" method="post" accept-charset="utf-8">
{{ csrf_field() }}

<div class="row">
<input type="hidden" name="id_konfigurasi" value="<?php echo $site->id_konfigurasi ?>">



<div class="col-md-6">
	<h2>Informasi Dasar</h2><hr>
    <div class="form-group mb-3">
    <label>Nama Organisasi/Lembaga</label>
    <input type="text" name="namaweb" placeholder="Nama organisasi/perusahaan" value="<?php echo $site->namaweb ?>" required class="form-control">
    </div>

    <div class="form-group mb-3">
    <label>Nama Aplikasi</label>
    <input type="text" name="nama_singkat" placeholder="Nama singkat organisasi/perusahaan" value="<?php echo $site->nama_singkat ?>" required class="form-control">
    </div>

    <div class="form-group mb-3">
    <label>Singkatan Aplikasi</label>
    <input type="text" name="singkatan" placeholder="ABC" value="<?php echo $site->singkatan ?>" required class="form-control">
    </div>
    
    <div class="form-group mb-3">
    <label>Tagline/motto Pertama</label>
    <input type="text" name="tagline" placeholder="Company tagline/motto" value="<?php echo $site->tagline ?>" class="form-control">
    </div>
    
    <div class="form-group mb-3">
    <label>Tagline/motto Kedua</label>
    <input type="text" name="tagline2" placeholder="Company tagline/motto 2" value="<?php echo $site->tagline2 ?>" class="form-control">
    </div>

    <div class="form-group mb-3">
    <label>Website</label>
    <input type="url" name="website" placeholder="{{ asset('/') }}" value="<?php echo $site->website ?>" class="form-control">
    </div>
    
    <div class="form-group mb-3">
    <label>Official email</label>
    <input type="email" name="email" placeholder="youremail@address.com" value="<?php echo $site->email ?>" class="form-control" required>
    </div>

    <div class="form-group mb-3">
    <label>Email Resmi</label>
    <input type="email" name="email_cadangan" placeholder="youremail@address.com" value="<?php echo $site->email_cadangan ?>" class="form-control" required>
    </div>
    
     <div class="form-group mb-3">
    <label>Alamat Kantor</label>
    <textarea name="alamat" rows="3" class="form-control" placeholder="Alamat perusahaan/organisasi"><?php echo $site->alamat ?></textarea>
    </div>
    
     <div class="form-group mb-3">
    <label>Telepon</label>
    <input type="text" name="telepon" placeholder="021-000000" value="<?php echo $site->telepon ?>" class="form-control">
    </div>
    
      <div class="form-group mb-3">
    <label>Fax</label>
    <input type="text" name="fax" placeholder="021-000000" value="<?php echo $site->fax ?>" class="form-control">
    </div>
    
     <div class="form-group mb-3">
    <label>Mobile / Celluler</label>
    <input type="text" name="hp" placeholder="021-000000" value="<?php echo $site->hp ?>" class="form-control">
    </div>
    
    <h2>Media Sosial</h2><hr>
    
    <div class="form-group mb-3">
    <label>URL Facebook <i class="fab fa-facebook"></i></label>
    <input type="text" name="facebook" placeholder="http://facebook.com/namakamu" value="<?php echo $site->facebook ?>" class="form-control">
    </div>

    <div class="form-group mb-3">
    <label>Nama Facebook <i class="fab fa-facebook"></i></label>
    <input type="text" name="nama_facebook" placeholder="<?php echo $site->namaweb ?>" value="<?php echo $site->nama_facebook ?>" class="form-control">
    </div>
    
    <div class="form-group mb-3">
    <label>URL Twitter <i class="fab fa-twitter"></i></label>
   <input type="text" name="twitter" placeholder="http://twitter.com/namakamu" value="<?php echo $site->twitter ?>" class="form-control">
    </div>

    <div class="form-group mb-3">
    <label>Nama Twitter <i class="fab fa-twitter"></i></label>
    <input type="text" name="nama_twitter" placeholder="Nama akun twitter" value="<?php echo $site->nama_twitter ?>" class="form-control">
    </div>
    
     <div class="form-group mb-3">
    <label>URL Instagram <i class="fab fa-instagram"></i></label>
   <input type="text" name="instagram" placeholder="http://instagram.com/namakamu" value="<?php echo $site->instagram ?>" class="form-control">
    </div>

    <div class="form-group mb-3">
    <label>Nama Instagram <i class="fab fa-instagram"></i></label>
    <input type="text" name="nama_instagram" placeholder="Nama akun instagram" value="<?php echo $site->nama_instagram ?>" class="form-control">
    </div>
    
</div>

<div class="col-md-6">
    <h2>Informasi Umum</h2>
    <hr>
    <div class="col-md-12">
     <div class="form-group mb-3">
        <label>Deskripsi Lengkap Tentang Aplikasi</label>
        <textarea name="tentang" rows="3" class="form-control tinymce-editor" id="kontenku" id="isi" placeholder="Summary of the company"><?php echo $site->tentang ?></textarea>
        </div>
    </div>


    <div class="col-md-12">
     <div class="form-group mb-3">
        <label>Deskripsi Ringkas Tentang Aplikasi</label>
        <textarea name="deskripsi" rows="3" class="form-control" placeholder="Web Description"><?php echo $site->deskripsi ?></textarea>
        </div>
    </div>

    <h2>Paginasi Halaman</h2>
    <hr>

    <div class="form-group mb-3">
    <label>Paginase Front End</label>
    <input type="number" name="paginasi" placeholder="<?php echo $site->paginasi ?>" value="<?php echo $site->paginasi ?>" class="form-control">
    </div>
    
    <div class="form-group mb-3">
    <label>Paginase Back End</label>
    <input type="number" name="paginasi_admin" placeholder="<?php echo $site->paginasi_admin ?>" value="<?php echo $site->paginasi_admin ?>" class="form-control">
    </div>

    <h2>Minimal dan Maksimal Capaian</h2>
    <hr>

    <div class="form-group mb-3">
    <label>Capaian Minimal</label>
    <input type="text" name="capaian_persen_min" placeholder="<?php echo $site->capaian_persen_min ?>" value="<?php echo angka('desimal',$site->capaian_persen_min) ?>" class="form-control">
    </div>
    
    <div class="form-group mb-3">
    <label>Capaian Maksimal</label>
    <input type="text" name="capaian_persen_max" placeholder="<?php echo $site->capaian_persen_max ?>" value="<?php echo angka('desimal',$site->capaian_persen_max) ?>" class="form-control">
    </div>
    
	<h2>Modul SEO (Search Engine Optimization)</h2><hr>
	<div class="form-group mb-3">
    <label>Keywords (Keyword search for Google, Bing, etc)</label>
    <textarea name="keywords" rows="3" class="form-control" placeholder="Kata kunci / keywords"><?php echo $site->keywords ?></textarea>
    </div>
    
    <div class="form-group mb-3">
    <label>Metatext</label>
    <textarea name="metatext" rows="5" class="form-control" placeholder="Kode metatext"><?php echo $site->metatext ?></textarea>
    </div>
    
    <h2>Google Map</h2><hr>
    <div class="form-group mb-3">
    <label>Google Map</label>
    <textarea name="google_map" rows="5" class="form-control" placeholder="Kode dari Google Map"><?php echo $site->google_map ?></textarea>
    </div>
    
    <div class="form-group map">
        <style type="text/css" media="screen">
            iframe {
                width: 100%;
                max-height: 200px;
            }
        </style>
    <?php echo $site->google_map ?>

    <hr>
    <div class="form-group btn-group">
        <input type="submit" name="submit" value="Save Configuration" class="btn btn-success ">
        <input type="reset" name="reset" value="Reset" class="btn btn-primary ">
    </div>
    </div>
</div>


</div>
</form>