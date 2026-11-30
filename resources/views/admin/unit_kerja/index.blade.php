<p>Terdapat <strong class="text-danger"><em><?php echo $unit_kerja->total() ?></em></strong> data {{ $title }}.</p>
<div class="row">
    <div class="col-md-6">
        <form action="{{ url('admin/unit-kerja') }}" method="get" accept-charset="utf-8">
            <div class="input-group mb-3">
                <input type="text" class="form-control" name="keywords" placeholder="Cari data..." aria-label="Nama/Email" aria-describedby="button-addon1" value="<?php if(isset($_GET['keywords'])) { echo $_GET['keywords']; } ?>" required>
                <button class="btn btn-info text-white" type="submit" id="button-addon1">
                    <i class="bi bi-search"></i> Cari
                </button>
                <?php if(isset($_GET['keywords'])) { ?>
                    <a href="{{ url('admin/unit-kerja') }}" class="btn btn-secondary">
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
        {{ $unit_kerja->links() }}
    </div>
</div>

<table class="table table-sm" id="example1">
<thead class="table-light">
    <tr>
        <th width="5%">NO</th>
        <th width="30%">NAMA</th>
        <th width="10%">KODE</th>
        <th width="20%">KETERANGAN</th>
        <th width="10%">NO.URUT</th>
        <th>STATUS</th>
        <th>ACTION</th>
</tr>
</thead>
<tbody>

    <?php $i=1; foreach($unit_kerja as $row) { ?>

    <td><?php echo $i ?></td>
    <td><strong><?php echo $row->nama_unit_kerja ?></strong>
        <br><small>Jenis Unit Kerja: <em><?php echo $row->jenis_unit_kerja?->nama_jenis_unit_kerja ?></em></small>    
    </td>
    <td><?php echo $row->kode_unit_kerja ?></td>
    <td><?php echo $row->keterangan ?></td>
    <td><?php echo $row->urutan ?></td>
    <td>
        <?php if($row->status_unit_kerja=='Aktif') { ?>
            <span class="badge bg-success"><i class="fa fa-check-circle"></i> {{ $row->status_unit_kerja }}</span>
        <?php }else{ ?>
            <span class="badge bg-danger"><i class="fa fa-times-circle"></i> {{ $row->status_unit_kerja }}</span>
        <?php } ?>
    </td>
    <td>
        <?php if($row->status_unit_kerja=='Aktif') { ?>
            <a href="{{ asset('admin/unit-kerja/activate/'.$row->id_unit_kerja.'?status=Disable') }}" class="btn btn-dark btn-sm mb-1 disable-link" title="Non Aktifkan"><i class="fa fa-lock"></i></a>
        <?php }else{ ?>
            <a href="{{ asset('admin/unit-kerja/activate/'.$row->id_unit_kerja.'?status=Activate') }}" class="btn btn-success btn-sm mb-1 approval-link" title="Aktifkan"><i class="fa fa-unlock-alt"></i></a>
        <?php } ?>
        <a href="{{ asset('admin/unit-kerja/edit/'.$row->id_unit_kerja) }}" 
          class="btn btn-warning btn-sm mb-1"><i class="fa fa-edit"></i></a>

          <a href="{{ asset('admin/unit-kerja/delete/'.$row->id_unit_kerja) }}" class="btn btn-secondary btn-sm mb-1 delete-link">
            <i class="fa fa-trash"></i></a>
    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>

<div class="mt-3"> 
    {{ $unit_kerja->links() }}
</div>

@include('admin/unit_kerja/tambah')
