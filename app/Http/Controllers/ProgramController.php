<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = Program::with(['parent', 'proposedBy']);

        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('category')) $query->where('category', $request->category);

        $programs = $query->latest()->paginate(15)->withQueryString();
        return view('programs.index', compact('programs'));
    }

    public function create()
    {
        $mainPrograms = Program::where('is_main', true)->where('status', 'approved')->get();
        return view('programs.create', compact('mainPrograms'));
    }

    public function store(Request $request)
    {
        $this->normalizeRupiahInput($request, 'target_fund');

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:pendidikan,dakwah,soskes,ekonomi,kemanusiaan,lainnya',
            'parent_id'   => 'nullable|exists:programs,id',
            'purpose'     => 'nullable|string',
            'target_fund' => 'required|numeric|min:0',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'notes'       => 'nullable|string',
        ]);

        $data['proposed_by'] = auth()->id();
        $data['status']      = auth()->user()->hasRole('ketua') ? 'approved' : 'pending_approval';

        if ($data['status'] === 'approved') {
            $data['approved_by'] = auth()->id();
            $data['approved_at'] = now();
        }

        $program = Program::create($data);

        return redirect()->route('programs.show', $program)
            ->with('success', 'Program berhasil diajukan.');
    }

    public function show(Program $program)
    {
        $program->load(['parent', 'children', 'proposedBy', 'approvedBy', 'disbursements.recordedBy']);
        $totalDisburse = $program->disbursements()->sum('amount');
        return view('programs.show', compact('program', 'totalDisburse'));
    }

    public function edit(Program $program)
    {
        $mainPrograms = Program::where('is_main', true)->where('status', 'approved')
            ->where('id', '!=', $program->id)->get();
        return view('programs.edit', compact('program', 'mainPrograms'));
    }

    public function update(Request $request, Program $program)
    {
        $this->normalizeRupiahInput($request, 'target_fund');

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'category'    => 'required|in:pendidikan,dakwah,soskes,ekonomi,kemanusiaan,lainnya',
            'parent_id'   => 'nullable|exists:programs,id',
            'purpose'     => 'nullable|string',
            'target_fund' => 'required|numeric|min:0',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'notes'       => 'nullable|string',
        ]);

        $program->update($data);
        return redirect()->route('programs.show', $program)
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program)
    {
        $program->delete();
        return redirect()->route('programs.index')->with('success', 'Program dihapus.');
    }

    public function approve(Request $request, Program $program)
    {
        $program->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        return back()->with('success', 'Program disetujui.');
    }

    public function reject(Request $request, Program $program)
    {
        $request->validate(['rejection_reason' => 'required|string']);
        $program->update([
            'status'           => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);
        return back()->with('success', 'Program ditolak.');
    }
}
