<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PeminjamanRuangan;
use App\Models\PeminjamanAlat;
use App\Models\Ruangan;
use App\Models\Alat;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Default values
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $tipePeminjaman = $request->input('tipe_peminjaman', 'all');
        $ruanganId = $request->input('ruangan_id', 'all');
        $alatId = $request->input('alat_id', 'all');
        
        // Get all ruangan and alat for filter dropdowns
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();
        $alat = Alat::orderBy('nama_alat')->get();
        
        // Query peminjaman ruangan
        $peminjamanRuanganQuery = PeminjamanRuangan::with(['user', 'ruangan'])
            ->whereBetween('tanggal', [$startDate, $endDate]);
        
        if ($ruanganId != 'all') {
            $peminjamanRuanganQuery->where('ruangan_id', $ruanganId);
        }
        
        $peminjamanRuangan = $peminjamanRuanganQuery->orderBy('tanggal', 'desc')->get();
        
        // Query peminjaman alat
        $peminjamanAlatQuery = PeminjamanAlat::with(['user', 'alat'])
            ->whereBetween('tanggal_mulai', [$startDate, $endDate]);
        
        if ($alatId != 'all') {
            $peminjamanAlatQuery->where('alat_id', $alatId);
        }
        
        $peminjamanAlat = $peminjamanAlatQuery->orderBy('tanggal_mulai', 'desc')->get();
        
        // Combine all peminjaman based on tipe
        $peminjaman = collect();
        if ($tipePeminjaman == 'all' || $tipePeminjaman == 'ruangan') {
            $peminjaman = $peminjaman->merge($peminjamanRuangan);
        }
        if ($tipePeminjaman == 'all' || $tipePeminjaman == 'alat') {
            $peminjaman = $peminjaman->merge($peminjamanAlat);
        }
        
        // Total counts
        $totalPeminjamanRuangan = $peminjamanRuangan->count();
        $totalPeminjamanAlat = $peminjamanAlat->count();
        $totalPeminjaman = $peminjaman->count();
        
        // Status counts for Ruangan
        $statusCountsRuangan = [
            'menunggu' => $peminjamanRuangan->where('status', 'menunggu')->count(),
            'disetujui' => $peminjamanRuangan->where('status', 'disetujui')->count(),
            'ditolak' => $peminjamanRuangan->where('status', 'ditolak')->count(),
            'selesai' => $peminjamanRuangan->where('status', 'selesai')->count(),
        ];
        
        // Status counts for Alat
        $statusCountsAlat = [
            'menunggu' => $peminjamanAlat->where('status', 'menunggu')->count(),
            'disetujui' => $peminjamanAlat->where('status', 'disetujui')->count(),
            'ditolak' => $peminjamanAlat->where('status', 'ditolak')->count(),
            'selesai' => $peminjamanAlat->where('status', 'selesai')->count(),
        ];
        
        // Combined status counts
        $statusCounts = [
            'menunggu' => $statusCountsRuangan['menunggu'] + $statusCountsAlat['menunggu'],
            'disetujui' => $statusCountsRuangan['disetujui'] + $statusCountsAlat['disetujui'],
            'ditolak' => $statusCountsRuangan['ditolak'] + $statusCountsAlat['ditolak'],
            'selesai' => $statusCountsRuangan['selesai'] + $statusCountsAlat['selesai'],
        ];
        
        // ============ DATA UNTUK GRAFIK ============
        
        // 1. Peminjaman per hari (untuk trend chart)
        $peminjamanPerHari = collect();
        
        // Gabungkan peminjaman ruangan dan alat per hari
        $ruanganPerHari = PeminjamanRuangan::select(DB::raw('DATE(tanggal) as tanggal'), DB::raw('count(*) as total'))
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->when($ruanganId != 'all', function($query) use ($ruanganId) {
                return $query->where('ruangan_id', $ruanganId);
            })
            ->groupBy(DB::raw('DATE(tanggal)'))
            ->orderBy('tanggal', 'asc')
            ->get();
        
        $alatPerHari = PeminjamanAlat::select(DB::raw('DATE(tanggal_mulai) as tanggal'), DB::raw('count(*) as total'))
            ->whereBetween('tanggal_mulai', [$startDate, $endDate])
            ->when($alatId != 'all', function($query) use ($alatId) {
                return $query->where('alat_id', $alatId);
            })
            ->groupBy(DB::raw('DATE(tanggal_mulai)'))
            ->orderBy('tanggal', 'asc')
            ->get();
        
        // Merge and sum peminjaman per hari
        $allDays = $ruanganPerHari->concat($alatPerHari);
        $peminjamanPerHari = $allDays->groupBy('tanggal')->map(function($items) {
            return [
                'tanggal' => Carbon::parse($items->first()->tanggal)->format('d M'),
                'total' => $items->sum('total'),
                'full_date' => $items->first()->tanggal
            ];
        })->sortBy('full_date')->values();
        
        // 2. Ruangan teratas (paling sering dipinjam)
        $ruanganTeratas = PeminjamanRuangan::select('ruangan_id', DB::raw('count(*) as total'))
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->when($ruanganId != 'all', function($query) use ($ruanganId) {
                return $query->where('ruangan_id', $ruanganId);
            })
            ->with('ruangan')
            ->groupBy('ruangan_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return (object)[
                    'id' => $item->ruangan_id,
                    'nama' => $item->ruangan->nama_ruangan ?? 'Tidak Diketahui',
                    'total' => $item->total
                ];
            });
        
        // Get ruangan terbanyak
        $ruanganTerbanyakData = PeminjamanRuangan::select('ruangan_id', DB::raw('count(*) as total'))
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->when($ruanganId != 'all', function($query) use ($ruanganId) {
                return $query->where('ruangan_id', $ruanganId);
            })
            ->with('ruangan')
            ->groupBy('ruangan_id')
            ->orderBy('total', 'desc')
            ->first();
        
        $ruanganTerbanyak = $ruanganTerbanyakData && $ruanganTerbanyakData->ruangan 
            ? $ruanganTerbanyakData->ruangan->nama_ruangan 
            : '-';
        
        // 3. Alat teratas (paling sering dipinjam)
        $alatTeratas = PeminjamanAlat::select('alat_id', DB::raw('count(*) as total'))
            ->whereBetween('tanggal_mulai', [$startDate, $endDate])
            ->when($alatId != 'all', function($query) use ($alatId) {
                return $query->where('alat_id', $alatId);
            })
            ->with('alat')
            ->groupBy('alat_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return (object)[
                    'id' => $item->alat_id,
                    'nama' => $item->alat->nama_alat ?? 'Tidak Diketahui',
                    'total' => $item->total
                ];
            });
        
        // Get alat terbanyak
        $alatTerbanyakData = PeminjamanAlat::select('alat_id', DB::raw('count(*) as total'))
            ->whereBetween('tanggal_mulai', [$startDate, $endDate])
            ->when($alatId != 'all', function($query) use ($alatId) {
                return $query->where('alat_id', $alatId);
            })
            ->with('alat')
            ->groupBy('alat_id')
            ->orderBy('total', 'desc')
            ->first();
        
        $alatTerbanyak = $alatTerbanyakData && $alatTerbanyakData->alat 
            ? $alatTerbanyakData->alat->nama_alat 
            : '-';
        
        return view('admin.laporan.index', compact(
            'startDate',
            'endDate',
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
            'statusCountsRuangan',
            'statusCountsAlat',
            'statusCounts',
            'ruanganTerbanyak',
            'alatTerbanyak',
            'peminjamanPerHari',
            'ruanganTeratas',
            'alatTeratas'
        ));
    }
    
    /**
     * Export laporan ke PDF
     */
    public function exportPdf(Request $request)
    {
        // Sama seperti di atas, untuk export PDF
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $tipePeminjaman = $request->input('tipe_peminjaman', 'all');
        $ruanganId = $request->input('ruangan_id', 'all');
        $alatId = $request->input('alat_id', 'all');
        
        $ruangan = Ruangan::orderBy('nama_ruangan')->get();
        $alat = Alat::orderBy('nama_alat')->get();
        
        $peminjamanRuangan = PeminjamanRuangan::with(['user', 'ruangan'])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->when($ruanganId != 'all', function($query) use ($ruanganId) {
                return $query->where('ruangan_id', $ruanganId);
            })
            ->orderBy('tanggal', 'desc')
            ->get();
        
        $peminjamanAlat = PeminjamanAlat::with(['user', 'alat'])
            ->whereBetween('tanggal_mulai', [$startDate, $endDate])
            ->when($alatId != 'all', function($query) use ($alatId) {
                return $query->where('alat_id', $alatId);
            })
            ->orderBy('tanggal_mulai', 'desc')
            ->get();
        
        $peminjaman = collect();
        if ($tipePeminjaman == 'all' || $tipePeminjaman == 'ruangan') {
            $peminjaman = $peminjaman->merge($peminjamanRuangan);
        }
        if ($tipePeminjaman == 'all' || $tipePeminjaman == 'alat') {
            $peminjaman = $peminjaman->merge($peminjamanAlat);
        }
        
        $totalPeminjamanRuangan = $peminjamanRuangan->count();
        $totalPeminjamanAlat = $peminjamanAlat->count();
        $totalPeminjaman = $peminjaman->count();
        
        $statusCounts = [
            'menunggu' => $peminjamanRuangan->where('status', 'menunggu')->count() + $peminjamanAlat->where('status', 'menunggu')->count(),
            'disetujui' => $peminjamanRuangan->where('status', 'disetujui')->count() + $peminjamanAlat->where('status', 'disetujui')->count(),
            'ditolak' => $peminjamanRuangan->where('status', 'ditolak')->count() + $peminjamanAlat->where('status', 'ditolak')->count(),
            'selesai' => $peminjamanRuangan->where('status', 'selesai')->count() + $peminjamanAlat->where('status', 'selesai')->count(),
        ];
        
        // Data untuk grafik
        $ruanganPerHari = PeminjamanRuangan::select(DB::raw('DATE(tanggal) as tanggal'), DB::raw('count(*) as total'))
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->when($ruanganId != 'all', function($query) use ($ruanganId) {
                return $query->where('ruangan_id', $ruanganId);
            })
            ->groupBy(DB::raw('DATE(tanggal)'))
            ->orderBy('tanggal', 'asc')
            ->get();
        
        $alatPerHari = PeminjamanAlat::select(DB::raw('DATE(tanggal_mulai) as tanggal'), DB::raw('count(*) as total'))
            ->whereBetween('tanggal_mulai', [$startDate, $endDate])
            ->when($alatId != 'all', function($query) use ($alatId) {
                return $query->where('alat_id', $alatId);
            })
            ->groupBy(DB::raw('DATE(tanggal_mulai)'))
            ->orderBy('tanggal', 'asc')
            ->get();
        
        $allDays = $ruanganPerHari->concat($alatPerHari);
        $peminjamanPerHari = $allDays->groupBy('tanggal')->map(function($items) {
            return (object)[
                'tanggal' => Carbon::parse($items->first()->tanggal)->format('d/m'),
                'total' => $items->sum('total')
            ];
        })->sortBy(function($item) {
            return $item->tanggal;
        })->values();
        
        $ruanganTeratas = PeminjamanRuangan::select('ruangan_id', DB::raw('count(*) as total'))
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->when($ruanganId != 'all', function($query) use ($ruanganId) {
                return $query->where('ruangan_id', $ruanganId);
            })
            ->with('ruangan')
            ->groupBy('ruangan_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return (object)[
                    'nama' => $item->ruangan->nama_ruangan ?? 'Tidak Diketahui',
                    'total' => $item->total
                ];
            });
        
        $ruanganTerbanyakData = PeminjamanRuangan::select('ruangan_id', DB::raw('count(*) as total'))
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->when($ruanganId != 'all', function($query) use ($ruanganId) {
                return $query->where('ruangan_id', $ruanganId);
            })
            ->with('ruangan')
            ->groupBy('ruangan_id')
            ->orderBy('total', 'desc')
            ->first();
        
        $ruanganTerbanyak = $ruanganTerbanyakData && $ruanganTerbanyakData->ruangan 
            ? $ruanganTerbanyakData->ruangan->nama_ruangan 
            : '-';
        
        $alatTeratas = PeminjamanAlat::select('alat_id', DB::raw('count(*) as total'))
            ->whereBetween('tanggal_mulai', [$startDate, $endDate])
            ->when($alatId != 'all', function($query) use ($alatId) {
                return $query->where('alat_id', $alatId);
            })
            ->with('alat')
            ->groupBy('alat_id')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return (object)[
                    'nama' => $item->alat->nama_alat ?? 'Tidak Diketahui',
                    'total' => $item->total
                ];
            });
        
        $alatTerbanyakData = PeminjamanAlat::select('alat_id', DB::raw('count(*) as total'))
            ->whereBetween('tanggal_mulai', [$startDate, $endDate])
            ->when($alatId != 'all', function($query) use ($alatId) {
                return $query->where('alat_id', $alatId);
            })
            ->with('alat')
            ->groupBy('alat_id')
            ->orderBy('total', 'desc')
            ->first();
        
        $alatTerbanyak = $alatTerbanyakData && $alatTerbanyakData->alat 
            ? $alatTerbanyakData->alat->nama_alat 
            : '-';
        
        $data = compact(
            'startDate',
            'endDate',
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
            'ruanganTerbanyak',
            'alatTerbanyak',
            'peminjamanPerHari',
            'ruanganTeratas',
            'alatTeratas'
        );
        
        $pdf = Pdf::loadView('admin.laporan.pdf', $data);
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan_peminjaman_' . date('Ymd_His') . '.pdf');
    }
}