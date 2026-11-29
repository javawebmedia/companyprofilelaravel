<div class="row">
    <div class="col-md-6">
        <form method="GET" action="{{ url('admin/akses-level') }}">
            <div class="input-group mb-3">
                
                <input type="text" class="form-control" name="keywords" placeholder="Cari data..." value="<?php if(isset($_GET['keywords'])) { echo strip_tags($_GET['keywords']); } ?>">
                <button type="submit" class="btn btn-dark">
                    <i class="fa-solid fa-search"></i> Cari
                </button>
                <?php if(isset($_GET['keywords'])) { ?>
                <a href="{{ url('admin/akses-level') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
              <?php } ?>
                <a href="{{ url('admin/akses-level/urutkan') }}" class="btn btn-primary">
                    <i class="fa-solid fa-tasks"></i> Urutkan
                </a>
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    <i class="fa-solid fa-plus-circle"></i> Tambah
                </button>
            </div>
        </form>
    </div>
    <div class="col-md-6">
            {{ $akses_levels->links() }}
    </div>
</div>
<?php 
use App\Models\MenuAkses;
?>
<table class="table table-sm align-top">
    <thead>
        <tr>
            <th width="2%">No</th>
            <th width="30%">Akses Level</th>
            <th width="3%">Urutan</th>
            <th width="5%">Status</th>
            <th width="15%">Menu dan Sub Menu</th>
            <th width="20%">Aksi</th>
        </tr>
    </thead>
    <tbody>

        @foreach($akses_levels as $akses_level)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td></strong>{{ $akses_level->nama_akses_level }}</strong>
                <br>
                <small class="text-muted">
                    Keterangan: <em>{{ $akses_level->keterangan }}</em>
                    <br>Default URL: <em>{{ url($akses_level->alamat_url) }}</em>
                </small>
            </td>
            <td>{{ $akses_level->urutan }}</td>
            <td><?php echo $akses_level->status_akses_level == 'Aktif' ? '<span class="badge bg-success"><i class="fa fa-check-circle"></i> '.$akses_level->status_akses_level.'</span>' : '<span class="badge bg-danger"><i class="fa fa-times-circle"></i> '.$akses_level->status_akses_level.'</span>'; ?></td>
            <td>
                <?php $menu = MenuAkses::where('id_akses_level',$akses_level->id_akses_level)->count(); echo $menu; ?> <span cass="text-muted">Menu dan Sub Menu</span>
            </td>
            <td>
                <a href="{{ url('admin/akses-level/menu/' . $akses_level->id_akses_level) }}" class="btn btn-sm btn-success mb-1">
                    <i class="fa-solid fa-sitemap"></i> Kelola Menu
                </a>
                <a href="{{ url('admin/akses-level/edit/' . $akses_level->id_akses_level) }}" class="btn btn-sm btn-warning mb-1">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <a href="{{ url('admin/akses-level/delete/' . $akses_level->id_akses_level) }}" class="btn btn-sm btn-danger mb-1 delete-link">
                    <i class="fa-solid fa-trash"></i>
                </a>
            </td>
        </tr>
        @endforeach

    </tbody>
</table>

@include('admin.akses-level.tambah')