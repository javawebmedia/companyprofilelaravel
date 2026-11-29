<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
// PANGGIL INTERVENTION IMAGE
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\File;
// MODEL
use App\Models\Konfigurasi;
use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Media;

class BeritaController extends Controller
{
    // Index
    public function index(Request $request)
    {
        $konfigurasi    = Konfigurasi::first();
        $kategori       = Kategori::orderBy('nama_kategori', 'DESC')->get();
        $keywords       = $request->keywords ?? '';
        $berita         = Berita::listing($keywords, $konfigurasi->paginasi_admin);

        $data = [   'title'         => 'Berita, Artikel, dan Pengumuman',
                    'berita'        => $berita,
                    'kategori'      => $kategori,
                    'content'       => 'admin/berita/index',
                ];

        return view('admin/layout/wrapper', $data);
    }

    // tambah
    public function tambah(Request $request)
    {
        $kategori       = Kategori::orderBy('nama_kategori', 'DESC')->get();

        $data = [   'title'         => 'Tambah Berita, Artikel, dan Pengumuman',
                    'kategori'      => $kategori,
                    'content'       => 'admin/berita/tambah',
                ];

        return view('admin/layout/wrapper', $data);
    }

    // Index
    public function edit($id_berita)
    {
        $kategori = Kategori::orderBy('id_kategori', 'DESC')->get();
        $berita = Berita::where('id_berita', $id_berita)->orderBy('id_berita', 'DESC')->first();

        $data = ['title' => 'Edit Berita, Artikel, dan Pengumuman',
            'berita' => $berita,
            'kategori' => $kategori,
            'content' => 'admin/berita/edit',
        ];

        return view('admin/layout/wrapper', $data);
    }

    // Proses
    public function proses(Request $request)
    {
        $site = DB::table('konfigurasi')->first();
        // PROSES HAPUS MULTIPLE
        if (isset($_POST['hapus'])) {
            $id_beritanya = $request->id_berita;
            for ($i = 0; $i < count($id_beritanya); $i++) {
                Berita::where('id_berita', $id_beritanya[$i])->delete();
            }

            return redirect('admin/berita')->with(['sukses' => 'Data telah dihapus']);
            // PROSES SETTING DRAFT
        }
        if(isset($_POST['update'])) {
            $id_beritanya = $request->id_berita;
            $data = ['jenis_berita'  => $request->jenis_berita];
            for ($i = 0; $i < count($id_beritanya); $i++) {
                Berita::where('id_berita', $id_beritanya[$i])->update($data);
            }

            return redirect('admin/berita')->with(['sukses' => 'Data telah diupdate']);
        }
        if(isset($_POST['publish'])) {
            $id_beritanya = $request->id_berita;
            $data = ['status_berita'  => 'Publish'];
            for ($i = 0; $i < count($id_beritanya); $i++) {
                Berita::where('id_berita', $id_beritanya[$i])->update($data);
            }

            return redirect('admin/berita')->with(['sukses' => 'Data telah dipublikasikan']);
        }
        if(isset($_POST['draft'])) {
            $id_beritanya = $request->id_berita;
            $data = ['status_berita'  => 'Draft'];
            for ($i = 0; $i < count($id_beritanya); $i++) {
                Berita::where('id_berita', $id_beritanya[$i])->update($data);
            }

            return redirect('admin/berita')->with(['sukses' => 'Data telah tidak dipublikasikan']);
        }
    }

    // prosesTambah
    public function prosesTambah(Request $request)
    {
        $request->validate([
            'judul_berita' => 'required|unique:berita',
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        // UPLOAD START
        $data = [
            'id_user'           => Session()->get('id_user'),
            'id_kategori'       => $request->id_kategori,
            'slug_berita'       => Str::slug($request->judul_berita),
            'judul_berita'      => $request->judul_berita,
            'ringkasan'         => $request->ringkasan,
            'isi'               => $request->isi,
            'status_berita'     => $request->status_berita,
            'jenis_berita'      => $request->jenis_berita,
            'keywords'          => $request->keywords,
            'icon'              => $request->icon,
            'urutan'            => $request->urutan,
            'tanggal_post'      => date('Y-m-d H:i:s'),
            'tanggal_publish'   => date('Y-m-d',strtotime($request->tanggal_publish)).' '.date('H:i',strtotime($request->jam))
        ];

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $namaFile = Str::slug($filename, '-').'-'.time().'.'.$file->getClientOriginalExtension();
            // Folder tujuan
            $pathAsli = base_path('./assets/upload/berita/');
            $pathThumb = base_path('./assets/upload/berita/thumbs/');
            // Pastikan folder ada
            if (! file_exists($pathAsli)) {
                mkdir($pathAsli, 0755, true);
            }
            if (! file_exists($pathThumb)) {
                mkdir($pathThumb, 0755, true);
            }
            // Intervention Image v3
            $manager = ImageManager::usingDriver(Driver::class);
            $image = $manager->decode($request->file('gambar'));
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['gambar'] = $namaFile;
        }
        Berita::insert($data);

        return redirect('admin/berita')->with(['sukses' => 'Data telah ditambah']);
    }

    // prosesEdit
    public function prosesEdit(Request $request)
    {
        $request->validate([
            'judul_berita' => 'required',
            'gambar' => 'file|image|mimes:jpeg,png,jpg|max:8024',
        ]);
        $data = [
            'id_user'           => Session()->get('id_user'),
            'id_user'           => Session()->get('id_user'),
            'id_kategori'       => $request->id_kategori,
            'slug_berita'       => Str::slug($request->judul_berita),
            'judul_berita'      => $request->judul_berita,
            'ringkasan'         => $request->ringkasan,
            'isi'               => $request->isi,
            'status_berita'     => $request->status_berita,
            'jenis_berita'      => $request->jenis_berita,
            'keywords'          => $request->keywords,
            'icon'              => $request->icon,
            'urutan'            => $request->urutan,
            'tanggal_publish'   => date('Y-m-d',strtotime($request->tanggal_publish)).' '.date('H:i',strtotime($request->jam))
        ];

        // Upload gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = pathinfo(
                $file->getClientOriginalName(),
                PATHINFO_FILENAME
            );
            $namaFile = Str::slug($filename, '-').'-'.time().'.'.$file->getClientOriginalExtension();
            $pathAsli = base_path('./assets/upload/berita/');
            $pathThumb = base_path('./assets/upload/berita/thumbs/');
            // Buat folder jika belum ada
            if (! is_dir($pathAsli)) {
                mkdir($pathAsli, 0755, true);
            }
            if (! is_dir($pathThumb)) {
                mkdir($pathThumb, 0755, true);
            }
            // Hapus file lama
            $berita = Berita::find($request->id_berita);
            if ($berita) {
                if (
                    ! empty($berita->gambar) &&
                    file_exists($pathAsli.$berita->gambar)
                ) {
                    unlink($pathAsli.$berita->gambar);
                }
                if (
                    ! empty($berita->gambar) &&
                    file_exists($pathThumb.$berita->gambar)
                ) {
                    unlink($pathThumb.$berita->gambar);
                }
            }
            // Intervention Image v4
            $manager = ImageManager::usingDriver(Driver::class);
            $image = $manager->decode($file);
            $image->cover(150, 150);
            $image->save($pathThumb.$namaFile);
            // Simpan file asli
            $file->move($pathAsli, $namaFile);
            $data['gambar'] = $namaFile;
        }
        Berita::where('id_berita', $request->id_berita)->update($data);

        return redirect('admin/berita')->with(['sukses' => 'Data telah diupdate']);
    }

    // prosesUnggah
    public function prosesUnggah(Request $request)
    {
        $request->validate(['file' => 'required|file|max:24576']);

        try {
            $file = $request->file('file');
            $size = round($file->getSize() / 1024 / 1024, 3);
            $extension = strtolower($file->getClientOriginalExtension());
            $namaFile = Str::slug(
                pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                '-'
            ) . '-' . time() . '.' . $extension;

            $tujuan = base_path('./assets/upload/media/');
            $thumbs = base_path('./assets/upload/media/thumbs/');

            // Buat folder jika belum tersedia
            if (!File::exists($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }

            if (!File::exists($thumbs)) {
                File::makeDirectory($thumbs, 0755, true);
            }

            // Simpan file asli
            $file->move($tujuan, $namaFile);

            // ========================================
            // GENERATE THUMBNAIL
            // ========================================

            // ========================================
            // GENERATE THUMBNAIL
            // Intervention Image 4.4.1
            // ========================================

            $formatGambar = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($extension, $formatGambar)) {

                $manager = new ImageManager(new Driver());

                // Baca file gambar
                $image = $manager->decodePath($tujuan . $namaFile);

                // Resize maksimal 300 x 300
                // Aspect ratio tetap dipertahankan
                $image->scaleDown(
                    width: 300,
                    height: 300
                );

                // Simpan thumbnail
                $image->save($thumbs . $namaFile, quality: 85);
            }

            // ========================================
            // SIMPAN DATABASE
            // ========================================

            Media::insert([
                'id_user'      => session()->get('id_user'),
                'gambar'       => $namaFile,
                'file_ext'     => $extension,
                'file_size'    => $size,
                'hits'         => 0,
                'tanggal_post' => now(),
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'File berhasil diunggah',
                'file'    => $namaFile
            ]);


        } catch (\Exception $e) {

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);

        }
    }

    // media
    public function media()
    {
        $data = Media::listing();
        return response()->json(['message' => 'Sukses','data' => $data]);
    }

    // deleteMedia
    public function deleteMedia($id)
    {
        try {
            $media = Media::findOrFail($id);
            $path = base_path('assets/upload/media/' . $media->gambar);
            if (File::exists($path)) {
                File::delete($path);
            }
            $media->delete();
            return response()->json([
                'status' => true,
                'message' => 'Media berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Delete
    public function delete($id_berita)
    {
        Berita::where('id_berita', $id_berita)->delete();
        return redirect('admin/berita')->with(['sukses' => 'Data telah dihapus']);
    }
}
