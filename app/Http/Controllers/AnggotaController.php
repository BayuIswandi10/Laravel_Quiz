<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Anggota;
use App\Models\Pendidikan;
use App\Models\Keahlian;

use App\Http\Requests\StoreAnggotaRequest;
use App\Http\Requests\UpdateAnggotaRequest;

use Illuminate\Support\Facades\Storage;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $anggota = Anggota::all();
        return view('anggotas.index',['anggotas'=>$anggota]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $keahlian = Keahlian::orderBy('kualifikasi', 'asc')->get()->pluck('kualifikasi', 'id');
        $pendidikan = Pendidikan::orderBy('jurusan', 'asc')->get()->pluck('jurusan', 'id');

        return view('anggotas.create',['keahlian'=>$keahlian],['pendidikan'=>$pendidikan]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreAnggotaRequest $request)
    {
        $params = $request->validated();

        // Upload dan simpan gambar ke storage jika ada file yang diunggah
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $path=$image->store('image');
            $params['image'] = $path;
            // Simpan lokasi gambar ke database
            // $anggota->image = 'anggota_images/' . $imageName;
            // $anggota->save();
        }

        if ($anggota = Anggota::create($params)){
            $anggota->keahlian()->sync($params['keahlian_ids']);

            return redirect(route('anggotas.index'))->with('success', 'Added!');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        $keahlian = Keahlian::orderBy('kualifikasi', 'asc')->get()->pluck('kualifikasi', 'id');
        $pendidikan = Pendidikan::orderBy('jurusan', 'asc')->get()->pluck('jurusan', 'id');

        return view('anggotas.edit', ['anggotas' => $anggota, 'keahlians' => $keahlian, 'pendidikans' => $pendidikan]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateAnggotaRequest $request, $id)
    {
        $anggota = Anggota::findOrFail($id);
        $params = $request->validated();
    
        $oldImagePath = $anggota->image; // Kolom gambar pada tabel mahasiswa
    
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            
            // Simpan gambar baru
            $path = $image->store('image');
            $params['image'] = $path;
    
            if ($oldImagePath && Storage::exists($oldImagePath)) {
                // Hapus gambar lama dari storage jika ada
                Storage::delete($oldImagePath);
            }
        }
    
        // Lakukan pembaruan data mahasiswa
        if ($anggota->update($params)) {
            $anggota->keahlian()->sync($params['keahlian_ids']);
            return redirect(route('anggotas.index'))->with('success', 'Updated!');
        } else {
            // Jika terjadi kesalahan saat pembaruan mahasiswa
            if ($request->hasFile('image')) {
                $newImagePath = $params['image'] ?? null;
                if ($newImagePath && Storage::exists($newImagePath)) {
                    Storage::delete($newImagePath);
                }
            }
    
            // Kembalikan ke halaman sebelumnya dengan pesan kesalahan
            return back()->with('error', 'Failed to update student.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);

        // Hapus gambar terkait sebelum menghapus produk
        if ($anggota->image && Storage::exists($anggota->image)) {
            Storage::delete($anggota->image);
        }
    
        $anggota->keahlian()->detach();
    
        if ($anggota->delete()) {
            return redirect(route('anggotas.index'))->with('success', 'Deleted!');
        }
    
        return redirect(route('anggotas.index'))->with('error', 'Unable to delete this anggota!');  
    }
}
