<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil role
        $role = $user->role;

        if ($role === 'Admin') {
            return view('admin.dashboard', ['user' => $user]);
        } elseif ($role === 'Petani') {
            return view('petani.home', ['user' => $user]);
        } elseif ($role === 'Customer') {
            
            $query = Barang::query();

            if ($request->has('search')) {
                $query->where('nama_barang', 'like', '%' . $request->search . '%');
            }

            $barangs = $query->get();

            return view('customer.home', [
                'user' => $user,
                'barangs' => $barangs
            ]);
        } else {
            abort(403, 'Role tidak dikenali.');
        }
    }
}
