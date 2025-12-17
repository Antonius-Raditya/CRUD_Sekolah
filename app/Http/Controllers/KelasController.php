<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function create(Request $request)
    {
        return Kelas::create($request->all());
    }

    public function read()
    {
        return Kelas::all();
    }

    public function show($id)
    {
        return Kelas::find($id);
    }

    public function update(Request $request)
    {
        $kelas = Kelas::find($request->id);
        $kelas->update($request->all());
        return $kelas;
    }

    public function delete(Request $request)
    {
        return Kelas::destroy($request->id);
    }
}