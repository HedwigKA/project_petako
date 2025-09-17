<?php
namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasis = Notifikasi::where('petani_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('petani.notifikasi.index', compact('notifikasis'));
    }

    public function tandaiDibaca($id)
    {
        $notif = Notifikasi::findOrFail($id);
        $notif->dibaca = true;
        $notif->save();
        return back();
    }
}
