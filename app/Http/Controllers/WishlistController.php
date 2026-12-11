<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $barang = Barang::query()
            ->with(['kategori', 'pengguna'])
            ->whereIn('id_barang', $this->wishlistIds($request))
            ->orderByDesc('id_barang')
            ->get();

        return view('wishlist', compact('barang'));
    }

    public function store(Request $request, Barang $barang): RedirectResponse
    {
        $ids = $this->wishlistIds($request);

        if (! in_array((int) $barang->id_barang, $ids, true)) {
            $ids[] = (int) $barang->id_barang;
        }

        $request->session()->put('wishlist', $ids);

        return back()->with('success', 'Barang ditambahkan ke wishlist.');
    }

    public function destroy(Request $request, Barang $barang): RedirectResponse
    {
        $ids = array_values(array_diff($this->wishlistIds($request), [(int) $barang->id_barang]));
        $request->session()->put('wishlist', $ids);

        return back()->with('success', 'Barang dihapus dari wishlist.');
    }

    /**
     * @return list<int>
     */
    private function wishlistIds(Request $request): array
    {
        $ids = $request->session()->get('wishlist', []);

        if (! is_array($ids)) {
            return [];
        }

        return array_values(array_unique(array_filter(
            array_map('intval', $ids),
            fn (int $id): bool => $id > 0
        )));
    }
}
