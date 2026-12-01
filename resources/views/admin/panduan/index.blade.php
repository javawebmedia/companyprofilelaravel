
<p>Terdapat <strong class="text-danger"><em><?php echo $download->total() ?></em></strong> data {{ $title }}.</p>


<table class="table table-sm" id="example1">
<thead>
    <tr class="bg-secondary text-white align-middle">
        <th width="5%">NO</th>
        <th width="25%">NAMA DOWNLOAD/PANDUAN</th>
        <th width="35%">KETERANGAN</th>
        <th width="8%">JENIS</th>
        <th width="8%">UKURAN</th>
        <th>ACTION</th>
</tr>
</thead>
<tbody>

    <?php $i=1; foreach($download as $row) { ?>

    <td>
          {{ $i }}
    </td>
    <td><strong>{{ $row->judul_download }}</strong></td>
    <td>{{ $row->keterangan }}
        <small class="text-secondary">
            <br>Kategori: {{ $row->kategori_download->nama_kategori_download ?? '-' }}
            <br>
            Diunduh: {{ $row->hits }} kali</small>
    </td>
    <td>{{ strtoupper($row->file_ext) }}</td>
    <td>{{ number_format($row->file_size, 2, ',', ' ') }} MB</td>

    <td>
        <button type="button" class="btn btn-primary btn-sm mb-1" data-bs-toggle="modal" data-bs-target="#lihat-{{ $row->kode_download }}">
           <i class="fa fa-eye"></i> Pratinjau
       </button>

        <a href="{{ asset('admin/download/unduh/'.$row->kode_download) }}" 
          class="btn btn-success btn-sm mb-1" target="_blank"><i class="fa fa-download"></i> Unduh</a>

    </td>
</tr>

<?php $i++; } ?>

</tbody>
</table>

<div class="mt-4">
    {{ $download->links() }}
</div>

<?php foreach($download as $row) { ?>
@include('admin/panduan/lihat')
<?php } ?>