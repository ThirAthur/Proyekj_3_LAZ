<?php

namespace App\Http\Controllers;

use App\Models\Muzaki;
use Illuminate\Http\Request;

class MuzakiController extends Controller
{
    public function index(Request $request)
    {
        $query = Muzaki::withCount('transactions');
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($sq) => $sq->where('name', 'like', "%$q%")
                ->orWhere('phone', 'like', "%$q%"));
        }
        $muzakis = $query->latest()->paginate(20)->withQueryString();
        return view('muzakis.index', compact('muzakis'));
    }

    public function create()
    {
        return view('muzakis.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string',
            'type'            => 'required|in:individu,lembaga,perusahaan',
            'identity_number' => 'nullable|string|max:50',
        ]);

        $muzaki = Muzaki::create($data);
        return redirect()->route('muzakis.show', $muzaki)
            ->with('success', 'Data muzaki/donatur berhasil disimpan.');
    }

    public function show(Muzaki $muzaki)
    {
        $muzaki->load(['transactions.coa']);
        $totalDonasi = $muzaki->transactions()->sum('amount');
        return view('muzakis.show', compact('muzaki', 'totalDonasi'));
    }

    public function edit(Muzaki $muzaki)
    {
        return view('muzakis.edit', compact('muzaki'));
    }

    public function update(Request $request, Muzaki $muzaki)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string',
            'type'            => 'required|in:individu,lembaga,perusahaan',
            'identity_number' => 'nullable|string|max:50',
        ]);

        $muzaki->update($data);
        return redirect()->route('muzakis.show', $muzaki)->with('success', 'Data diperbarui.');
    }

    public function destroy(Muzaki $muzaki)
    {
        $muzaki->delete();
        return redirect()->route('muzakis.index')->with('success', 'Data muzaki dihapus.');
    }
}
