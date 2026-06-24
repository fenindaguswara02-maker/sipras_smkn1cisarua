<?php
// app/Http/Controllers/Admin/AlatController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AlatController extends Controller
{
    /**
     * Display a listing of the alat.
     */
    public function index(Request $request)
    {
        $alat = Alat::paginate(15);
        $stats = [
            'total' => Alat::count(),
            'tersedia' => Alat::where('status', 'tersedia')->where('jumlah_tersedia', '>', 0)->count(),
            'dipinjam' => Alat::where('status', 'dipinjam')->count(),
            'maintenance' => Alat::where('status', 'maintenance')->count(),
            'rusak' => Alat::where('kondisi', '!=', 'baik')->count(),
        ];
        $kategoris = Alat::select('kategori')->whereNotNull('kategori')->distinct()->pluck('kategori');
        $statuses = ['tersedia', 'dipinjam', 'maintenance'];
        $kondisis = ['baik', 'rusak_ringan', 'rusak_berat'];
        
        return view('admin.alat', compact('alat', 'stats', 'kategoris', 'statuses', 'kondisis'));
    }

    /**
     * Get data for AJAX (DataTable)
     */
    public function getData(Request $request)
    {
        $query = Alat::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_alat', 'like', "%{$search}%")
                  ->orWhere('kode_alat', 'like', "%{$search}%")
                  ->orWhere('merk', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $alat = $query->orderBy('created_at', 'desc')->paginate(15);
        
        $stats = [
            'total' => Alat::count(),
            'tersedia' => Alat::where('status', 'tersedia')->where('jumlah_tersedia', '>', 0)->count(),
            'dipinjam' => Alat::where('status', 'dipinjam')->count(),
            'maintenance' => Alat::where('status', 'maintenance')->count(),
            'rusak' => Alat::where('kondisi', '!=', 'baik')->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $alat->items(),
            'current_page' => $alat->currentPage(),
            'last_page' => $alat->lastPage(),
            'per_page' => $alat->perPage(),
            'total' => $alat->total(),
            'prev_page_url' => $alat->previousPageUrl(),
            'next_page_url' => $alat->nextPageUrl(),
            'stats' => $stats
        ]);
    }

    /**
     * Get single alat for AJAX
     */
    public function getAlat($id)
    {
        $alat = Alat::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $alat
        ]);
    }

    /**
     * Store a newly created alat in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_alat' => 'required|string|max:50|unique:alat,kode_alat',
            'nama_alat' => 'required|string|max:200',
            'kategori' => 'nullable|string|max:100',
            'merk' => 'nullable|string|max:100',
            'spesifikasi' => 'nullable|string',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:20',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'lokasi' => 'nullable|string|max:200',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:tersedia,dipinjam,maintenance',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->except('gambar');
            $data['jumlah_tersedia'] = $request->status == 'tersedia' ? $request->jumlah : 0;

            if ($request->hasFile('gambar')) {
                $file = $request->file('gambar');
                $filename = time() . '_' . Str::slug($request->nama_alat) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('alat', $filename, 'public');
                $data['gambar'] = $path;
            }

            Alat::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Alat berhasil ditambahkan!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified alat in storage.
     */
    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_alat' => 'required|string|max:50|unique:alat,kode_alat,' . $id,
            'nama_alat' => 'required|string|max:200',
            'kategori' => 'nullable|string|max:100',
            'merk' => 'nullable|string|max:100',
            'spesifikasi' => 'nullable|string',
            'jumlah' => 'required|integer|min:0',
            'satuan' => 'required|string|max:20',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'lokasi' => 'nullable|string|max:200',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:tersedia,dipinjam,maintenance',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->except('gambar', '_method');
            
            if ($request->status == 'tersedia') {
                $data['jumlah_tersedia'] = $request->jumlah;
            } elseif ($request->status == 'dipinjam') {
                $data['jumlah_tersedia'] = 0;
            } else {
                $data['jumlah_tersedia'] = 0;
            }

            if ($request->hasFile('gambar')) {
                if ($alat->gambar && Storage::disk('public')->exists($alat->gambar)) {
                    Storage::disk('public')->delete($alat->gambar);
                }
                
                $file = $request->file('gambar');
                $filename = time() . '_' . Str::slug($request->nama_alat) . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('alat', $filename, 'public');
                $data['gambar'] = $path;
            }

            $alat->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Alat berhasil diperbarui!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified alat from storage.
     */
    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        
        try {
            if ($alat->gambar && Storage::disk('public')->exists($alat->gambar)) {
                Storage::disk('public')->delete($alat->gambar);
            }
            
            $alat->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Alat berhasil dihapus!'
            ]);
                
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check kode alat availability (AJAX)
     */
    public function checkKode(Request $request)
    {
        $kode = $request->input('kode_alat');
        $id = $request->input('id');
        
        $exists = Alat::where('kode_alat', $kode);
        
        if ($id) {
            $exists->where('id', '!=', $id);
        }
        
        return response()->json([
            'available' => !$exists->exists()
        ]);
    }
}