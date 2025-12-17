<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function create(Request $request)
    {
        return Siswa::create($request->all());
    }

    public function read()
    {
        return Siswa::all();
    }

    public function update(Request $request)
    {
        $siswa = Siswa::find($request->id);
        $siswa->update($request->all());
        return $siswa;
    }

    public function delete(Request $request)
    {
        return Siswa::destroy($request->id);
    }
}