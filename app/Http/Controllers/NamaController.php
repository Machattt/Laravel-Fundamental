<?php

namespace App\Http\Controllers;

use App\Models\nama;
use App\Http\Requests\StorenamaRequest;
use App\Http\Requests\UpdatenamaRequest;

class NamaController extends Controller
{
    /**
     * Display a listing of the resource.
     * 
     * @return \Illuminate\Htpp\Response
     */
    public function index()
    {
        return view (view:'Nama');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorenamaRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(nama $nama)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(nama $nama)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatenamaRequest $request, nama $nama)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(nama $nama)
    {
        //
    }
}
