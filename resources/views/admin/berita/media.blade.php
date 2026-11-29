<div class="modal fade" id="modal-media">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">

                <h4 class="modal-title" id="myModalLabel">Unggah Gambar, File, dan Dokumen</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

        
        <form action="<?php echo url('admin/berita/proses-unggah') ?>" class="dropzone rounded-3 p-2 text-center bg-light border border-primary rounded border-dashed" id="mediaDropzone">
		    <div class="dz-message text-primary fw-bold">
		        <i class="fas fa-cloud-upload-alt fa-3x mb-3"></i><br>
		        Seret & Lepas file di sini atau klik untuk mengunggah. 
                <br><small class="text-secondary">File diizinkan: <em>.jpg,.jpeg,.png,.gif,.zip,.rar,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.pdf,.mp4,.avi,.mkv</em></small>
		    </div>
		</form>

      	<div class="clearfix mt-2"></div>
        <table id="mediaTable" class="table table-sm mt-2" width="100%">
            <thead>
                <tr class="table-secondary">
                    <th width="10%">Preview</th>
                    <th width="70%">URL</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>


			</div>
			<!-- modal body -->
			<div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<!-- /.modal -->


<script>
    // ==========================================
    // KONFIGURASI
    // ==========================================

    const mediaUrl = @json(asset('assets/upload/media')) + '/';
    const mediaDataUrl = @json(url('admin/berita/media'));
    const deleteUrl = @json(url('admin/berita/delete-media'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    // ==========================================
    // DROPZONE
    // ==========================================

    Dropzone.options.mediaDropzone = {
        paramName: "file",
        maxFilesize: 24,

        acceptedFiles: ".jpg,.jpeg,.png,.gif,.zip,.rar,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.pdf,.mp4,.avi,.mkv",

        headers: {
            "X-CSRF-TOKEN": csrfToken
        },

        success: function () {
            if (DataTable.isDataTable('#mediaTable')) {
                $('#mediaTable').DataTable().ajax.reload(null, false);
            }
        },

        error: function (file, message) {
            Swal.fire({
                icon: 'error',
                title: 'Upload gagal',
                text: typeof message === 'string'
                    ? message
                    : (message.message || 'Terjadi kesalahan saat upload file.')
            });
        }
    };

    // ==========================================
    // DOCUMENT READY
    // ==========================================

    $(function () {

        // ======================================
        // DATATABLES
        // ======================================

        const table = new DataTable('#mediaTable', {
            autoWidth: false,
            processing: true,
            ajax: {
                url: mediaDataUrl,
                type: 'GET',
                dataSrc: 'data'
            },

            columns: [
                {
                    data: 'gambar',
                    width: '10%',
                    orderable: false,
                    searchable: false,

                    render: function (data, type, row) {

                        const ext = String(row.file_ext || '').toLowerCase();

                        if (['jpg', 'jpeg', 'png', 'gif'].includes(ext)) {

                            // Gunakan thumbnail untuk gambar
                            const src = mediaUrl + 'thumbs/' + encodeURIComponent(data);

                            return `
                                <img src="${src}"
                                    class="img img-thumbnail"
                                    style="max-width:80px; max-height:80px; object-fit:cover;"
                                    loading="lazy"
                                    alt="Thumbnail"
                                    onerror="this.onerror=null; this.src='${mediaUrl + encodeURIComponent(data)}';">
                            `;
                        }

                        return `
                            <small class="text-center">
                                ${escapeHtml(ext.toUpperCase())}
                                <br>
                                (${escapeHtml(row.file_size)} MB)
                            </small>
                        `;
                    }
                },

                {
                    data: 'gambar',
                    width: '50%',

                    render: function (data, type) {

                        if (type !== 'display') {
                            return data;
                        }

                        const url = mediaUrl + encodeURIComponent(data);

                        return `
                            <textarea
                                rows="2"
                                class="form-control form-control-sm"
                                readonly>${escapeHtml(url)}</textarea>
                        `;
                    }
                },

                {
                    data: 'gambar',
                    width: '40%',
                    orderable: false,
                    searchable: false,

                    render: function (data, type, row) {

                        if (type !== 'display') {
                            return '';
                        }

                        const url = mediaUrl + encodeURIComponent(data);
                        const id = escapeHtml(row.id_media);

                        return `
                            <button type="button"
                                    class="btn btn-primary btn-sm btn-copy mb-1"
                                    data-url="${escapeHtml(url)}">
                                <i class="fa fa-copy"></i> Salin Link
                            </button>

                            <a href="${escapeHtml(url)}"
                               class="btn btn-success btn-sm mb-1"
                               download>
                                <i class="fa fa-download"></i>
                            </a>

                            <button type="button"
                                    class="btn btn-danger btn-sm btn-delete mb-1"
                                    data-id="${id}">
                                <i class="fa fa-trash"></i>
                            </button>
                        `;
                    }
                }
            ],

            order: [],

            language: {
                processing: 'Memproses...',
                emptyTable: 'Belum ada data media',
                zeroRecords: 'Data tidak ditemukan',
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });


        // ======================================
        // HELPER ESCAPE HTML
        // ======================================

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }


        // ======================================
        // COPY LINK
        // ======================================

        $(document).on('click', '.btn-copy', async function () {

            const url = $(this).attr('data-url');

            try {

                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(url);
                } else {

                    const textarea = document.createElement('textarea');

                    textarea.value = url;
                    textarea.style.position = 'fixed';
                    textarea.style.opacity = '0';

                    document.body.appendChild(textarea);

                    textarea.select();

                    const copied = document.execCommand('copy');

                    textarea.remove();

                    if (!copied) {
                        throw new Error('Clipboard tidak tersedia');
                    }
                }

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Link berhasil disalin',
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true
                });

            } catch (error) {

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal menyalin link'
                });

            }
        });


        // ======================================
        // DELETE MEDIA
        // ======================================

        $(document).on('click', '.btn-delete', function () {

            const id = $(this).attr('data-id');

            Swal.fire({
                title: 'Yakin hapus file ini?',
                text: 'Data tidak bisa dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then(async (result) => {

                if (!result.isConfirmed) return;

                try {

                    const response = await fetch(
                        `${deleteUrl}/${encodeURIComponent(id)}`,
                        {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        }
                    );

                    const res = await response.json();

                    if (!response.ok) {
                        throw new Error(res.message || 'Gagal menghapus file');
                    }

                    Swal.fire({
                        icon: 'success',
                        title: res.message || 'File berhasil dihapus',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    table.ajax.reload(null, false);

                } catch (error) {

                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal menghapus file',
                        text: error.message
                    });

                }

            });

        });

    });
</script>

