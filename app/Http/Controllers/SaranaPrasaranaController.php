<?php

namespace App\Http\Controllers;

use App\Models\SaranaPrasarana;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SaranaPrasaranaController extends Controller
{
    public function index()
    {
        $sarana = SaranaPrasarana::latest()->get();
        return view('admin.sarana.index', compact('sarana'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sarana' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'catatan' => 'nullable|string', // <-- TAMBAHKAN INI
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            
            if (!file_exists(public_path('images/sarana'))) {
                mkdir(public_path('images/sarana'), 0777, true);
            }

            $file->move(public_path('images/sarana'), $filename);
            $validated['gambar'] = 'images/sarana/' . $filename;
        }

        SaranaPrasarana::create($validated);
        return redirect()->route('admin.sarana.index')->with('success', 'Data Sarana berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $sarana = SaranaPrasarana::findOrFail($id);

        $validated = $request->validate([
            'nama_sarana' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'kondisi' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'catatan' => 'nullable|string', // <-- TAMBAHKAN INI
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($sarana->gambar && file_exists(public_path($sarana->gambar))) {
                unlink(public_path($sarana->gambar));
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $file->move(public_path('images/sarana'), $filename);
            $validated['gambar'] = 'images/sarana/' . $filename;
        }

        $sarana->update($validated);
        return redirect()->route('admin.sarana.index')->with('success', 'Data Sarana berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $sarana = SaranaPrasarana::findOrFail($id);
        
        if ($sarana->gambar && file_exists(public_path($sarana->gambar))) {
            unlink(public_path($sarana->gambar));
        }
        
        $sarana->delete();
        return redirect()->route('admin.sarana.index')->with('success', 'Data Sarana berhasil dihapus!');
    }

    public function exportPdf()
    {
        $sarana = SaranaPrasarana::all();
        $pdf = Pdf::loadView('admin.sarana.pdf', compact('sarana'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->stream('Laporan_Inventaris_Sarana_' . date('Ymd') . '.pdf');
    }
}