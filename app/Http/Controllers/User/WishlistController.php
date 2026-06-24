<?php
// app/Http/Controllers/User/WishlistController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('ruangan')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        
        $selectedCount = Wishlist::where('user_id', Auth::id())
            ->where('is_selected', 1)
            ->count();
            
        return view('user.wishlist.index', compact('wishlists', 'selectedCount'));
    }
    
    public function toggleSelect(Request $request, $id)
    {
        try {
            $wishlist = Wishlist::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();
            
            $wishlist->is_selected = $request->selected;
            $wishlist->save();
            
            $selectedCount = Wishlist::where('user_id', Auth::id())
                ->where('is_selected', 1)
                ->count();
            
            return response()->json([
                'success' => true,
                'selected_count' => $selectedCount,
                'message' => $request->selected ? 'Item dipilih' : 'Item tidak dipilih'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan'
            ], 500);
        }
    }
    
    public function selectAll()
    {
        try {
            Wishlist::where('user_id', Auth::id())
                ->update(['is_selected' => 1]);
            
            $selectedCount = Wishlist::where('user_id', Auth::id())
                ->where('is_selected', 1)
                ->count();
            
            return response()->json([
                'success' => true,
                'selected_count' => $selectedCount,
                'message' => 'Semua item dipilih'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan'
            ], 500);
        }
    }
    
    /**
     * Pinjam ruangan yang dipilih dari wishlist
     * PERBAIKAN: Gunakan parameter URL untuk multi pinjam
     */
    public function pinjamSelected()
    {
        $selectedItems = Wishlist::with('ruangan')
            ->where('user_id', Auth::id())
            ->where('is_selected', 1)
            ->get();
        
        Log::info('Pinjam Selected - Jumlah item: ' . $selectedItems->count());
        
        if ($selectedItems->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada ruangan yang dipilih');
        }
        
        // Jika hanya 1 ruangan
        if ($selectedItems->count() == 1) {
            $item = $selectedItems->first();
            Log::info('Single pinjam - Ruangan ID: ' . $item->ruangan_id);
            return redirect()->route('user.peminjaman-ruangan.create', [
                'ruangan' => $item->ruangan_id
            ]);
        }
        
        // Jika lebih dari 1, kirim via URL parameter (bukan session)
        $ruanganIds = $selectedItems->pluck('ruangan_id')->toArray();
        $idsString = implode(',', $ruanganIds);
        
        Log::info('Multi pinjam - Ruangan IDs: ' . $idsString);
        
        return redirect()->route('user.peminjaman-ruangan.create', [
            'multi' => 1,
            'ids' => $idsString
        ])->with('success', 'Silakan isi detail peminjaman untuk ' . $selectedItems->count() . ' ruangan');
    }
    
    public function removeSelected()
    {
        try {
            $deleted = Wishlist::where('user_id', Auth::id())
                ->where('is_selected', 1)
                ->delete();
            
            return response()->json([
                'success' => true,
                'deleted_count' => $deleted,
                'message' => $deleted . ' ruangan dihapus dari wishlist'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan'
            ], 500);
        }
    }

    public function toggle(Request $request, $ruanganId)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan login terlebih dahulu'
                ], 401);
            }
            
            $userId = Auth::id();
            $ruangan = Ruangan::find($ruanganId);
            
            if (!$ruangan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ruangan tidak ditemukan'
                ], 404);
            }
            
            $wishlist = Wishlist::where('user_id', $userId)
                ->where('ruangan_id', $ruanganId)
                ->first();
                
            if ($wishlist) {
                $wishlist->delete();
                return response()->json([
                    'success' => true,
                    'is_wishlisted' => false,
                    'message' => 'Ruangan dihapus dari wishlist'
                ]);
            } else {
                Wishlist::create([
                    'user_id' => $userId,
                    'ruangan_id' => $ruanganId,
                    'is_selected' => 1
                ]);
                
                return response()->json([
                    'success' => true,
                    'is_wishlisted' => true,
                    'message' => 'Ruangan ditambahkan ke wishlist'
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Wishlist toggle error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function remove($id)
    {
        try {
            $wishlist = Wishlist::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();
                
            $wishlist->delete();
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Ruangan berhasil dihapus dari wishlist'
                ]);
            }
            
            return redirect()->route('user.wishlist.index')
                ->with('success', 'Ruangan berhasil dihapus dari wishlist');
                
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
            $count = Wishlist::where('user_id', Auth::id())->count();
            return response()->json(['count' => $count]);
        } catch (\Exception $e) {
            return response()->json(['count' => 0]);
        }
    }
}