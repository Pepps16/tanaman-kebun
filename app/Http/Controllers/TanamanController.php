<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tanaman;
use Barryvdh\DomPDF\Facade\Pdf;
class TanamanController extends Controller
{
    public function index()
    {
        $tanamans = Tanaman::all();

        return view('tanaman.index', compact('tanamans'));
    }

    public function show($id)
{
    $tanaman = Tanaman::findOrFail($id);

    return view('tanaman.show', compact('tanaman'));
}

    public function create()
    {
        return view('tanaman.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'nama_tanaman' => 'required',
            'jenis' => 'required',
            'umur' => 'required|numeric',
            'lokasi_penanaman' => 'required',
            'jenis_perawatan' => 'required',
            'deskripsi' => 'nullable|string',
            'manfaat' => 'nullable|string',
        ]);

        $namaGambar = time() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('gambar'), $namaGambar);

        Tanaman::create([
            'gambar' => $namaGambar,
            'nama_tanaman' => $request->nama_tanaman,
            'jenis' => $request->jenis,
            'umur' => $request->umur,
            'lokasi_penanaman' => $request->lokasi_penanaman,
            'jenis_perawatan' => $request->jenis_perawatan,
            'deskripsi' => $request->deskripsi,
            'manfaat' => $request->manfaat,
        ]);

        return redirect()->route('tanaman.index')
            ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tanaman = Tanaman::findOrFail($id);

        return view('tanaman.edit', compact('tanaman'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_tanaman' => 'required',
            'jenis' => 'required',
            'umur' => 'required|numeric',
            'lokasi_penanaman' => 'required',
            'jenis_perawatan' => 'required',
            'deskripsi' => 'nullable|string',
            'manfaat' => 'nullable|string',
            


        ]);

        $tanaman = Tanaman::findOrFail($id);

        if ($request->hasFile('gambar')) {

            if ($tanaman->gambar && file_exists(public_path('gambar/' . $tanaman->gambar))) {
                unlink(public_path('gambar/' . $tanaman->gambar));
            }

            $namaGambar = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('gambar'), $namaGambar);

        } else {

            $namaGambar = $tanaman->gambar;
        }

        $tanaman->update([
            'gambar' => $namaGambar,
            'nama_tanaman' => $request->nama_tanaman,
            'jenis' => $request->jenis,
            'umur' => $request->umur,
            'lokasi_penanaman' => $request->lokasi_penanaman,
            'jenis_perawatan' => $request->jenis_perawatan,
            'deskripsi' => $request->deskripsi,
            'manfaat' => $request->manfaat,
        ]);

        return redirect()->route('tanaman.index')
            ->with('success', 'Data berhasil diupdate.');
    }

    public function destroy($id)
    {
        $tanaman = Tanaman::findOrFail($id);

        if ($tanaman->gambar && file_exists(public_path('gambar/' . $tanaman->gambar))) {
            unlink(public_path('gambar/' . $tanaman->gambar));
        }

        $tanaman->delete();

        return redirect()->route('tanaman.index')
            ->with('success', 'Data berhasil dihapus.');
    }
    public function pdf()
{
    $tanamans = Tanaman::all();

    $pdf = Pdf::loadView('tanaman.pdf', compact('tanamans'));

    return $pdf->download('data_tanaman.pdf');
}
public function frontend()
{
    $tanamans = Tanaman::all();

    $total = Tanaman::count();

    $hias = Tanaman::where('jenis','Tanaman Hias')->count();

    $buah = Tanaman::where('jenis','Tanaman Buah')->count();

    $sayur = Tanaman::where('jenis','Tanaman Sayur')->count();

    $obat = Tanaman::where('jenis','Tanaman Obat')->count();

    return view('frontend', compact(
        'tanamans',
        'total',
        'hias',
        'buah',
        'sayur',
        'obat'
    ));
}


public function detail($id)
{
    $tanaman = Tanaman::findOrFail($id);

    return view('tanaman.show', compact('tanaman'));
}
    
}