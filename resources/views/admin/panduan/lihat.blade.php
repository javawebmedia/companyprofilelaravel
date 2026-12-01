<div class="modal fade" id="lihat-{{ $row->kode_download }}" tabindex="-1">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">

				<h4 class="modal-title" id="myModalLabel">Lihat Detail Download dan Dokumen</h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">

				<div class="row">
					<div class="col-md-4">
						<table class="table table-sm">
							<thead>
								<tr>
									<th>
										<small class="text-muted">Nama Dokumen</small>
										<br>{{ $row->judul_download }}
									</th>
								</tr>
							</thead>
							<tbody>
								
								<tr>
									<td>
										<small class="text-muted">Kategori</small>
										<br>{{ $row->kategori_download->nama_kategori_download ?? '-' }}
									</td>
								</tr>
								<tr>
									<td>
										<small class="text-muted">Keterangan</small>
										<br>{{ $row->keterangan }}
									</td>
								</tr>
								<tr>
									<td>
										<small class="text-muted">Jenis File</small>
										<br>{{ $row->file_ext }}
									</td>
								</tr>
								<tr>
									<td>
										<small class="text-muted">Ukuran File</small>
										<br>{{ number_format($row->file_size, 2, ',', ' ') }} MB MB
									</td>
								</tr>
								<tr>
									<td>
										<small class="text-muted">Tanggal Unggah</small>
										<br>{{ $row->tanggal_post }}
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="col-md-8">
						@php
						    $filePath = base_path('./assets/upload/file/' . $row->gambar);

						    $previewFile = in_array(
						        strtolower($row->file_ext),
						        ['pdf','jpg','jpeg','png','gif']
						    );
						@endphp


						@if($previewFile && file_exists($filePath))

						    <iframe 
						        src="{{ asset('assets/upload/file/'.$row->gambar) }}"  
						        height="550" 
						        style="width:100%;" 
						        allowfullscreen 
						        webkitallowfullscreen>
						    </iframe>

						@elseif(!file_exists($filePath))

						    <div class="alert alert-danger">
						        <strong>File tidak ditemukan!</strong>
						        Download fisik tidak tersedia di server.
						    </div>

						@else

						    <div class="alert alert-warning">
						        <strong>Mohon Maaf!</strong>
						        Download atau dokumen tidak dapat dipreview.
						        Silakan unduh dokumen untuk melihatnya.
						    </div>

						@endif
						
					</div>
				</div>

			</div>
			<div class="modal-footer">
				<a href="{{ asset('admin/download/unduh/'.$row->kode_download) }}" class="btn btn-success" target="_blank"><i class="fa fa-download"></i> Unduh</a>
		        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
		        
		      </div>
		</div>
	</div>
</div>