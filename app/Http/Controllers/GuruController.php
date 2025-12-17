<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function create(Request $request)
    {
        return Guru::create($request->all());
    }

    public function read()
    {
        return Guru::all();
    }

    public function show($id)
    {
        return Guru::find($id);
    }

    public function update(Request $request)
    {
        $guru = Guru::find($request->id);
        $guru->update($request->all());
        return $guru;
    }

    public function delete(Request $request)
    {
        return Guru::destroy($request->id);
    }
}