<?php

namespace App\Http\Controllers;

use App\Models\RecapData;
use Illuminate\Http\Request;

class RecapDataController extends Controller
{
    public function recapduaenam() {
        // Data Gelombang Satu dengan filter tanggal + urutan terbaru
        $querySatu = RecapData::query();
        $querySatu->whereBetween('id', [
            1,
            100
        ]);
        $gelombangsatu = $querySatu->get();

        // Data Gelombang Dua dengan filter tanggal + urutan terbaru (untuk view gabungan)
        $queryDua = RecapData::query();
        $queryDua->whereBetween('id', [
            101,
            150
        ]);
        $gelombangdua = $queryDua->get();

        // Data Gelombang Tiga dengan filter tanggal + urutan terbaru (untuk view gabungan)
        $queryTiga = RecapData::query();
        $queryTiga->whereBetween('id', [
            151,
            200
        ]);
        $gelombangtiga = $queryTiga->get();

        return view('dashboard.recap.taduaenam', compact('gelombangsatu', 'gelombangdua', 'gelombangtiga'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(RecapData $recapData)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RecapData $recapData)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RecapData $recapData)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RecapData $recapData)
    {
        //
    }
}
