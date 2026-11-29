<div class="alert alert-warning">
	<strong>Perhatian!</strong> Kamu sedang melakukan update menu untuk <strong><em>{{ $akses_level->nama_akses_level }}</em></strong>
</div>

<?php 
use App\Models\MenuAkses;
?>
<form action="{{ url('admin/akses-level/update-menu') }}" method="POST">
	@csrf
	<input type="hidden" name="id_akses_level" value="{{ $akses_level->id_akses_level }}">

	<div class="mb-4 text-end">
		<button type="submit" class="btn btn-primary">Simpan Hak Akses</button>
		<a href="{{ url('admin/akses-level') }}" class="btn btn-secondary">Kembali</a>
	</div>

	
<table class="table table-sm">
    <thead>
        <tr>
            <th width="3%" class="text-center justify-content-center">
						<div class="n-chk align-self-center text-center">
							<div class="form-check">
								<input type="checkbox" class="form-check-input primary" id="menu-check-all" />
								<label class="form-check-label" for="menu-check-all"></label>
								<span class="new-control-indicator"></span>
							</div>
						</div>
					</th>
            <th colspan="2">Menu</th>
            <th>Link</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>

        @foreach($menus as $menu)
        <?php
        $checkMenu = MenuAkses::where([
        				'id_akses_level' 	=> $akses_level->id_akses_level,
        				'id_menu' 			=> $menu->id_menu
    					])->first();
        ?>
        <tr <?php if($menu->is_active == 1) {}else{ ?>class="table-warning"<?php } ?>>
            <td width="3%" class="text-center align-top">
            	<?php if($menu->is_active == 1) { ?>
						<div class="n-chk align-self-center text-center">
							<div class="form-check">
								<input type="checkbox" class="form-check-input menu-chkbox"
									name="id_menu[]" value="{{ $menu->id_menu }}" 
									{{ $checkMenu ? 'checked' : '' }}>
								<label class="form-check-label"></label>
								<span class="new-control-indicator"></span>
							</div>
						</div>
					<?php } ?>
					</td>
            <td colspan="2">
                <strong>{{ $menu->nama_menu }}</strong>
            </td>
            <td>{{ url($menu->link) }}</td>
            <td><?php echo $menu->is_active == 1 ? '<span class="badge bg-success"><i class="fa fa-check-circle"></i> Aktif</span>' : '<span class="badge bg-danger"><i class="fa fa-times-circle"></i> Tidak Aktif</span>'; ?></td>
        </tr>

            @foreach($menu->children as $submenu)
            <?php
	        $checkMenu = MenuAkses::where([
        				'id_akses_level' 	=> $akses_level->id_akses_level,
        				'id_menu' 			=> $submenu->id_menu
    					])->first();
	        ?>
            <tr <?php if($menu->is_active == 1) {}else{ ?>class="table-warning"<?php } ?>>
                <td width="3%"></td>
                <td width="3%" class="text-right align-top">
                	<?php if($submenu->is_active == 1) { ?>
						<div class="n-chk align-self-center text-center">
							<div class="form-check">
								<input type="checkbox" class="form-check-input menu-chkbox"
									name="id_menu[]" value="{{ $submenu->id_menu }}" 
									{{ $checkMenu ? 'checked' : '' }}>
								<label class="form-check-label"></label>
								<span class="new-control-indicator"></span>
							</div>
						</div>
					<?php } ?>
				</td>
                <td>{{ $submenu->nama_menu }}</td>
                <td>{{ url($submenu->link) }}</td>
                <td><?php echo $submenu->is_active == 1 ? '<span class="badge bg-success"><i class="fa fa-check-circle"></i> Aktif</span>' : '<span class="badge bg-danger"><i class="fa fa-times-circle"></i> Tidak Aktif</span>'; ?></td>
            </tr>
            @endforeach

        @endforeach

    </tbody>
</table>
<div class="mt-4 text-end">
		<button type="submit" class="btn btn-primary">Simpan Hak Akses</button>
		<a href="{{ url('admin/akses-level') }}" class="btn btn-secondary">Kembali</a>
	</div>
</form>

<script>
	// Script Check All
	document.getElementById('menu-check-all').addEventListener('change', function() {
		let checkboxes = document.querySelectorAll('.menu-chkbox');
		checkboxes.forEach(cb => cb.checked = this.checked);
	});
</script>