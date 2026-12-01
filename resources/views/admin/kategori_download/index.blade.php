
<p>Terdapat <strong class="text-danger"><em><?php echo $kategori_download->total() ?></em></strong> data {{ $title }}.</p>
<div class="row">
    <div class="col-md-6">
        <form action="{{ url('admin/kategori-download') }}" method="get" accept-charset="utf-8">
            <div class="input-group mb-3">
                <input type="text" class="form-control" name="keywords" placeholder="Cari data..." aria-label="Nama/Email" aria-describedby="button-addon1" value="<?php if(isset($_GET['keywords'])) { echo $_GET['keywords']; } ?>" required>
                <button class="btn btn-info text-white" type="submit" id="button-addon1">
                    <i class="bi bi-search"></i> Cari
                </button>
                <?php if(isset($_GET['keywords'])) { ?>
                    <a href="{{ url('admin/kategori_download') }}" class="btn btn-secondary">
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
        {{ $kategori_download->links() }}
    </div>
</div>

@include('admin/kategori_download/tambah')

<table class="table table-sm" id="example1">
<thead class="table-light">
    <tr>
        <th width="5%">NO</th>
        <th width="30%">NAMA</th>
        <th width="25%">KETERANGAN</th>
        <th width="10%">URUTAN</th>
        <th width="10%">KODE</th>
        <th>STATUS</th>
        <th>ACTION</th>
</tr>
</thead>
<tbody>

    <?php $i=1; foreach($kategori_download as $row) { ?>

    <td><?php echo $i ?></td>
    <td><strong>{{ $row->nama_kategori_download }}</strong></td>
    <td>{{ $row->keterangan }}</td>
    <td>{{ $row->urutan }}</td>
    <td>{{ $row->kode_kategori_download }}</td>
    <td>
        <?php if($row->status_kategori_download=='Aktif') { ?>
            <span class="badge bg-success"><i class="fa fa-check-circle"></i> {{ $row->status_kategori_download }}</span>
        <?php }else{ ?>
            <span class="badge bg-danger"><i class="fa fa-times-circle"></i> {{ $row->status_kategori_download }}</span>
        <?php } ?>
    </td>
    <td>
        <?php if($row->status_kategori_download=='Aktif') { ?>
            <a href="{{ asset('admin/kategori-download/activate/'.$row->id_kategori_download.'?status=Disable') }}" class="btn btn-dark btn-sm mb-1 disable-link" title="Non Aktifkan"><i class="fa fa-lock"></i></a>
        <?php }else{ ?>
            <a href="{{ asset('admin/kategori-download/activate/'.$row->id_kategori_download.'?status=Activate') }}" class="btn btn-success btn-sm mr-1 approval-link" title="Aktifkan"><i class="fa fa-unlock-alt"></i></a>
        <?php } ?>
        <button type="button" class="btn btn-warning btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#edit{{ $row->id_kategori_download }}">
           <i class="fa fa-edit"></i>
       </button>

          <a href="{{ asset('admin/kategori-download/delete/'.$row->id_kategori_download) }}" class="btn btn-secondary btn-sm mb-1 delete-link">
            <i class="fa fa-trash"></i></a>
        @include('admin/kategori_download/edit')
    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>
</form>