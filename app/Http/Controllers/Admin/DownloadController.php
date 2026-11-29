<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\KategoriDownload;
// panggil model
use App\Models\Konfigurasi;
use App\Models\TahunKinerja;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    // index
    public function index(Request $request)
    {
        $konfigurasi = Konfigurasi::first();
        $keywords = $request->keywords ?? '';
        $kategori_download = KategoriDownload::orderBy('nama_kategori_download', 'ASC')->get();
        $download = Download::listing($keywords, $konfigurasi->paginasi_admin);

        $data = ['title' => 'Download dan Dokumen',
            'download' => $download,
            'kategori_download' => $kategori_download,
            'content' => 'admin/download/index',
        ];

        return view('admin/layout/wrapper', $data);
    }


    // kategoriDownload
    public function kategoriDownload($id_kategori_download)
    {
        $konfigurasi = Konfigurasi::first();
        $kategori_download = KategoriDownload::orderBy('nama_kategori_download', 'ASC')->get();
        $download = Download::listingKategoriDownload($id_kategori_download, $konfigurasi->paginasi_admin);
        $kategori_download_detail = KategoriDownload::where('id_kategori_download', $id_kategori_download)->first();

        $data = ['title' => 'Kategori Download dan Dokumen: '.$kategori_download_detail->nama_kategori_download,
            'download' => $download,
            'tahun_kinerja' => $tahun_kinerja,
            'unit_kerja' => $unit_kerja,
            'kategori_download' => $kategori_download,
            'content' => 'admin/download/index',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // edit
    public function edit($kode_download)
    {
        $kategori_download = KategoriDownload::orderBy('nama_kategori_download', 'ASC')->get();
        $download = Download::where('kode_download', $kode_download)->orderBy('kode_download', 'DESC')->first();

        $data = ['title' => 'Edit Download dan Dokumen',
            'row' => $download,
            'kategori_download' => $kategori_download,
            'content' => 'admin/download/edit',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // unduh
    public function unduh($kode_download)
    {
        $download = Download::where('kode_download', $kode_download)->orderBy('kode_download', 'DESC')->first();
        $pathToFile = base_path('./assets/upload/file/'.$download->gambar);
        if (file_exists($pathToFile)) {
            Download::where('kode_download', $kode_download)->update(['hits' => $download->hits + 1]);

            return response()->download($pathToFile, $download->gambar);
        } else {
            return back()->with('error', 'File tidak ditemukan. Proses mengunduh gagal!');
        }

    }

    // prosesTambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'judul_download' => 'required',
            'gambar' => 'file|mimetypes:application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/pdf,image/png,image/jpg,image/jpeg,image/gif|max:28024',
        ]);
        $image = $request->file('gambar');
        $file_size = round($image->getSize() / 1024 / 1024, 2);
        $filenamewithfile_ext = $request->file('gambar')->getClientOriginalName();
        $filename = pathinfo($filenamewithfile_ext, PATHINFO_FILENAME);
        $input['nama_file'] = Str::slug($filename, '-').'-'.time().'.'.$image->getClientOriginalExtension();
        $destinationPath = base_path('./assets/upload/file');
        $image->move($destinationPath, $input['nama_file']);
        // END UPLOAD
        Download::insert([
            'id_user' => Session()->get('id_user'),
            'id_kategori_download' => $request->id_kategori_download,
            'kode_download' => Str::random(64),
            'judul_download' => $request->judul_download,
            'keterangan' => $request->keterangan,
            'file_ext' => $request->file('gambar')->getClientOriginalExtension(),
            'file_size' => $file_size,
            'status_download' => $request->status_download,
            'tanggal_post' => date('Y-m-d H:i:s'),
            'gambar' => $input['nama_file'],
        ]);

        return redirect('admin/download')->with(['sukses' => 'Data telah ditambah']);
    }

    // prosesEdit
    public function prosesEdit(Request $request)
    {
        $request->validate([
            'kode_download' => 'required',
            'judul_download' => 'required',
            'gambar' => 'nullable||mimetypes:application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,application/pdf,image/png,image/jpg,image/jpeg,image/gif|max:28024',
        ]);

        $download = Download::findOrFail($request->kode_download);

        $data = [
            'id_user' => Session()->get('id_user'),
            'id_kategori_download' => $request->id_kategori_download,
            'judul_download' => $request->judul_download,
            'status_download' => $request->status_download,
            'keterangan' => $request->keterangan,        ];

        // jika upload file baru
        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $file_size = round(
                $image->getSize() / 1024 / 1024,
                2
            );
            $filenamewithfile_ext = $image->getClientOriginalName();
            $filename = pathinfo(
                $filenamewithfile_ext,
                PATHINFO_FILENAME
            );
            $namaFile = Str::slug($filename, '-')
                        .'-'.time()
                        .'.'.$image->getClientOriginalExtension();

            $destinationPath = base_path('./assets/upload/file');
            if (! file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            // hapus file lama
            if (
                ! empty($download->gambar) &&
                file_exists(
                    $destinationPath.'/'.$download->gambar
                )
            ) {
                unlink(
                    $destinationPath.'/'.$download->gambar
                );
            }

            // upload file baru
            $image->move(
                $destinationPath,
                $namaFile
            );
            $data['gambar'] = $namaFile;
            $data['file_ext'] = $image->getClientOriginalExtension();
            $data['file_size'] = $file_size;
        }
        Download::where('kode_download', $request->kode_download)->update($data);

        return redirect('admin/download')->with(['sukses' => 'Data telah diupdate']);
    }

    // Delete
    public function delete($kode_download)
    {
        Download::where('kode_download', $kode_download)->delete();

        return redirect('admin/download')->with(['sukses' => 'Data telah dihapus']);
    }
}
