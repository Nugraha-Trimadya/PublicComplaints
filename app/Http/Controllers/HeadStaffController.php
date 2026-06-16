<?php
namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Responses;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StaffProvinces;
use Illuminate\Support\Facades\Auth;
use App\Helpers\RegionHelper;

class HeadStaffController extends Controller
{
    public function dashboard()
    {
        // Ambil semua data pengaduan berdasarkan provinsi
        $reportsRaw = Report::selectRaw('province, COUNT(*) as total')
            ->groupBy('province')
            ->orderBy('total', 'desc')
            ->get();

        // Konversi ID provinsi ke nama (jika berupa angka)
        $reportsByProvince = $reportsRaw->map(function($item) {
            // Jika province berupa angka (ID), konversi ke nama
            if (is_numeric($item->province)) {
                $item->province_name = RegionHelper::getProvinceName($item->province);
            } else {
                $item->province_name = $item->province;
            }
            return [
                'province' => $item->province_name,
                'total' => $item->total
            ];
        });

        // Ambil total tanggapan pengaduan
        $totalResponses = Responses::count();
        
        // Ambil total pengaduan
        $totalReports = Report::count();
        
        // Ambil data tanggapan berdasarkan provinsi laporan yang ditanggapi
        $responsesRaw = Responses::join('reports', 'responses.report_id', '=', 'reports.id')
            ->selectRaw('reports.province, COUNT(responses.id) as total')
            ->groupBy('reports.province')
            ->orderBy('total', 'desc')
            ->get();

        // Konversi ID provinsi ke nama untuk responses
        $responsesByProvince = $responsesRaw->map(function($item) {
            if (is_numeric($item->province)) {
                $item->province_name = RegionHelper::getProvinceName($item->province);
            } else {
                $item->province_name = $item->province;
            }
            return [
                'province' => $item->province_name,
                'total' => $item->total
            ];
        });

        return view('headstaff.dashboard', compact('reportsByProvince', 'responsesByProvince', 'totalReports', 'totalResponses'));
    }

        public function manageAccount()
    {
        $provinces = StaffProvinces::all(); // Ambil semua provinsi dari tabel provinces
        $staff = User::where('role', 'STAFF')->get();
        return view('headstaff.akun', [
            'Staff' => $staff,
            'provinces' => $provinces,
        ]);

    }

    public function CreateAccount(Request $request)
    {
        // Validasi data input
        $validatedData = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'province' => 'required|string|max:255', // Validasi nama provinsi
        ]);
    
        // Buat akun staff
        $user = User::create([
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
            'role' => 'STAFF',
        ]);
    
        // Masukkan data ke tabel staffprovinces dengan nama provinsi dari form
        StaffProvinces::create([
            'user_id' => $user->id,
            'province' => $validatedData['province'], // Simpan nama provinsi dari form
        ]);
    
        // Redirect kembali ke halaman manajemen akun dengan pesan sukses
        return redirect()->route('headstaff.manage')->with('success', 'Akun staff berhasil dibuat.');
    }
    


    // Proses penghapusan akun staff
    public function deleteAccount($id)
    {
        $staff = User::where('id', $id)->where('role', 'STAFF')->firstOrFail();
        $staff->delete();

        return redirect()->route('headstaff.manage')->with('success', 'Akun staff berhasil dihapus.');
    }

    public function deleteStaff($id)
    {
        $user = User::findOrFail($id);

        // Cek apakah staff memiliki tanggapan pengaduan
        if ($user->responses()->count() === 0) {
            $user->delete();
            return redirect()->route('headstaff.manage')->with('success', 'Staff berhasil dihapus.');
        }

        return redirect()->route('headstaff.manage')->withErrors(['error' => 'Staff tidak bisa dihapus karena sudah ada tanggapan pengaduan.']);
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $user->password = bcrypt('password'); // Ganti 'password' dengan default yang Anda inginkan
        $user->save();
        
        return redirect()->route('headstaff.manage')->with('success', 'Password staff berhasil diubah ke "password".');
    }
    
}