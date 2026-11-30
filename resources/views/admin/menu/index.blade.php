<form action="{{ url('admin/menu/proses') }}" method="post" accept-charset="utf-8">
<p class="text-end btn-group">
    <button type="submit" class="btn btn-secondary" name="update" value="Hapus">
        <i class="fa-solid fa-trash"></i> Hapus
    </button>
    <button type="submit" class="btn btn-danger" name="update" value="0">
        <i class="fa-solid fa-times-circle"></i> Tidak Aktifkan
    </button>
    <button type="submit" class="btn btn-info" name="update" value="1">
        <i class="fa-solid fa-check-circle"></i> Aktifkan
    </button>
    <a href="{{ url('admin/menu/urutkan') }}" class="btn btn-primary">
        <i class="fa-solid fa-tasks"></i> Urutkan
    </a>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
        <i class="fa-solid fa-plus-circle"></i> Tambah
    </button>
</p>

<table class="table table-sm tabel-konten table-bordered">
    <thead>
        <tr class="table-secondary">
            <th width="5%" class="text-center">
                <input
	                class="form-check-input"
	                type="checkbox"
	                id="checkAll"
	                title="Pilih Semua">
            </th>
            <th>Menu</th>
            <th>Link</th>
            <th>Urutan</th>
            <th>Status</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>

        @foreach($menus as $menu)
        <tr class="table-warning">
            <td class="text-center">
                <input class="form-check-input user-checkbox" type="checkbox" name="id_menu[]" value="{{ $menu->id_menu }}" id="gridCheck{{ $menu->id_menu }}">
            <td>
                <strong><i class="{{ $menu->icon }}"></i> {{ $menu->nama_menu }}</strong>
            </td>
            <td>{{ url($menu->link) }}</td>
            <td class="text-center">{{ $menu->urutan }}</td>
            <td class="text-center"><?php echo $menu->is_active == 1 ? '<span class="badge bg-success"><i class="fa fa-check-circle"></i> Aktif</span>' : '<span class="badge bg-danger"><i class="fa fa-times-circle"></i> Tidak Aktif</span>'; ?></td>
            <td class="text-center">
                <?php if($menu->is_active==1) { ?>
                        <a href="{{ asset('admin/menu/activate/'.$menu->id_menu.'?status=Disable') }}" class="btn btn-dark btn-sm mb-1 disable-link" title="Non Aktifkan"><i class="fa fa-lock"></i></a>
                    <?php }else{ ?>
                        <a href="{{ asset('admin/menu/activate/'.$menu->id_menu.'?status=Activate') }}" class="btn btn-success btn-sm mb-1 approval-link" title="Aktifkan"><i class="fa fa-unlock-alt"></i></a>
                    <?php } ?>
                <a href="{{ url('admin/menu/edit/' . $menu->id_menu) }}" class="btn btn-sm mb-1 btn-warning">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>
                <a href="{{ url('admin/menu/delete/' . $menu->id_menu) }}" class="btn btn-sm mb-1 btn-danger delete-link">
                    <i class="fa-solid fa-trash"></i>
                </a>
            </td>
        </tr>

            @foreach($menu->children as $submenu)
            <tr>
                <td class="text-center">
                    <input class="form-check-input user-checkbox" type="checkbox" name="id_menu[]" value="{{ $submenu->id_menu }}" id="gridCheck{{ $submenu->id_menu }}">
                </td>
                <td>
                    &nbsp;&nbsp;&nbsp;
                    <i class="fa fa-arrow-right"></i> {{ $submenu->nama_menu }}
                </td>
                <td>{{ url($submenu->link) }}</td>
                <td class="text-center">{{ $submenu->urutan }}</td>
                <td class="text-center"><?php echo $submenu->is_active == 1 ? '<span class="badge bg-success"><i class="fa fa-check-circle"></i> Aktif</span>' : '<span class="badge bg-danger"><i class="fa fa-times-circle"></i> Tidak Aktif</span>'; ?></td>
                <td class="text-center">
                    <?php if($submenu->is_active==1) { ?>
                        <a href="{{ asset('admin/menu/activate/'.$submenu->id_menu.'?status=Disable') }}" class="btn btn-dark btn-sm mb-1 disable-link" title="Non Aktifkan"><i class="fa fa-lock"></i></a>
                    <?php }else{ ?>
                        <a href="{{ asset('admin/menu/activate/'.$submenu->id_menu.'?status=Activate') }}" class="btn btn-success btn-sm mb-1 approval-link" title="Aktifkan"><i class="fa fa-unlock-alt"></i></a>
                    <?php } ?>
                    <a href="{{ url('admin/menu/edit/' . $submenu->id_menu) }}" class="btn btn-sm mb-1 btn-warning">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <a href="{{ url('admin/menu/delete/' . $submenu->id_menu) }}" class="btn btn-sm mb-1 btn-danger delete-link">
                        <i class="fa-solid fa-trash"></i>
                    </a>    
                </td>
            </tr>
            @endforeach

        @endforeach

    </tbody>
</table>
</form>
@include('admin.menu.tambah')