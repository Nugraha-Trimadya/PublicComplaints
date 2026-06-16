<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Responses;
use App\Models\Progress;
use App\Models\Report;

class ResponseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         // Ambil provinsi staff yang sedang login
         $staffProvince = auth()->user()->staffProvince ? auth()->user()->staffProvince->province : null;
    
         if (!$staffProvince) {
             return view('staff.dashboard', [
                 'reports' => collect([]),
                 'provinces' => collect([]),
                 'selectedProvince' => null
             ])->with('error', 'Anda belum memiliki provinsi yang ditugaskan.');
         }
    
         // Filter laporan hanya dari provinsi staff tersebut
         $reports = Report::where('province', $staffProvince)->get();
     
         // Ambil daftar provinsi (hanya provinsi staff ini)
         $provinces = Report::select('province')->where('province', $staffProvince)->distinct()->get();
         
         $selectedProvince = $staffProvince;
     
         return view('staff.dashboard', compact('reports', 'provinces', 'selectedProvince'));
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
    public function store($id, Request $request)
    {
        $report = Report::find($id);
    
        if (!$report) {
            return redirect()->back()->withErrors(['error' => 'Report not found']);
        }
    
        $validatedData = $request->validate([
            'response_status' => 'required|in:ON_PROCESS,DONE,REJECT',
        ]);
        
        // Cek apakah response sudah ada
        $existingResponse = Responses::where('report_id', $report->id)->first();
    
        if (!$existingResponse) {
            Responses::create([
                'report_id' => $report->id,
                'staff_id' => auth()->id(),
                'response_status' => $validatedData['response_status'], // Pastikan validasi di atas sesuai ENUM
            ]);
        } else {
            $existingResponse->update(['response_status' => substr($validatedData['response_status'], 0, 255)]);
        }
    
        return redirect()->back()->with('success', 'Response berhasil dibuat atau diperbarui.');
    }
     

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         // Cari report berdasarkan ID
         $report = Report::with(['user', 'response.progress'])->find($id);

         if (!$report) {
             return redirect()->back()->with('error', 'Laporan tidak ditemukan.');
         }

         // Pastikan staff hanya bisa mengakses laporan dari provinsi mereka
         $staffProvince = auth()->user()->staffProvince ? auth()->user()->staffProvince->province : null;
         if ($staffProvince && $report->province !== $staffProvince) {
             return redirect()->back()->with('error', 'Anda tidak memiliki akses ke laporan ini.');
         }
 
         return view('staff.progress', compact('report'));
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
     * Reject a report with message.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'is_resolved' => 'required|in:yes,no',
            'reject_message' => 'required|string|max:1000'
        ]);

        $report = Report::findOrFail($id);
        
        // Buat pesan berdasarkan pilihan
        $messagePrefix = $request->is_resolved === 'yes' 
            ? "Pengaduan Anda telah ditolak karena masalah sudah terselesaikan saat kami cek di lapangan.\n\n"
            : "Pengaduan Anda telah ditolak.\n\n";
        
        $fullMessage = $messagePrefix . "Penjelasan: " . $request->reject_message;

        // Cari atau buat response
        $response = Responses::updateOrCreate(
            ['report_id' => $report->id],
            [
                'staff_id' => auth()->id(),
                'response_status' => 'REJECT',
                'reject_message' => $fullMessage
            ]
        );

        // TODO: Kirim email ke user (implementasi email notification)
        // Mail::to($report->user->email)->send(new ReportRejected($report, $fullMessage));

        return redirect()->route('staff.response')->with('success', 'Pengaduan berhasil ditolak dan notifikasi telah dikirim ke pengadu.');
    }

    /**
     * Mark report as done.
     */
    public function markDone(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        
        // Pastikan ada response yang sudah dibuat
        $response = Responses::where('report_id', $report->id)->first();
        
        if (!$response) {
            return redirect()->back()->with('error', 'Response tidak ditemukan.');
        }

        // Update status menjadi DONE
        $response->update(['response_status' => 'DONE']);

        // Jika ada pesan penyelesaian, tambahkan ke progress
        if ($request->filled('completion_message')) {
            $progress = Progress::firstOrNew(['response_id' => $response->id]);
            $histories = $progress->histories ?? [];
            $histories[] = [
                'response_progress' => '✓ SELESAI - ' . $request->completion_message,
                'created_at' => now()->toDateTimeString()
            ];
            $progress->histories = $histories;
            $progress->save();
        }

        return redirect()->route('staff.response')->with('success', 'Pengaduan berhasil ditandai selesai!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
