<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventoryRequest;
use App\Http\Requests\UpdateInventoryRequest;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InventoryController extends Controller
{
    /** kondisi (nilai form) => kolom stok di tabel inventories */
    public const CONDITION_COLUMNS = [
        'baik' => 'qty_baik',
        'rusak_ringan' => 'qty_rusak_ringan',
        'rusak_berat' => 'qty_rusak_berat',
        'dalam_perbaikan' => 'qty_perbaikan',
    ];

    public function index(Request $request)
    {
        $inventories = Inventory::with(['category', 'location'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($w) use ($s) {
                    $w->where('code', 'like', '%' . $s . '%')
                      ->orWhere('name', 'like', '%' . $s . '%');
                });
            })
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('location_id'), fn ($q) => $q->where('location_id', $request->location_id))
            ->when(
                $request->filled('condition') && isset(self::CONDITION_COLUMNS[$request->condition]),
                fn ($q) => $q->where(self::CONDITION_COLUMNS[$request->condition], '>', 0)
            )
            ->when($request->availability === 'tersedia', fn ($q) => $q->where('qty_baik', '>', 0))
            ->when($request->availability === 'habis', fn ($q) => $q->where('qty_baik', 0))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('inventories.index', [
            'inventories' => $inventories,
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('inventories.create', [
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function store(StoreInventoryRequest $request)
    {
        $data = $request->validated();

        $payload = [
            'code' => $data['code'],
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'location_id' => $data['location_id'],
            'description' => $data['description'] ?? null,
            'is_active' => true,
            // seluruh jumlah awal masuk ke kolom sesuai kondisi yang dipilih
            self::CONDITION_COLUMNS[$data['condition']] => $data['quantity'],
        ];

        if ($request->hasFile('photo')) {
            $payload['photo'] = $request->file('photo')->store('inventories', 'public');
        }

        Inventory::create($payload);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventaris berhasil ditambahkan.');
    }

    public function show(Inventory $inventory)
    {
        $inventory->load(['category', 'location']);

        return view('inventories.show', compact('inventory'));
    }

    public function edit(Inventory $inventory)
    {
        return view('inventories.edit', [
            'inventory' => $inventory,
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateInventoryRequest $request, Inventory $inventory)
    {
        $data = $request->validated();
        unset($data['photo']);

        if ($request->hasFile('photo')) {
            if ($inventory->photo) {
                Storage::disk('public')->delete($inventory->photo);
            }
            $data['photo'] = $request->file('photo')->store('inventories', 'public');
        }

        $inventory->update($data);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventaris berhasil diperbarui.');
    }

    public function destroy(Inventory $inventory)
    {
        $usedInLoans = Schema::hasTable('loan_details')
            && DB::table('loan_details')->where('inventory_id', $inventory->id)->exists();

        if ($usedInLoans || $inventory->qty_dipinjam > 0) {
            return redirect()->route('inventories.index')
                ->with('error', 'Inventaris sudah memiliki riwayat peminjaman dan tidak dapat dihapus. Nonaktifkan lewat menu Edit.');
        }

        if ($inventory->photo) {
            Storage::disk('public')->delete($inventory->photo);
        }

        $inventory->delete();

        return redirect()->route('inventories.index')
            ->with('success', 'Inventaris berhasil dihapus.');
    }
}
