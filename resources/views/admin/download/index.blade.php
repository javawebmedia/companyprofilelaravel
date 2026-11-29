
<p>Terdapat <strong class="text-danger"><em><?php echo $download->total() ?></em></strong> data {{ $title }}.</p>
<div class="row">
    <div class="col-md-6">
        <form action="{{ url('admin/download') }}" method="get" accept-charset="utf-8">
            <div class="input-group mb-3">
                <input type="text" class="form-control" name="keywords" placeholder="Cari data..." aria-label="Nama/Email" aria-describedby="button-addon1" value="<?php if(isset($_GET['keywords'])) { echo $_GET['keywords']; } ?>" required>
                <button class="btn btn-info text-white" type="submit" id="button-addon1">
                    <i class="bi bi-search"></i> Cari
                </button>
                <?php if(isset($_GET['keywords']) || !empty(request()->segment(3))) { ?>
                    <a href="{{ url('admin/download') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                <?php } ?>
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
                   <i class="bi bi-plus-circle-fill"></i> Tambah
               </button>
           </div>
       </form>
    </div>
    <div class="col-md-6">
        {{ $download->links() }}
    </div>
</div>

@include('admin/download/tambah')

<table class="table table-sm" id="example1">
<thead>
    <tr class="bg-secondary text-white align-middle">
        <th width="5%">NO</th>
        <th width="20%">NAMA DOWNLOAD/PANDUAN</th>
        <th width="20%">KETERANGAN</th>
        <th width="15%">KATEGORI</th>
        <th width="8%">JENIS</th>
        <th width="8%">UKURAN</th>
        <th width="8%">STATUS</th>
        <th>ACTION</th>
</tr>
</thead>
<tbody>

    <?php $i=1; foreach($download as $row) { ?>

    <td>
          {{-- <input class="form-check-input" type="checkbox" name="kode_download[]" value="<?php echo $row->kode_download ?>" id="gridCheck<?php echo $i ?>"> --}}
          {{ $i }}
    </td>
    <td><strong>{{ $row->judul_download }}</strong></td>
    <td><small class="text-secondary">Diunduh: {{ $row->hits }} kali</small>
    </td>
    <td>{{ $row->kategori_download->nama_kategori_download ?? '-' }}</td>
    <td>{{ $row->file_ext }}</td>
    <td>{{ $row->file_size }}</td>
    <td>
        @if($row->status_download == 'Publish')
            <span class="badge bg-success">Publish</span>
        @else
            <span class="badge bg-danger">Draft</span>
        @endif
    </td>
    <td>
        <button type="button" class="btn btn-primary btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#lihat-{{ $row->kode_download }}">
           <i class="fa fa-eye"></i>
       </button>

        <a href="{{ asset('admin/download/unduh/'.$row->kode_download) }}" 
          class="btn btn-success btn-sm mb-1" target="_blank"><i class="fa fa-download"></i></a>

        <a href="{{ asset('admin/download/edit/'.$row->kode_download) }}" 
          class="btn btn-warning btn-sm mb-1"><i class="fa fa-edit"></i></a>

          <a href="{{ asset('admin/download/delete/'.$row->kode_download) }}" class="btn btn-secondary btn-sm delete-link mb-1">
            <i class="fa fa-trash"></i></a>
    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>

<div class="mt-4">
    {{ $download->links() }}
</div>

<?php foreach($download as $row) { ?>
@include('admin/download/lihat')
<?php } ?>