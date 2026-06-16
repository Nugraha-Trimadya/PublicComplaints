<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Responses;
use App\Models\Progress;



class ResponseProgressController extends Controller
{
    public function index()
    {
        // Mengambil semua pengaduan beserta response dan progres terkait
        $reports = Responses::with('progresses')->get();
        
        return view('monitor_pengaduan', compact('reports'));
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
    public function store(Request $request, $id)
    {
        // Temukan Response berdasarkan ID
        $response = Responses::where('report_id', $id)->first();
        
        // Validasi data yang diterima
        $validated = $request->validate([
            'response_progress' => 'required|string|max:1000'
        ]);
    
        // Mencari atau membuat Progress baru
        $responseProgress = Progress::firstOrNew([
            'response_id' => $response->id
        ]);
    
        // Menambahkan histori progres
        $histories = $responseProgress->histories ?? [];
        $histories[] = [
            'response_progress' => $validated['response_progress'],
            'created_at' => now()->toDateTimeString()
        ];
    
        // Simpan histori progres ke dalam progress
        $responseProgress->histories = $histories;
        $responseProgress->save();
    
        // Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Progress berhasil ditambahkan');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       
    }
}
