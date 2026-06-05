<?php

namespace App\Http\Controllers\Aset;

use App\Http\Controllers\Controller;
use App\Models\Aset\Aset;
use App\Models\Aset\Aset_lokasi;
use App\Models\Aset\Aset_unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class UnitController extends Controller
{
    public function index($aset_id)
    {
        $aset = Aset::with('units')->findOrFail($aset_id);

        return view('admin.Aset.aset.detailaset', compact('aset'));
    }

    // Form untuk menambahkan eksemplar baru
    public function create($aset_id)
    {
        $aset = Aset::findOrFail($aset_id);

        return view('admin.Aset.aset.editaset', compact('aset'));
    }

    //  Menyimpan eksemplar baru
    public function store(Request $request, $aset_id)
    {
        $aset = Aset::findOrFail($aset_id);

        // Validasi input
        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:1024',
            'kwitansi' => 'nullable|image|mimes:jpeg,jpg,png|max:1024',
            'kondisi' => 'required|in:Baik,Rusak,Hilang',
        ]);

        // Simpan file jika ada
        $fotoName = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $foto->storeAs('public/fotobarang', $foto->hashName());
            $fotoName = $foto->hashName();
        }

        $kwitansiName = null;
        if ($request->hasFile('kwitansi')) {
            $kwitansi = $request->file('kwitansi');
            $kwitansi->storeAs('public/kwitansi', $kwitansi->hashName());
            $kwitansiName = $kwitansi->hashName();
        }

        // Buat aset unit sesuai jumlah
        for ($i = 0; $i < $validated['jumlah']; $i++) {
            $kodeUnit = $this->generateKodeUnit($aset);

            Aset_unit::create([
                'aset_id' => $aset->id,
                'kode_unit' => $kodeUnit,
                'tanggal' => $request->tanggal,
                'lokasi_id' => $request->lokasi_id,
                'kondisi' => $validated['kondisi'],
                'sumber_id' => $request->sumber_id,
                'harga' => $request->harga,
                'nb' => $request->nb,
                'foto' => $fotoName,
                'kwitansi' => $kwitansiName,
            ]);
        }

        return back()->with('success', 'Alhamdulillah, Unit berhasil ditambahkan.');
    }


    // Mengubah kondisi unit
   public function update(Request $request, Aset_unit $unit, $id)
    {
        $unit = Aset_unit::findOrFail($id);

        // Validasi input
        $validated = $request->validate([
            'kondisi' => 'required|in:Baik,Rusak,Hilang',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:1024',
            'kwitansi' => 'nullable|image|mimes:jpeg,jpg,png|max:1024',
        ]);

        // Simpan file jika ada
        $fotoName = $unit->foto; // default ke foto lama
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $foto->storeAs('public/fotobarang', $foto->hashName());
            $fotoName = $foto->hashName();
        }

        $kwitansiName = $unit->kwitansi; // default ke kwitansi lama
        if ($request->hasFile('kwitansi')) {
            $kwitansi = $request->file('kwitansi');
            $kwitansi->storeAs('public/kwitansi', $kwitansi->hashName());
            $kwitansiName = $kwitansi->hashName();
        }

        // Update data
        $unit->update([
            'tanggal' => $request->tanggal,
            'lokasi_id' => $request->lokasi_id,
            'kondisi' => $validated['kondisi'],
            'sumber_id' => $request->sumber_id,
            'harga' => $request->harga,
            'nb' => $request->nb,
            'foto' => $fotoName,
            'kwitansi' => $kwitansiName,
        ]);

        return back()->with('success', 'Alhamdulillah, Unit berhasil diperbarui.');
    }


    // // Menghapus eksemplar
    public function hapus(Aset_unit $unit, $id)
    {
        $unit = Aset_unit::findOrFail($id);

        $unit->delete();
        return back()->with('success', 'Alhamdulillah, Unit berhasil dihapus.');
    }
    public function detail(Aset_unit $unit, $id)
    {
        $unit = Aset_unit::findOrFail($id);

        return view('detailscanaset', compact('unit'));
    }

    public function export($lokasi_id = null)
    {
        // Jika ada lokasi_id, ambil data per lokasi
        if ($lokasi_id) {
            $lokasi = Aset_lokasi::find($lokasi_id);

            if (!$lokasi) {
                return back()->with('error', 'Astaghfirullah, Tidak ada data lokasi yang ditemukan');
            }

            $unit = Aset_unit::where('lokasi_id', $lokasi_id)->get();

            if ($unit->isEmpty()) {
                return back()->with('error', 'Astaghfirullah, Tidak ada data yang ditemukan untuk lokasi yang dimaksud');
            }

            $judul = 'Laporan Data Aset di Lokasi: ' . $lokasi->lokasi;
            $fileName = 'Data_Aset_Lokasi_' . str_replace(' ', '_', $lokasi->lokasi) . '.xlsx';
        } else {
            // Jika tidak ada lokasi_id → ambil semua data
            $unit = Aset_unit::with(['aset.kategori', 'sumber', 'lokasi'])->get();

            if ($unit->isEmpty()) {
                return back()->with('error', 'Astaghfirullah, Tidak ada data aset yang ditemukan');
            }

            $judul = 'Laporan Seluruh Data Aset';
            $fileName = 'Data_Seluruh_Aset.xlsx';
        }

        // Membuat Spreadsheet baru
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Judul
        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', $judul);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header tabel
        $headers = ['ID', 'No. Inventaris', 'Nama', 'NB', 'Kategori', 'Volume', 'Harga', 'Tanggal Pembelian', 'Sumber Dana', 'Kondisi', 'Lokasi'];
        $colIndex = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($colIndex . '3', $header);
            $sheet->getStyle($colIndex . '3')->getFont()->setBold(true);
            $sheet->getStyle($colIndex . '3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle($colIndex . '3')->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('03FCAD');
            $colIndex++;
        }

        // Isi data
        $row = 4;
        $no = 1; // nomor urut dimulai dari 1
        foreach ($unit as $item) {
            $sheet->setCellValue('A' . $row, $no);
            $sheet->setCellValue('B' . $row, $item->aset->kategori->kode . '/' . 
                Carbon::parse($item->tanggal)->isoFormat('DD.MM.YY') . '/' . 
                $item->sumber->kode . '/' . 
                str_pad($item->aset->id + 1, 4, '0', STR_PAD_LEFT) . '-' . 
                $item->kode_unit);
            $sheet->setCellValue('C' . $row, $item->aset->nama);
            $sheet->setCellValue('D' . $row, $item->nb);
            $sheet->setCellValue('E' . $row, $item->aset->kategori->kategori);
            $sheet->setCellValue('F' . $row, Aset_unit::where('aset_id', $item->aset_id)->count());
            $sheet->setCellValue('G' . $row, number_format($item->harga, 0, ',', '.'));
            $sheet->setCellValue('H' . $row, Carbon::parse($item->tanggal)->isoFormat('D MMMM Y'));
            $sheet->setCellValue('I' . $row, $item->sumber->sumberdana);
            $sheet->setCellValue('J' . $row, $item->kondisi);
            $sheet->setCellValue('K' . $row, $item->lokasi->lokasi ?? '-');

            $row++;
            $no++;
        }


        // Border dan autosize
        $lastRow = $row - 1;
        $sheet->getStyle('A3:K' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        foreach (range('A', 'K') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Export file
        $writer = new Xlsx($spreadsheet);
        return response()->stream(
            function () use ($writer) {
                $writer->save('php://output');
            },
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Cache-Control' => 'max-age=0',
            ]
        );
    }



    // Fungsi untuk membuat kode eksemplar otomatis
    private function generateKodeUnit(Aset $aset)
    {
        $lastUnit = Aset_unit::where('aset_id', $aset->id)
            ->orderBy('id', 'desc')
            ->first();

        $lastNumber = $lastUnit ? (int)substr($lastUnit->kode_unit, -4) : 0;
        $newNumber = $lastNumber + 1;

        return str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }





}
