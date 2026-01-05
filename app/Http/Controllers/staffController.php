<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\staff;

class staffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$dta = DB::table('staff')->get(); 
        $dta = staff::all();
        return view('staff.index', compact('dta'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'  => 'required',
            'alamat'  => 'required',
            'kota'  => 'required',
            'noTelphone'  => 'required',
        ]);

        // DB::table('staff')->insert([
        //     'nama'  => $request->nama,
        //     'alamat'  => $request->alamat,
        //     'kota'  => $request->kota,
        //     'noTelphone'  => $request->noTelphone,
        //     'created_at'    => now(),
        //     'updated_at'    => now(),
        // ]);

        staff::create($data);

        return redirect('/staff')->with('succes', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $dta = staff::findOrFail($id);
        return view('staff.show', compact('dta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // $dta = DB::table('staff')->where('id', $id)->first();
        $dta = staff::findOrFail($id);
        return view('staff.edit', compact('dta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nama'  => 'required',
            'alamat'  => 'required',
            'kota'  => 'required',
            'noTelphone'  => 'required',
        ]);

        // DB::table('staff')->where('id',$id)->update([
        //     'nama' => $request->nama,
        //     'alamat' => $request->alamat,
        //     'kota' => $request->kota,
        //     'noTelphone' => $request->noTelphone,
            // 'updated_at'    => now(),
        // ]);
        $dta = staff::findOrFail($id);
        $dta->update($data);

        return redirect('/staff')->with('succes', 'Data berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // DB::table('staff')->where('id',$id)->delete();
        $dta = staff::findOrFail($id);
        $dta->delete();
        return redirect('/staff')->with('succes', 'Data berhasil di hapus');
    }
}