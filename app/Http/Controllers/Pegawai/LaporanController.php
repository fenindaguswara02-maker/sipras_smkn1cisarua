<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanAlat;
use App\Models\Ruangan;
use App\Models\Alat;
use App\Models\LogActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    /**
     * Menampilkan halaman laporan peminjaman ruangan dan alat
     */
    public function index(Request $request)
    {
        try {
            // Set default tanggal (bulan berjalan)
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            $tipePeminjaman = $request->input('tipe_peminjaman', 'all');
            $ruanganId = $request->input('ruangan_id', 'all');
            $alatId = $request->input('alat_id', 'all');
            
            // Validasi tanggal
            if (Carbon::parse($startDate)->gt(Carbon::parse($endDate))) {
                return redirect()->back()->with('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai!');
            }
            
            // Get semua ruangan dan alat untuk dropdown
            $ruangan = Ruangan::orderBy('nama_ruangan')->get();
            $alat = Alat::orderBy('nama_alat')->get();
            
            // ========== PEMINJAMAN RUANGAN ==========
            $queryRuangan = PeminjamanRuangan::with(['ruangan', 'user']);
            
            // Filter tanggal untuk ruangan
            if ($startDate && $endDate) {
                $queryRuangan->where(function($q) use ($startDate, $endDate) {
                    $q->whereBetween('tanggal', [$startDate, $endDate])
                      ->orWhere(function($query) use ($startDate, $endDate) {
                          $query->where('tanggal', '>=', $startDate)
                                ->where('tanggal', '<=', $endDate);
                      });
                });
            }
            
            // Filter berdasarkan ruangan
            if ($ruanganId !== 'all') {
                $queryRuangan->where('ruangan_id', $ruanganId);
            }
            
            $peminjamanRuangan = $queryRuangan->orderBy('tanggal', 'desc')
                               ->orderBy('jam_mulai', 'desc')
                               ->get();
            
            // ========== PEMINJAMAN ALAT ==========
            $queryAlat = PeminjamanAlat::with(['alat', 'user']);
            
            // Filter tanggal untuk alat
            if ($startDate && $endDate) {
                $queryAlat->where(function($q) use ($startDate, $endDate) {
                    $q->whereBetween('tanggal_mulai', [$startDate, $endDate])
                      ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                      ->orWhere(function($query) use ($startDate, $endDate) {
                          $query->where('tanggal_mulai', '<=', $startDate)
                                ->where('tanggal_selesai', '>=', $endDate);
                      });
                });
            }
            
            // Filter berdasarkan alat
            if ($alatId !== 'all') {
                $queryAlat->where('alat_id', $alatId);
            }
            
            $peminjamanAlat = $queryAlat->orderBy('tanggal_mulai', 'desc')
                               ->orderBy('created_at', 'desc')
                               ->get();
            
            // ========== GABUNGKAN BERDASARKAN TIPE ==========
            if ($tipePeminjaman == 'ruangan') {
                $peminjaman = $peminjamanRuangan;
            } elseif ($tipePeminjaman == 'alat') {
                $peminjaman = $peminjamanAlat;
            } else {
                // Gabungkan dan urutkan berdasarkan created_at
                $peminjaman = $peminjamanRuangan->concat($peminjamanAlat)
                    ->sortByDesc(function($item) {
                        return $item->created_at;
                    })
                    ->values();
            }
            
            // ========== HITUNG STATISTIK ==========
            $totalPeminjamanRuangan = $peminjamanRuangan->count();
            $totalPeminjamanAlat = $peminjamanAlat->count();
            $totalPeminjaman = $totalPeminjamanRuangan + $totalPeminjamanAlat;
            
            // Status counts untuk ruangan
            $statusCountsRuangan = [
                'menunggu' => $peminjamanRuangan->whereIn('status', ['menunggu', 'pending'])->count(),
                'disetujui' => $peminjamanRuangan->whereIn('status', ['disetujui', 'approved'])->count(),
                'ditolak' => $peminjamanRuangan->whereIn('status', ['ditolak', 'rejected'])->count(),
                'selesai' => $peminjamanRuangan->where('status', 'selesai')->count(),
                'dibatalkan' => $peminjamanRuangan->whereIn('status', ['dibatalkan', 'cancelled'])->count(),
            ];
            
            // Status counts untuk alat
            $statusCountsAlat = [
                'menunggu' => $peminjamanAlat->whereIn('status', ['menunggu', 'pending'])->count(),
                'disetujui' => $peminjamanAlat->whereIn('status', ['disetujui', 'approved'])->count(),
                'ditolak' => $peminjamanAlat->whereIn('status', ['ditolak', 'rejected'])->count(),
                'selesai' => $peminjamanAlat->where('status', 'selesai')->count(),
                'dibatalkan' => $peminjamanAlat->whereIn('status', ['dibatalkan', 'cancelled'])->count(),
            ];
            
            // Status counts gabungan
            $statusCounts = [
                'menunggu' => $statusCountsRuangan['menunggu'] + $statusCountsAlat['menunggu'],
                'disetujui' => $statusCountsRuangan['disetujui'] + $statusCountsAlat['disetujui'],
                'ditolak' => $statusCountsRuangan['ditolak'] + $statusCountsAlat['ditolak'],
                'selesai' => $statusCountsRuangan['selesai'] + $statusCountsAlat['selesai'],
                'dibatalkan' => $statusCountsRuangan['dibatalkan'] + $statusCountsAlat['dibatalkan'],
            ];
            
            // Ruangan paling sering dipinjam
            $ruanganTerbanyak = $this->getRuanganTerbanyak($peminjamanRuangan);
            
            // Alat paling sering dipinjam
            $alatTerbanyak = $this->getAlatTerbanyak($peminjamanAlat);
            
            // Format tanggal untuk display
            $formattedStartDate = Carbon::parse($startDate)->translatedFormat('d M Y');
            $formattedEndDate = Carbon::parse($endDate)->translatedFormat('d M Y');
            
            // Catat aktivitas melihat laporan
            $this->logActivity(
                'VIEW_LAPORAN',
                'laporan',
                null,
                'Mengakses halaman laporan peminjaman ruangan dan alat',
                null,
                [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'tipe_peminjaman' => $tipePeminjaman,
                    'ruangan_id' => $ruanganId,
                    'alat_id' => $alatId,
                    'total_data' => $totalPeminjaman
                ],
                $request
            );
            
            return view('pegawai.laporan.index', compact(
                'startDate',
                'endDate',
                'formattedStartDate',
                'formattedEndDate',
                'tipePeminjaman',
                'ruanganId',
                'alatId',
                'ruangan',
                'alat',
                'peminjamanRuangan',
                'peminjamanAlat',
                'peminjaman',
                'totalPeminjaman',
                'totalPeminjamanRuangan',
                'totalPeminjamanAlat',
                'statusCounts',
                'statusCountsRuangan',
                'statusCountsAlat',
                'ruanganTerbanyak',
                'alatTerbanyak'
            ));
            
        } catch (\Exception $e) {
            \Log::error('Error in LaporanController@index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Mendapatkan nama ruangan yang paling sering dipinjam
     */
    private function getRuanganTerbanyak($peminjaman)
    {
        if ($peminjaman->isEmpty()) {
            return '-';
        }
        
        $ruanganCounts = $peminjaman->groupBy('ruangan_id')->map->count();
        $topRuanganId = $ruanganCounts->sortDesc()->keys()->first();
        
        $topRuangan = $peminjaman->firstWhere('ruangan_id', $topRuanganId);
        
        if ($topRuangan && $topRuangan->ruangan) {
            return $topRuangan->ruangan->nama_ruangan;
        }
        
        return '-';
    }
    
    /**
     * Mendapatkan nama alat yang paling sering dipinjam
     */
    private function getAlatTerbanyak($peminjaman)
    {
        if ($peminjaman->isEmpty()) {
            return '-';
        }
        
        $alatCounts = $peminjaman->groupBy('alat_id')->map(function($items) {
            return $items->sum('jumlah');
        });
        
        $topAlatId = $alatCounts->sortDesc()->keys()->first();
        
        $topAlat = $peminjaman->firstWhere('alat_id', $topAlatId);
        
        if ($topAlat && $topAlat->alat) {
            return $topAlat->alat->nama_alat;
        }
        
        return '-';
    }
    
    /**
     * Export laporan ke PDF
     */
    public function exportPDF(Request $request)
    {
        try {
            // Validasi request
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);
            
            // Ambil parameter
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $tipePeminjaman = $request->input('tipe_peminjaman', 'all');
            $ruanganId = $request->input('ruangan_id', 'all');
            $alatId = $request->input('alat_id', 'all');
            
            // Ambil data laporan
            $data = $this->getLaporanData($startDate, $endDate, $tipePeminjaman, $ruanganId, $alatId);
            
            // Catat aktivitas export PDF
            $this->logActivity(
                'EXPORT_PDF',
                'laporan',
                null,
                'Mengekspor laporan peminjaman ke PDF',
                null,
                [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'tipe_peminjaman' => $tipePeminjaman,
                    'total_ruangan' => $data['totalPeminjamanRuangan'] ?? 0,
                    'total_alat' => $data['totalPeminjamanAlat'] ?? 0,
                    'format' => 'PDF'
                ],
                $request
            );
            
            // Load view untuk PDF
            $pdf = Pdf::loadView('pegawai.laporan.pdf', $data)
                ->setPaper('A4', 'landscape')
                ->setOptions([
                    'defaultFont' => 'sans-serif',
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'margin_top' => 20,
                    'margin_bottom' => 20,
                    'margin_left' => 15,
                    'margin_right' => 15
                ]);
            
            // Nama file
            $fileName = 'laporan_peminjaman_' . Carbon::now()->format('Ymd_His') . '.pdf';
            
            // Download PDF
            return $pdf->download($fileName);
            
        } catch (\Exception $e) {
            \Log::error('Error in LaporanController@exportPDF: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }
    
    /**
     * Export laporan ruangan ke PDF
     */
    public function exportPDFRuangan(Request $request)
    {
        try {
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            $ruanganId = $request->input('ruangan_id', 'all');
            
            $data = $this->getLaporanDataRuangan($startDate, $endDate, $ruanganId);
            
            $pdf = Pdf::loadView('pegawai.laporan.pdf_ruangan', $data)
                ->setPaper('A4', 'landscape');
            
            $fileName = 'laporan_peminjaman_ruangan_' . Carbon::now()->format('Ymd_His') . '.pdf';
            
            return $pdf->download($fileName);
            
        } catch (\Exception $e) {
            \Log::error('Error in LaporanController@exportPDFRuangan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal export PDF Ruangan: ' . $e->getMessage());
        }
    }
    
    /**
     * Export laporan alat ke PDF
     */
    public function exportPDFAlat(Request $request)
    {
        try {
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            $alatId = $request->input('alat_id', 'all');
            
            $data = $this->getLaporanDataAlat($startDate, $endDate, $alatId);
            
            $pdf = Pdf::loadView('pegawai.laporan.pdf_alat', $data)
                ->setPaper('A4', 'landscape');
            
            $fileName = 'laporan_peminjaman_alat_' . Carbon::now()->format('Ymd_His') . '.pdf';
            
            return $pdf->download($fileName);
            
        } catch (\Exception $e) {
            \Log::error('Error in LaporanController@exportPDFAlat: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal export PDF Alat: ' . $e->getMessage());
        }
    }
    
    /**
     * Export laporan ke Excel
     */
    public function exportExcel(Request $request)
    {
        try {
            // Validasi request
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);
            
            // Ambil parameter
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $tipePeminjaman = $request->input('tipe_peminjaman', 'all');
            $ruanganId = $request->input('ruangan_id', 'all');
            $alatId = $request->input('alat_id', 'all');
            
            // Ambil data laporan
            $data = $this->getLaporanData($startDate, $endDate, $tipePeminjaman, $ruanganId, $alatId);
            
            // Catat aktivitas export Excel
            $this->logActivity(
                'EXPORT_EXCEL',
                'laporan',
                null,
                'Mengekspor laporan peminjaman ke Excel',
                null,
                [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'tipe_peminjaman' => $tipePeminjaman,
                    'format' => 'Excel'
                ],
                $request
            );
            
            // Buat class anonymous untuk export Excel
            $export = new class($data) implements \Maatwebsite\Excel\Concerns\FromView, \Maatwebsite\Excel\Concerns\WithTitle, \Maatwebsite\Excel\Concerns\WithEvents {
                private $data;
                
                public function __construct($data)
                {
                    $this->data = $data;
                }
                
                public function view(): \Illuminate\Contracts\View\View
                {
                    return view('pegawai.laporan.excel', $this->data);
                }
                
                public function title(): string
                {
                    return 'Laporan Peminjaman';
                }
                
                public function registerEvents(): array
                {
                    return [
                        \Maatwebsite\Excel\Events\AfterSheet::class => function(\Maatwebsite\Excel\Events\AfterSheet $event) {
                            $sheet = $event->sheet->getDelegate();
                            
                            // Style header
                            $sheet->getStyle('A1:I1')->applyFromArray([
                                'font' => ['bold' => true, 'size' => 12],
                                'fill' => [
                                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                                    'startColor' => ['rgb' => '4F81BD']
                                ],
                                'font' => ['color' => ['rgb' => 'FFFFFF']]
                            ]);
                            
                            // Auto size columns
                            foreach (range('A', 'I') as $column) {
                                $sheet->getColumnDimension($column)->setAutoSize(true);
                            }
                        }
                    ];
                }
            };
            
            // Download Excel
            return Excel::download(
                $export,
                'laporan_peminjaman_' . Carbon::now()->format('Ymd_His') . '.xlsx'
            );
            
        } catch (\Exception $e) {
            \Log::error('Error in LaporanController@exportExcel: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal export Excel: ' . $e->getMessage());
        }
    }
    
    /**
     * Mengambil data untuk dashboard (AJAX)
     */
    public function dashboardData(Request $request)
    {
        try {
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            
            $data = $this->getStatistikData($startDate, $endDate);
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Mendapatkan statistik ruangan
     */
    public function getRuanganStats(Request $request)
    {
        try {
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            
            $stats = Ruangan::withCount(['peminjaman' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal', [$startDate, $endDate]);
            }])->get();
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Mendapatkan statistik alat
     */
    public function getAlatStats(Request $request)
    {
        try {
            $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
            
            $stats = Alat::withCount(['peminjaman' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_mulai', [$startDate, $endDate]);
            }])->get();
            
            return response()->json([
                'success' => true,
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Method helper untuk mengambil data laporan lengkap
     */
    private function getLaporanData($startDate, $endDate, $tipePeminjaman = 'all', $ruanganId = 'all', $alatId = 'all')
    {
        // Data peminjaman ruangan
        $queryRuangan = PeminjamanRuangan::with(['ruangan', 'user']);
        $queryRuangan->whereBetween('tanggal', [$startDate, $endDate]);
        if ($ruanganId !== 'all') {
            $queryRuangan->where('ruangan_id', $ruanganId);
        }
        $peminjamanRuangan = $queryRuangan->orderBy('tanggal', 'desc')->get();
        
        // Data peminjaman alat
        $queryAlat = PeminjamanAlat::with(['alat', 'user']);
        $queryAlat->whereBetween('tanggal_mulai', [$startDate, $endDate]);
        if ($alatId !== 'all') {
            $queryAlat->where('alat_id', $alatId);
        }
        $peminjamanAlat = $queryAlat->orderBy('tanggal_mulai', 'desc')->get();
        
        // Gabungkan berdasarkan tipe
        if ($tipePeminjaman == 'ruangan') {
            $peminjaman = $peminjamanRuangan;
        } elseif ($tipePeminjaman == 'alat') {
            $peminjaman = $peminjamanAlat;
        } else {
            $peminjaman = $peminjamanRuangan->concat($peminjamanAlat)->sortByDesc('created_at')->values();
        }
        
        // Statistik
        $totalPeminjamanRuangan = $peminjamanRuangan->count();
        $totalPeminjamanAlat = $peminjamanAlat->count();
        $totalPeminjaman = $totalPeminjamanRuangan + $totalPeminjamanAlat;
        
        // Status counts
        $statusCounts = [
            'menunggu' => $peminjaman->whereIn('status', ['menunggu', 'pending'])->count(),
            'disetujui' => $peminjaman->whereIn('status', ['disetujui', 'approved'])->count(),
            'ditolak' => $peminjaman->whereIn('status', ['ditolak', 'rejected'])->count(),
            'selesai' => $peminjaman->where('status', 'selesai')->count(),
            'dibatalkan' => $peminjaman->whereIn('status', ['dibatalkan', 'cancelled'])->count(),
        ];
        
        // Ruangan dan alat terbanyak
        $ruanganTerbanyak = $this->getRuanganTerbanyak($peminjamanRuangan);
        $alatTerbanyak = $this->getAlatTerbanyak($peminjamanAlat);
        
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();
        $alat = Alat::orderBy('nama_alat')->get();
        
        return [
            'peminjaman' => $peminjaman,
            'peminjamanRuangan' => $peminjamanRuangan,
            'peminjamanAlat' => $peminjamanAlat,
            'totalPeminjaman' => $totalPeminjaman,
            'totalPeminjamanRuangan' => $totalPeminjamanRuangan,
            'totalPeminjamanAlat' => $totalPeminjamanAlat,
            'statusCounts' => $statusCounts,
            'ruanganTerbanyak' => $ruanganTerbanyak,
            'alatTerbanyak' => $alatTerbanyak,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'ruanganId' => $ruanganId,
            'alatId' => $alatId,
            'tipePeminjaman' => $tipePeminjaman,
            'ruangan' => $ruangan,
            'alat' => $alat,
            'formattedStartDate' => Carbon::parse($startDate)->translatedFormat('d M Y'),
            'formattedEndDate' => Carbon::parse($endDate)->translatedFormat('d M Y'),
            'generatedAt' => Carbon::now()->translatedFormat('d M Y H:i:s'),
            'generatedBy' => auth()->user()->name ?? 'Pegawai',
        ];
    }
    
    /**
     * Method helper untuk mengambil data laporan ruangan saja
     */
    private function getLaporanDataRuangan($startDate, $endDate, $ruanganId = 'all')
    {
        $query = PeminjamanRuangan::with(['ruangan', 'user']);
        $query->whereBetween('tanggal', [$startDate, $endDate]);
        if ($ruanganId !== 'all') {
            $query->where('ruangan_id', $ruanganId);
        }
        
        $peminjaman = $query->orderBy('tanggal', 'desc')->get();
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();
        
        return [
            'peminjaman' => $peminjaman,
            'ruangan' => $ruangan,
            'ruanganId' => $ruanganId,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'formattedStartDate' => Carbon::parse($startDate)->translatedFormat('d M Y'),
            'formattedEndDate' => Carbon::parse($endDate)->translatedFormat('d M Y'),
            'generatedAt' => Carbon::now()->translatedFormat('d M Y H:i:s'),
            'generatedBy' => auth()->user()->name ?? 'Pegawai',
        ];
    }
    
    /**
     * Method helper untuk mengambil data laporan alat saja
     */
    private function getLaporanDataAlat($startDate, $endDate, $alatId = 'all')
    {
        $query = PeminjamanAlat::with(['alat', 'user']);
        $query->whereBetween('tanggal_mulai', [$startDate, $endDate]);
        if ($alatId !== 'all') {
            $query->where('alat_id', $alatId);
        }
        
        $peminjaman = $query->orderBy('tanggal_mulai', 'desc')->get();
        $alat = Alat::orderBy('nama_alat')->get();
        
        return [
            'peminjaman' => $peminjaman,
            'alat' => $alat,
            'alatId' => $alatId,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'formattedStartDate' => Carbon::parse($startDate)->translatedFormat('d M Y'),
            'formattedEndDate' => Carbon::parse($endDate)->translatedFormat('d M Y'),
            'generatedAt' => Carbon::now()->translatedFormat('d M Y H:i:s'),
            'generatedBy' => auth()->user()->name ?? 'Pegawai',
        ];
    }
    
    /**
     * Method helper untuk mengambil data statistik
     */
    private function getStatistikData($startDate, $endDate)
    {
        // Statistik per hari untuk ruangan
        $dailyRuanganStats = PeminjamanRuangan::select(
                \DB::raw('DATE(tanggal) as date'),
                \DB::raw('COUNT(*) as total'),
                \DB::raw('SUM(CASE WHEN status IN ("disetujui", "approved") THEN 1 ELSE 0 END) as approved'),
                \DB::raw('SUM(CASE WHEN status IN ("menunggu", "pending") THEN 1 ELSE 0 END) as pending')
            )
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->groupBy(\DB::raw('DATE(tanggal)'))
            ->orderBy('date')
            ->get();
        
        // Statistik per hari untuk alat
        $dailyAlatStats = PeminjamanAlat::select(
                \DB::raw('DATE(tanggal_mulai) as date'),
                \DB::raw('COUNT(*) as total'),
                \DB::raw('SUM(jumlah) as total_unit'),
                \DB::raw('SUM(CASE WHEN status IN ("disetujui", "approved") THEN 1 ELSE 0 END) as approved'),
                \DB::raw('SUM(CASE WHEN status IN ("menunggu", "pending") THEN 1 ELSE 0 END) as pending')
            )
            ->whereBetween('tanggal_mulai', [$startDate, $endDate])
            ->groupBy(\DB::raw('DATE(tanggal_mulai)'))
            ->orderBy('date')
            ->get();
        
        // Statistik per ruangan
        $ruanganStats = Ruangan::withCount(['peminjaman' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal', [$startDate, $endDate]);
            }])
            ->having('peminjaman_count', '>', 0)
            ->orderBy('peminjaman_count', 'desc')
            ->get();
        
        // Statistik per alat
        $alatStats = Alat::withCount(['peminjaman' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_mulai', [$startDate, $endDate]);
            }])
            ->having('peminjaman_count', '>', 0)
            ->orderBy('peminjaman_count', 'desc')
            ->get();
        
        return [
            'daily_ruangan' => $dailyRuanganStats,
            'daily_alat' => $dailyAlatStats,
            'ruangan' => $ruanganStats,
            'alat' => $alatStats,
            'total_ruangan' => $dailyRuanganStats->sum('total'),
            'total_alat' => $dailyAlatStats->sum('total'),
            'total_unit_alat' => $dailyAlatStats->sum('total_unit'),
        ];
    }
    
    // ==================== ACTIVITY LOG HELPER FUNCTIONS ====================

    /**
     * Helper function untuk mencatat aktivitas ke LogActivity
     */
    private function logActivity($action, $model, $modelId, $description, $oldData = null, $newData = null, $request = null)
    {
        try {
            $userId = null;
            $ipAddress = null;
            $userAgent = null;
            
            if ($request) {
                $ipAddress = $request->ip();
                $userAgent = $request->userAgent();
            } else {
                $ipAddress = request()->ip();
                $userAgent = request()->userAgent();
            }
            
            if (Auth::check()) {
                $userId = Auth::id();
            }
            
            // Map action ke tipe
            $tipe = $this->mapActionToTipe($action);
            
            // Format aktivitas
            $aktivitas = $action . ' - ' . $model;
            if ($modelId) {
                $aktivitas .= ' (ID: ' . $modelId . ')';
            }
            
            // Format deskripsi lengkap
            $fullDescription = $description;
            if ($oldData || $newData) {
                $fullDescription .= "\n\n📋 DETAIL:";
                if ($oldData) {
                    $fullDescription .= "\n• Data Lama: " . json_encode($oldData, JSON_PRETTY_PRINT);
                }
                if ($newData) {
                    $fullDescription .= "\n• Data Baru: " . json_encode($newData, JSON_PRETTY_PRINT);
                }
            }
            
            // Simpan ke LogActivity
            LogActivity::create([
                'user_id' => $userId,
                'tipe' => $tipe,
                'aktivitas' => $aktivitas,
                'deskripsi' => $fullDescription,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent
            ]);
            
            \Log::info('Activity logged: ' . $action . ' - ' . $description);
            
        } catch (\Exception $e) {
            \Log::error('Failed to log activity: ' . $e->getMessage());
        }
    }
    
    /**
     * Map action ke tipe yang sesuai dengan enum di tabel log_activities
     */
    private function mapActionToTipe($action)
    {
        $mapping = [
            'VIEW_LAPORAN' => 'login',
            'EXPORT_PDF' => 'create',
            'EXPORT_EXCEL' => 'create',
            'CREATE' => 'create',
            'UPDATE' => 'update',
            'UPDATE_STATUS' => 'approve',
            'DELETE' => 'delete',
        ];
        
        return $mapping[$action] ?? 'create';
    }
}