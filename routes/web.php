<?php

use App\Http\Controllers\Absensi\AbsenController;
use App\Http\Controllers\Absensi\BarokahController;
use App\Http\Controllers\Absensi\HolidayController;
use App\Http\Controllers\Absensi\IzinController;
use App\Http\Controllers\Absensi\KhidmahController;
use App\Http\Controllers\Absensi\LaporanController;
use App\Http\Controllers\Absensi\LokasiAbsensiController;
use App\Http\Controllers\Absensi\RekapController;
use App\Http\Controllers\Absensi\ShiftController;
use App\Http\Controllers\Administrasi\SuratController;
use App\Http\Controllers\Akreditasi\InstrumenController;
use App\Http\Controllers\Akreditasi\KriteriaController;
use App\Http\Controllers\Aset\AsetController;
use App\Http\Controllers\Aset\GedungController;
use App\Http\Controllers\Aset\KategoriController;
use App\Http\Controllers\Aset\LokasiController;
use App\Http\Controllers\Aset\PemeliharaanController;
use App\Http\Controllers\Aset\SumberController;
use App\Http\Controllers\Aset\UnitController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\BuletinController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\Koleksi\ArsipController;
use App\Http\Controllers\Koleksi\GaleriController;
use App\Http\Controllers\Koleksi\MuseumController;
use App\Http\Controllers\Layanan\BebasTanggunganController;
use App\Http\Controllers\Layanan\CekplagiasiController;
use App\Http\Controllers\Layanan\KartuController;
use App\Http\Controllers\Layanan\Kasir\ProdukController;
use App\Http\Controllers\Layanan\Kasir\TransaksiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\Universitas\DosenController;
use App\Http\Controllers\Universitas\MahasiswaController;
use App\Http\Controllers\Universitas\ProdiController;
use App\Http\Controllers\User\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use App\Http\Middleware\PermissionMiddleware;
use Illuminate\Support\Facades\Route;











// Halaman utama bisa diakses oleh semua orang tanpa middleware
Route::get('/', [WelcomeController::class, 'berita']);
//profil
Route::get('/sejarah', function () {return view('profil.sejarah');});
Route::get('/visimisi', function () {return view('profil.visimisi');});
Route::get('/tugasfungsi', function () {return view('profil.tugasfungsi');});
Route::get('/struktur', function () {return view('profil.struktur');});
Route::get('/tatatertib', function () {return view('profil.tatatertib');});
// Route::get('/kerjasama', function () {return view('profil.kerjasama');});

//Berita
Route::get('/berita', [BeritaController::class, 'berita_list']);
Route::get('/berita-{slug}', [BeritaController::class, 'berita_detail']);

//Informasi
Route::get('/komitmen', function () {return view('informasi.komitmen');});
Route::get('/informasi', function () {return view('informasi.informasi');});
Route::get('/statistik', function () {return view('informasi.statistik');});
Route::get('/pengelola', [UserController::class, 'pengelola']);
Route::get('/aset', [AsetController::class, 'aset_list']);
Route::get('/admin/aset-detail={id}', [UnitController::class, 'detail']);
// Route::get('/kebijakan', function () {return view('informasi.kebijakan');});
// Route::get('/capaian', function () {return view('informasi.capaian');});
// Route::get('/promosi', function () {return view('informasi.promosi');});

//Layanan
Route::get('/administrasi', function () {return view('layanan.administrasi');});
Route::get('/referensi', function () {return view('layanan.referensi');});
Route::get('/digilib', function () {return view('layanan.digilib');});
Route::get('/sirkulasi', function () {return view('layanan.sirkulasi');});

//Buletin
Route::get('/buletin', [BuletinController::class, 'buletin_list']);


//Resourceguide
Route::get('/resourceguide', [ResourceController::class, 'resource_list']);
Route::get('/resourceguide-{slug}', [ResourceController::class, 'resource_detail']);

//Administrasi
Route::get('/soplayanan', function () {return view('administrasi.soplayanan');});
Route::get('/prosedurkerjasama', function () {return view('administrasi.prosedurkerjasama');});
Route::get('/izinpenelitian', function () {return view('administrasi.izinpenelitian');});

//Kegiatan
Route::get('/kegiatan={slug}', [KegiatanController::class, 'kegiatan_list']);
Route::get('/kegiatan({slug})', [KegiatanController::class, 'list_kegiatan']);

//Layanan Kartu
Route::get('/pelayanankartu=putra', function () {return view('form_kartu');});
Route::post('/pelayanankartu=simpan', [KartuController::class, 'simpankartu']);


// Area Admin

Route::get('/login',[LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',[LoginController::class, 'login']);

Route::get('/logout',[LoginController::class, 'logout'])->name('logout');





// Middleware hanya untuk pengguna dengan izin "manage users"
Route::middleware(['auth', PermissionMiddleware::class . ':pengguna-lihat'])->group(function () {
    Route::resource('/admin/pengguna', UserController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':pengguna-ubah password'])->group(function () {
    Route::post('/admin/pengguna/ubahpassword({id})', [UserController::class, 'ubahpassword']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':pengguna-hapus'])->group(function () {
    Route::get('/admin/pengguna({id})/hapus', [UserController::class, 'hapus']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':pengguna-akses pengguna'])->group(function () {
    Route::get('/admin/pengguna-akses({id})', [UserController::class, 'akses']);
    Route::post('/admin/pengguna-akses/{id}/update', [UserController::class, 'updateAkses']);
});

Route::middleware(['auth', PermissionMiddleware::class . ':akses pengguna-lihat'])->group(function () {
    Route::resource('/admin/pengguna-akses', PermissionController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':akses pengguna-hapus'])->group(function () {
    Route::get('/admin/pengguna-akses/{id}/hapus', [PermissionController::class, 'destroy']);
});


//Berita
Route::middleware(['auth', PermissionMiddleware::class . ':berita-lihat'])->group(function () {
    Route::resource('admin/berita', BeritaController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':berita-tambah'])->group(function () {
    Route::get('/admin/berita=tambah', [BeritaController::class, 'create']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':berita-edit'])->group(function () {
    Route::get('/admin/berita=edit({id})', [BeritaController::class, 'edit']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':berita-hapus'])->group(function () {
    Route::get('/admin/berita({id})/hapus', [BeritaController::class, 'hapus']);
});

//Resource
Route::middleware(['auth', PermissionMiddleware::class . ':resource-lihat'])->group(function () {
    Route::resource('admin/resource', ResourceController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':resource-tambah'])->group(function () {
    Route::get('/admin/resource=tambah', [ResourceController::class, 'create']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':resource-edit'])->group(function () {
    Route::get('/admin/resource=edit({id})', [ResourceController::class, 'edit']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':resource-hapus'])->group(function () {
    Route::get('/admin/resource({id})/hapus', [ResourceController::class, 'hapus']);
});

//Kegiatan
Route::middleware(['auth', PermissionMiddleware::class . ':kegiatan-lihat'])->group(function () {
    Route::resource('admin/kegiatan', KegiatanController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':kegiatan-ubah'])->group(function () {
    Route::post('/admin/kegiatan({id})/ubah', [KegiatanController::class, 'ubah']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':kegiatan-hapus'])->group(function () {
    Route::get('/admin/kegiatan({id})/hapus', [KegiatanController::class, 'hapus']);
});
    Route::get('/absenkegiatan={id}', [KegiatanController::class, 'absen_kegiatan'])->name('absenkegiatan');

//Buletin
Route::middleware(['auth', PermissionMiddleware::class . ':buletin-lihat'])->group(function () {
    Route::resource('admin/buletin', BuletinController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':buletin-tambah'])->group(function () {
    Route::get('/admin/buletin=tambah', [BuletinController::class, 'create']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':buletin-edit'])->group(function () {
    Route::get('/admin/buletin=edit({id})', [BuletinController::class, 'edit']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':buletin-hapus'])->group(function () {
    Route::get('/admin/buletin({id})/hapus', [BuletinController::class, 'hapus']);
});


//Aset
Route::middleware(['auth', PermissionMiddleware::class . ':aset-lihat'])->group(function () {
    Route::resource('/admin/aset', AsetController::class );
});
Route::middleware(['auth', PermissionMiddleware::class . ':aset-detail'])->group(function () {
    Route::get('/admin/aset-detail({id})', [AsetController::class, 'detail']);
    Route::post('/admin/aset-unit({aset_id})', [UnitController::class, 'store'])->name('unit.store');
    Route::post('/admin/aset-update({id})', [UnitController::class, 'update']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':aset-cetak label'])->group(function () {
    Route::get('/admin/aset-cetaklabel({id})', [AsetController::class, 'cetaklabel']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':aset-export'])->group(function () {
    Route::get('/admin/aset-export/{lokasi_id?}', [UnitController::class, 'export'])->name('aset.export');
});
Route::middleware(['auth', PermissionMiddleware::class . ':aset-hapus'])->group(function () {
    Route::get('/admin/aset({id})/hapus', [AsetController::class, 'destroy']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':aset-hapus unit'])->group(function () {
    Route::get('/admin/aset-hapus({id})', [UnitController::class, 'hapus']);
});

Route::get('/admin/aset-cetak', [AsetController::class, 'cetak'])->name('admin.aset.cetak');



// lokasi
Route::middleware(['auth', PermissionMiddleware::class . ':lokasi aset-lihat'])->group(function () {
    Route::resource('/admin/aset-lokasi', LokasiController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':lokasi aset-hapus'])->group(function () {
    Route::get('/admin/aset-lokasi({id})/hapus', [LokasiController::class, 'destroy']);
});

//kategori
Route::middleware(['auth', PermissionMiddleware::class . ':kategori aset-lihat'])->group(function () {
    Route::resource('/admin/aset-kategori', KategoriController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':kategori aset-hapus'])->group(function () {
    Route::get('/admin/aset-kategori({id})/hapus', [KategoriController::class, 'destroy']);
});

//Sumber Dana
Route::middleware(['auth', PermissionMiddleware::class . ':sumber aset-lihat'])->group(function () {
    Route::resource('/admin/aset-sumber', SumberController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':sumber aset-hapus'])->group(function () {
    Route::get('/admin/aset-sumber({id})/hapus', [SumberController::class, 'destroy']);
});


//Gedung
Route::middleware(['auth', PermissionMiddleware::class . ':gedung aset-lihat'])->group(function () {
    Route::resource('/admin/aset-gedung', GedungController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':gedung aset-hapus'])->group(function () {
    Route::get('/admin/aset-gedung({id})/hapus', [GedungController::class, 'destroy']);
});

//Pemeliharaan
Route::middleware(['auth', PermissionMiddleware::class . ':aset-lihat pemeliharaan'])->group(function () {
    Route::get('/admin/aset-pemeliharaan={id}', [PemeliharaanController::class, 'index']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':aset-tambah pemeliharaan'])->group(function () {
    Route::post('/admin/aset-pemeliharaan/store', [PemeliharaanController::class, 'store']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':aset-edit pemeliharaan'])->group(function () {
    Route::post('/admin/aset-pemeliharaan={id}/store', [PemeliharaanController::class, 'update']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':aset-hapus pemeliharaan'])->group(function () {
    Route::get('/admin/aset-pemeliharaan={id}/hapus', [PemeliharaanController::class, 'destroy']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':aset-rekap pemeliharaan'])->group(function () {
    Route::get('/admin/aset-pemeliharaan', [PemeliharaanController::class, 'rekap']);
});


//Kartu Anggota
Route::middleware(['auth', PermissionMiddleware::class . ':layanan kartu-lihat'])->group(function () {
    Route::resource('/admin/layanan-kartu', KartuController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan kartu-hapus'])->group(function () {
    Route::get('/admin/layanan-kartu({id})/hapus', [KartuController::class, 'hapus']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan kartu-ubah'])->group(function () {
    Route::post('/admin/layanan-kartu({id})/ubah', [KartuController::class, 'ubah']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan kartu-putra'])->group(function () {
    Route::get('/admin/layanan-kartu(Putra)', [KartuController::class, 'putraputri']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan kartu-putri'])->group(function () {
    Route::get('/admin/layanan-kartu(Putri)', [KartuController::class, 'putraputri']);
});

Route::middleware(['auth', PermissionMiddleware::class . ':layanan kartu-laporan'])->group(function () {
    Route::get('/admin/layanan-kartu={jk?}', [KartuController::class, 'laporan'])->name('laporan.harian');
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan kartu-cetak laporan'])->group(function () {
    Route::get('/laporan/export/{jk?}', [KartuController::class, 'exportLaporan'])->name('laporan.kartu.export');
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan kartu-cetak data'])->group(function () {
    Route::get('/admin/layanan-kartu/export-data/{jk}', [KartuController::class, 'exportData'])->name('layanan.kartu.export.data');
});

//Bebas Pustaka
Route::middleware(['auth', PermissionMiddleware::class . ':layanan bebas pustaka-angkatan 2020'])->group(function () {
    Route::resource('/admin/layanan-bebaspustaka', BebasTanggunganController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan bebas pustaka-edit'])->group(function () {
    Route::get('/admin/layanan-bebaspustaka({id})=edit', [BebasTanggunganController::class, 'edit']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan bebas pustaka-export'])->group(function () {
    Route::get('/export/{angkatan}', [BebasTanggunganController::class, 'export'])->name('export.bebaspustaka');
    Route::get('/bebaspustaka/export', [CekplagiasiController::class, 'export'])->name('bebaspustaka.export');
});

Route::get('/bebaspustaka={id}', [BebasTanggunganController::class, 'cetak']);

Route::get('/layanan-bebaspustaka={id}/verifikasi', [BebasTanggunganController::class, 'verifikasi']);
Route::post('/layanan-bebaspustaka/{id}/verifikasi', [BebasTanggunganController::class, 'verified']);

Route::middleware(['auth', PermissionMiddleware::class . ':layanan bebas pustaka-lihat'])->group(function () {
    Route::get('/admin/layanan-bebaspustaka({id})/hapus', [BebasTanggunganController::class, 'hapus']);
});

Route::middleware(['auth', PermissionMiddleware::class . ':layanan bebas pustaka-lihat'])->group(function () {
    Route::get('/admin/layanan-ketbebaspustaka', [CekplagiasiController::class, 'bebaspustaka']);
    Route::get('/admin/layanan-ketbebaspustaka=jumlah', [CekplagiasiController::class, 'jumlah'])->name('bebaspustaka.jumlah');
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan bebas pustaka-kirim'])->group(function () {
    Route::post('/admin/layanan-ketbebaspustaka/{id}/kirim', [CekplagiasiController::class, 'kirim'])->name('kirim');
});

Route::get('/layanan-ketbebaspustaka={id}/verifikasi', [CekplagiasiController::class, 'verifikasi']);
Route::post('/layanan-ketbebaspustaka/{id}/verifikasi', [CekplagiasiController::class, 'verified']);
Route::get('/ketbebaspustaka={id}', [CekplagiasiController::class, 'cetak_ket']);



//Akreditasi
Route::middleware(['auth', PermissionMiddleware::class . ':instrumen akreditasi-lihat'])->group(function () {
    Route::resource('/admin/akreditasi-instrumen', InstrumenController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':instrumen akreditasi-hapus'])->group(callback: function () {
    Route::get('/admin/akreditasi-instrumen({id})/hapus', [InstrumenController::class, 'hapus']);
});

Route::middleware(['auth', PermissionMiddleware::class . ':kriteria akreditasi-lihat'])->group(function () {
    Route::resource('/admin/akreditasi-kriteria', KriteriaController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':kriteria akreditasi-hapus'])->group(function () {
    Route::get('/admin/akreditasi-kriteria({id})/hapus', [KriteriaController::class, 'hapus']);
});

//Surat Keluar
Route::middleware(['auth', PermissionMiddleware::class . ':surat keluar-lihat'])->group(function () {
    Route::resource('/admin/administrasi-surat', SuratController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':surat keluar-tambah'])->group(callback: function () {
    Route::get('/admin/administrasi-surat=tambah', [SuratController::class, 'create']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':surat keluar-edit'])->group(function () {
    Route::get('/admin/administrasi-surat={id}', [SuratController::class, 'edit']);
    Route::post('/admin/administrasi-surat/{id}', [SuratController::class, 'upload'])->name('surat.upload');
});
Route::middleware(['auth', PermissionMiddleware::class . ':surat keluar-hapus'])->group(function () {
    Route::get('/admin/administrasi-surat={id}/hapus', [SuratController::class, 'hapus']);
});

//layanan Cek Plagiasi
Route::middleware(['auth', PermissionMiddleware::class . ':layanan cekplagiasi-lihat'])->group(function () {
    Route::resource('/admin/layanan-cekplagiasi', CekplagiasiController::class);
    Route::get('/admin/layanan-plagiasi', [CekplagiasiController::class, 'nonTA']);
    Route::post('/admin/layanan-cekplagiasi/{id}/upload-ulang', [CekplagiasiController::class, 'uploadUlang']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan cekplagiasi-tambah'])->group(function () {
    Route::get('/admin/layanan-cekplagiasi=tambah', [CekplagiasiController::class, 'create']);
    Route::post('/admin/layanan-cekplagiasi/tambah', [CekplagiasiController::class, 'tambah']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan cekplagiasi-edit'])->group(function () {
    Route::get('/admin/layanan-cekplagiasi-{id}=edit', [CekplagiasiController::class, 'edit']);
    Route::post('/admin/layanan-cekplagiasi/{id}/perbarui', [CekplagiasiController::class, 'perbarui']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan cekplagiasi-hapus'])->group(function () {
    Route::get('/admin/layanan-cekplagiasi/{id}/hapus', [CekplagiasiController::class, 'destroy']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan cekplagiasi-rekap'])->group(function () {
    Route::get('/admin/layanan-cekplagiasi=rekap', [CekplagiasiController::class, 'rekap']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan cekplagiasi-hasil'])->group(function () {
    Route::post('/admin/layanan-cekplagiasi/{id}/hasil', [CekplagiasiController::class, 'hasil']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':layanan cekplagiasi-file'])->group(function () {
    Route::get('/admin/layanan-cekplagiasi/download/{id}', [CekplagiasiController::class, 'download'])->name('plagiasi.download');
});

// Absensi-khidmah
Route::middleware(['auth', PermissionMiddleware::class . ':absen khidmah-lihat'])->group(function () {
    Route::resource('/admin/absensi-khidmah',KhidmahController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':absen khidmah-tambah'])->group(function () {
    Route::get('/admin/absensi-khidmah_tambah', [KhidmahController::class, 'tambah']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':absen khidmah-hapus'])->group(function () {
    Route::get('/admin/absensi-khidmah({id})/hapus', [KhidmahController::class, 'destroy']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':absen khidmah-detail'])->group(function () {
    Route::get('admin/absensi-detail_khidmah({id})', [KhidmahController::class, 'detail']);
    Route::post('admin/absensi-khidmah/kelolah-shift/{id}', [KhidmahController::class, 'kelolah_shift']);
});


// Absensi-lokasi
Route::middleware(['auth', PermissionMiddleware::class . ':absen lokasi-lihat'])->group(function () {
    Route::resource('/admin/absensi-lokasi',LokasiAbsensiController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':absen lokasi-hapus'])->group(function () {
    Route::get('/admin/absensi-lokasi({id})/hapus', [LokasiAbsensiController::class,'hapus']);
});

// Absensi-holiday
Route::middleware(['auth', PermissionMiddleware::class . ':absen libur-lihat'])->group(function () {
    Route::resource('/admin/absensi-holiday', HolidayController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':absen libur-hapus'])->group(function () {
    Route::get('/admin/absensi-holiday({id})/hapus', [HolidayController::class, 'destroy']);
});


// Absensi-rekap
Route::middleware(['auth', PermissionMiddleware::class . ':absen rekap-lihat'])->group(function () {
    Route::get('/admin/absensi-rekap', [RekapController::class, 'rekapHarian'])->name('rekap.harian');
    Route::get('/admin/rekap-mingguan', [RekapController::class, 'rekapMingguan'])->name('rekap.mingguan');
    Route::get('/admin/rekap-bulanan', [RekapController::class, 'rekapBulanan'])->name('rekap.bulanan');
    Route::get('/admin/rekap-laporan', [LaporanController::class, 'cetakPDF'])->name('rekap.laporan');
});

// Absensi-izin
Route::middleware(['auth', PermissionMiddleware::class . ':absen izin-lihat'])->group(function () {
    Route::resource('/admin/absensi-izin', IzinController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':absen izin-hapus'])->group(function () {
    Route::get('/admin/absensi-izin({id})/hapus', [IzinController::class, 'destroy']);
});
// Route::get('/admin/absensi-detail_izin({id})', [IzinController::class, 'detail']);



// Absensi-shift
Route::middleware(['auth', PermissionMiddleware::class . ':absen shift-lihat'])->group(function () {
    Route::resource('/admin/absensi-shift', ShiftController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':absen shift-hapus'])->group(function () {
    Route::get('/admin/absensi-shift({id})/hapus', [ShiftController::class, 'destroy']);
});


// Absensi-Barokah
// Route::resource('/admin/absensi-barokah', BarokahController::class);
// Route::get('/admin/absensi-barokah({id})', [BarokahController::class, 'destroy']);

// Absensi-proses
Route::resource('/admin/absensi-absen', AbsenController::class);




Route::get('/verifikasisurat={id}', [SuratController::class, 'verifikasi']);
Route::post('/verifikasisurat/{id}', [SuratController::class, 'verified']);
Route::get('/suratkeluar={id}', [SuratController::class, 'cetak']);
Route::get('/verifikasi/suratkeluar={isi}', [SuratController::class, 'viewPdf']);

Route::get('/layanan-cekplagiasi/hasil/{id}', [CekplagiasiController::class, 'downloadhasil'])->name('hasil.download');
Route::get('/hasilcekplagiasi={id}', [CekplagiasiController::class, 'cetak']);

// Middleware hanya untuk pengguna yang sudah login
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/home', [HomeController::class, 'index'])->name('home-user');
});

// Koleksi Galeri
Route::middleware(['auth', PermissionMiddleware::class . ':koleksi galeri-lihat'])->group(function () {
    Route::resource('/admin/koleksi-galeri', GaleriController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':koleksi galeri-edit'])->group(function () {
    Route::get('/admin/koleksi-galeri={id}', [GaleriController::class, 'edit']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':koleksi galeri-hapus'])->group(function () {
    Route::get('/admin/koleksi-galeri/{id}/hapus', [GaleriController::class, 'destroy']);
});

Route::get('/galeri', [GaleriController::class, 'list']);
Route::get('/galeri={id}', [GaleriController::class, 'detail']);



// Koleksi Arsip
Route::middleware(['auth', PermissionMiddleware::class . ':koleksi arsip-lihat'])->group(function () {
    Route::resource('/admin/koleksi-arsip', ArsipController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':koleksi arsip-edit'])->group(function () {
    Route::get('/admin/koleksi-arsip={id}', [ArsipController::class, 'edit']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':koleksi arsip-hapus'])->group(function () {
    Route::get('/admin/koleksi-arsip/{id}/hapus', [ArsipController::class, 'destroy']);
});

Route::get('/arsip', [ArsipController::class, 'list']);
Route::get('/arsip={id}', [ArsipController::class, 'detail']);

// Koleksi Museum
Route::middleware(['auth', PermissionMiddleware::class . ':koleksi museum-lihat'])->group(function () {
    Route::resource('/admin/koleksi-museum', MuseumController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':koleksi museum-edit'])->group(function () {
    Route::get('/admin/koleksi-museum={id}', [MuseumController::class, 'edit']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':koleksi museum-hapus'])->group(function () {
    Route::get('/admin/koleksi-museum/{id}/hapus', [MuseumController::class, 'destroy']);
});

Route::get('/museum', [MuseumController::class, 'list']);
Route::get('/museum={id}', [MuseumController::class, 'detail']);

//Dosen
Route::middleware(['auth', PermissionMiddleware::class . ':dosen-lihat'])->group(function () {
    Route::resource('/admin/dosen', DosenController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':dosen-edit'])->group(function () {
    Route::get('/admin/dosen={id}', [DosenController::class, 'edit']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':dosen-hapus'])->group(function () {
    Route::get('/admin/dosen/{id}/hapus', [DosenController::class, 'destroy']);
});

//Mahasiswa
Route::middleware(['auth', PermissionMiddleware::class . ':mahasiswa-lihat'])->group(function () {
    Route::resource('/admin/mahasiswa', MahasiswaController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':mahasiswa-edit'])->group(function () {
    Route::get('/admin/mahasiswa={id}', [MahasiswaController::class, 'edit']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':mahasiswa-hapus'])->group(function () {
    Route::get('/admin/mahasiswa/{id}/hapus', [MahasiswaController::class, 'destroy']);
});


//Program Studi
Route::middleware(['auth', PermissionMiddleware::class . ':program studi-lihat'])->group(function () {
    Route::resource('/admin/prodi', ProdiController::class);
});

Route::middleware(['auth', PermissionMiddleware::class . ':program studi-hapus'])->group(function () {
    Route::get('/admin/prodi/{id}/hapus', [ProdiController::class, 'destroy']);
});


//Kasir Produk
Route::middleware(['auth', PermissionMiddleware::class . ':kasir produk-lihat'])->group(function () {
    Route::resource('/admin/kasir-produk', ProdukController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':kasir produk-hapus'])->group(function () {
    Route::get('/admin/kasir-produk/{id}/hapus', [ProdukController::class, 'destroy']);
});

//Kasir Transaksi
Route::middleware(['auth', PermissionMiddleware::class . ':kasir transaksi-lihat'])->group(function () {
    Route::resource('/admin/kasir-transaksi', TransaksiController::class);
});
Route::middleware(['auth', PermissionMiddleware::class . ':kasir transaksi-tambah'])->group(function () {
    Route::post('/transaksi/tambah', [TransaksiController::class, 'store'])->name('transaksi.tambah');
});
Route::middleware(['auth', PermissionMiddleware::class . ':kasir transaksi-cetak'])->group(function () {
    Route::get('/transaksi/cetak/{id}', [TransaksiController::class, 'cetak'])->name('transaksi.cetak');
});
Route::middleware(['auth', PermissionMiddleware::class . ':kasir transaksi-hapus'])->group(function () {
    Route::get('/transaksi/hapus/{id}', [TransaksiController::class, 'hapus']);
});
Route::middleware(['auth', PermissionMiddleware::class . ':kasir transaksi-laporan'])->group(function () {
    Route::get('/admin/kasir-laporan', [TransaksiController::class, 'laporan'])->name('laporan');
});

