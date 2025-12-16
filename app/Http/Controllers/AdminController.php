<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lowongan;
use App\Models\Pendaftar;
use App\Models\Departement;

class AdminController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::all();
        $pendaftars = Pendaftar::all();
        $departements = Departement::all();
        return view('admin.index', compact('lowongans', 'pendaftars', 'departements'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'posisi' => 'required|string|max:255',
            'quota' => 'required|integer',
            'deskripsi' => 'required|string',
            'dept_id' => 'required|exists:departement,id',
        ]);

        Lowongan::create([
            'posisi' => $request->posisi,
            'quota' => $request->quota,
            'deskripsi' => $request->deskripsi,
            'dept_id' => $request->dept_id,
        ]);
        return redirect()->route('admin.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id' => 'required|exists:lowongans,id',
            'posisi' => 'sometimes|required|string|max:255',
            'quota' => 'sometimes|required|integer',
            'description' => 'sometimes|required|string',
            'dept_id' => 'sometimes|required|exists:departements,id',
        ]);

        $lowongan = Lowongan::find($request->id);
        $lowongan->update($request->only(['posisi', 'quota', 'description', 'departement_id']));
        return view('admin.index', compact('lowongan'));
        
    }

    public function delete($id)
    {
        $lowongan = Lowongan::find($id);
        $lowongan->delete();
        return redirect()->route('admin.index');
    }
}
