<?php
// app/Http/Controllers/User/WishlistAlatController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\WishlistAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class WishlistAlatController extends Controller
{
    public function index()
    {
        $wishlists = WishlistAlat::with('alat')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('user.wishlist-alat.index', compact('wishlists'));
    }

    /**
     * Toggle wishlist alat (add/remove)
     */
    public function toggle(Request $request, $alatId)
    {
        try {
            Log::info('Wishlist alat toggle dipanggil', [
                'user_id' => Auth::id(),
                'alat_id' => $alatId,
                'method' => $request->method(),
                'ajax' => $request->ajax()
            ]);
            
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }
            
            $userId = Auth::id();
            $alat = Alat::find($alatId);
            
            if (!$alat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Alat tidak ditemukan'
                ], 404);
            }
            
            // Cek apakah sudah ada di wishlist
            $wishlist = WishlistAlat::where('user_id', $userId)
                ->where('alat_id', $alatId)
                ->first();
                
            if ($wishlist) {
                // Hapus dari wishlist
                $wishlist->delete();
                Log::info('Wishlist alat dihapus', ['wishlist_id' => $wishlist->id]);
                
                return response()->json([
                    'success' => true,
                    'is_wishlisted' => false,
                    'message' => 'Alat dihapus dari wishlist'
                ]);
            } else {
                // Tambah ke wishlist
                $newWishlist = WishlistAlat::create([
                    'user_id' => $userId,
                    'alat_id' => $alatId
                ]);
                Log::info('Wishlist alat ditambahkan', ['wishlist' => $newWishlist]);
                
                return response()->json([
                    'success' => true,
                    'is_wishlisted' => true,
                    'message' => 'Alat ditambahkan ke wishlist'
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Wishlist alat toggle error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function remove($id)
    {
        try {
            $wishlist = WishlistAlat::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();
                
            $wishlist->delete();
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Alat berhasil dihapus dari wishlist'
                ]);
            }
            
            return redirect()->route('user.wishlist-alat.index')
                ->with('success', 'Alat berhasil dihapus dari wishlist');
                
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan'
                ], 500);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan');
        }
    }
    
    public function count()
    {
        try {
            $count = WishlistAlat::where('user_id', Auth::id())->count();
            Log::info('Wishlist alat count: ' . $count);
            return response()->json(['count' => $count]);
        } catch (\Exception $e) {
            return response()->json(['count' => 0]);
        }
    }
    
    public function removeSelected(Request $request)
    {
        try {
            $ids = $request->input('ids', []);
            
            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada item yang dipilih'
                ], 422);
            }
            
            $deleted = WishlistAlat::where('user_id', Auth::id())
                ->whereIn('id', $ids)
                ->delete();
            
            return response()->json([
                'success' => true,
                'deleted_count' => $deleted,
                'message' => $deleted . ' alat dihapus dari wishlist'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function selectAll(Request $request)
    {
        try {
            $count = WishlistAlat::where('user_id', Auth::id())->count();
            
            return response()->json([
                'success' => true,
                'selected_count' => $count,
                'message' => 'Semua item dipilih'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Pinjam selected items dari wishlist alat
     * PERBAIKAN: Redirect ke halaman peminjaman alat dengan parameter URL
     */
    public function pinjamSelected(Request $request)
    {
        try {
            $ids = $request->input('ids', []);
            
            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada alat yang dipilih'
                ], 422);
            }
            
            $selectedItems = WishlistAlat::with('alat')
                ->where('user_id', Auth::id())
                ->whereIn('id', $ids)
                ->get();
            
            if ($selectedItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada alat yang dipilih'
                ], 422);
            }
            
            // Jika hanya 1 alat, redirect langsung ke halaman peminjaman biasa
            if ($selectedItems->count() == 1) {
                $item = $selectedItems->first();
                return response()->json([
                    'success' => true,
                    'message' => 'Redirect ke halaman peminjaman',
                    'redirect' => route('user.alat.pinjam-form', $item->alat_id)
                ]);
            }
            
            // Jika lebih dari 1, kirim via URL parameter (multi mode)
            $alatIds = $selectedItems->pluck('alat_id')->toArray();
            $idsString = implode(',', $alatIds);
            
            Log::info('Multi pinjam alat - IDs: ' . $idsString);
            
            return response()->json([
                'success' => true,
                'message' => 'Silakan isi detail peminjaman untuk ' . $selectedItems->count() . ' alat',
                'redirect' => route('user.peminjaman-alat.create', ['multi' => 1, 'ids' => $idsString])
            ]);
            
        } catch (\Exception $e) {
            Log::error('Pinjam selected error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}