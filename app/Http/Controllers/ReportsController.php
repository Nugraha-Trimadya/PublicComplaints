<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use App\Models\Comments;
use App\Models\User;

class ReportsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil provinsi dari staff yang sedang login
        $province = auth()->user()->staffProvince ? auth()->user()->staffProvince->province : null;
    
        // Ambil query pencarian dari request
        $search_provinsi = $request->input('search_provinsi', ''); // Default kosong jika tidak ada pencarian
    
        // Filter laporan berdasarkan provinsi user yang login
        $reports = Report::where('province', 'LIKE', '%' . $province . '%')
            ->where(function ($query) use ($search_provinsi) {
                if ($search_provinsi) {
                    $query->where('province', 'LIKE', '%' . $search_provinsi . '%');
                }
            })
            ->orderBy('created_at', 'desc')
            ->simplePaginate(2);
    
        // Accessor province_name, regency_name, dll sudah otomatis tersedia dari Model
    
        return view('reports.article', compact('reports', 'search_provinsi'));
    }
    

    



    // Show details of a specific report
// app/Http/Controllers/ReportsController.php

    public function show($id)
    {
        $report = Report::with('comments.user')->findOrFail($id); // Mengambil laporan dengan komentar terkait

        // Increment viewers count
        $report->increment('viewers');
        $report->save();

        return view('reports.comment', compact('report'));
    }

    public function MyReport($id)
    {
        $user = auth()->user();
        $reports = Report::where('user_id', $user->id)->with('responses')->get();

        return view('reports.monitoring', compact('reports'));
    }


    public function Vote($id)
    {
        $report = Report::findOrFail($id);

        // Ensure voting is numeric
        $report->voting = (int) $report->voting;

        // Ambil daftar laporan yang sudah divote dari sesi
        $votedReports = session('voted_reports', []);

        if (in_array($id, $votedReports)) {
            // Jika sudah divote, kurangi jumlah vote dan hapus dari sesi
            $report->voting -= 1;
            $report->save();

            // Hapus ID laporan dari array
            $votedReports = array_diff($votedReports, [$id]);
            session(['voted_reports' => $votedReports]);

            $message = 'Vote berhasil dihapus.';
        } else {
            // Jika belum divote, tambahkan jumlah vote dan simpan ke sesi
            $report->voting += 1;
            $report->save();

            // Tambahkan ID laporan ke array
            $votedReports[] = $id;
            session(['voted_reports' => $votedReports]);

            $message = 'Vote berhasil ditambahkan.';
        }

        return redirect()->back()->with('success', $message);
    }


    // Mengubah bagian yang menyimpan komentar
    public function comment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        $comment = new Comments();
        $comment->report_id = $id;
        $comment->user_id = Auth::id() ?? null; // Guest can comment
        $comment->comment = $request->comment;  // Gunakan 'comment' untuk nama kolom di database
        $comment->save();

        return redirect()->route('reports.show', $id)->with('success', 'Komentar berhasil ditambahkan.');
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('reports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'description' => 'required|string|max:1000',
            'type' => 'required|in:KEJAHATAN,PEMBANGUNAN,SOSIAL',
            'province' => 'required|string|max:255', // Nama provinsi
            'regency' => 'required|string|max:255', // Nama kota
            'subdistrict' => 'required|string|max:255', // Nama kecamatan
            'village' => 'required|string|max:255', // Nama kelurahan
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'statement' => 'required',
        ]);
    
        // Simpan laporan
        $report = new Report();
        $report->user_id = Auth::id();
        $report->description = $validated['description'];
        $report->type = $validated['type'];
        $report->province = $validated['province'];  // Menyimpan nama provinsi
        $report->regency = $validated['regency'];    // Menyimpan nama kota
        $report->subdistrict = $validated['subdistrict'];  // Menyimpan nama kecamatan
        $report->village = $validated['village'];    // Menyimpan nama kelurahan
        $report->voting = 0;
        $report->viewers = 0;
    
        // Menyimpan gambar jika ada
        if ($request->hasFile('image')) {
            $report->image = $request->file('image')->store('reports', 'public');
        }
    
        $report->save();
    
        // Redirect dengan pesan sukses
        return redirect()->route('report.monitoring')->with('success', 'Laporan berhasil dibuat.');
    }
    


    public function showReports()
    {
        $reports = Report::where('user_id', Auth::id())->get();
        return view('reports.index', compact('reports'));
    }

    /**
     * Track progress of a specific report
     */
    public function trackProgress($id)
    {
        $report = Report::with(['user', 'response.staff.staffProvince', 'response.progress'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('reports.track', compact('report'));
    }

    // // Delete a complaint
    public function deleteReports($id)
    {
        $report = Report::findOrFail($id);

        // Pastikan pengaduan belum mendapatkan tanggapan (status == 'pending' atau lainnya)
        if ($report->status === 'pending') {
            $report->delete();  // Menghapus pengaduan
            return redirect()->route('reports.index')->with('success', 'Pengaduan berhasil dihapus.');
        } else {
            return redirect()->route('reports.index')->with('error', 'Pengaduan sudah mendapatkan tanggapan dan tidak dapat dihapus.');
        }
    }

    public function filterReports(Request $request)
{
    $provinceId = $request->input('province');
    
    // Assuming you have models for Province, Regency, Subdistrict, and Village
    $reports = Report::with(['province', 'regency', 'subdistrict', 'village'])
                     ->whereHas('province', function($query) use ($provinceId) {
                         $query->where('id', $provinceId);
                     })
                     ->get();

    $html = view('partials.report_cards', compact('reports'))->render();

    return response()->json([
        'reports' => $reports,
        'html' => $html
    ]);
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
    public function destroy($id)
    {
        $report = Report::findOrFail($id);
        $report->delete();

        return redirect()->route('report.monitoring')->with('success', 'Laporan berhasil dihapus.');
    }

}
