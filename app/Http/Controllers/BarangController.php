<?php
namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Kernel;

class BarangController extends Controller
{
public function index()
{
    $barangs = Barang::where('user_id', auth()->id())->get();
    return view('petani.barang.index', compact('barangs'));
    
}

public function create()
{
$this->authorize('create', Barang::class);

return view('petani.barang.create');
}
public function store(Request $request)
{
    $data = $request->validate([
    'nama' => 'required',
    'deskripsi' => 'required',
    'harga' => 'required|integer',
    'stok' => 'required|integer',
    'gambar' => 'required|nullable',
]);


$data['gambar'] = $request->file('gambar')->store('gambar', 'public');



$data['nama_barang'] = $data['nama'];
unset($data['nama']);

$data['user_id'] = auth()->id();
    

    Barang::create($data);

    return redirect()->route('barang.index');
}
public function show($id)
{
    $barang = Barang::findOrFail($id); // cari barang berdasarkan id, kalau tidak ketemu akan error 404
    return view('barang.show', compact('barang')); // kirim data barang ke view barang/show.blade.php
}
public function edit(Barang $barang)
{
    $this->authorize('update', $barang);
    return view('petani.barang.edit', compact('barang'));
}

public function update(Request $request, Barang $barang)
{
    $this->authorize('update', $barang);

    $data = $request->only('nama', 'deskripsi', 'harga', 'stok');

   
    $data['nama_barang'] = $data['nama'] ?? $barang->nama_barang;
    $data['deskripsi'] = $data['deskripsi'] ?? $barang->deskripsi;
    $data['harga'] = $data['harga'] ?? $barang->harga;
    $data['stok'] = $data['stok'] ?? $barang->stok;

    
    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
    } else {
        $data['gambar'] = $barang->gambar;
    }

    $barang->update($data);
    return redirect()->route('barang.index');
}

public function destroy(Barang $barang)
{
    $this->authorize('delete', $barang);
    $barang->delete();
    return redirect()->back();
}

public function search(Request $request)
{
    $keyword = $request->input('keyword');
    $barangs = Barang::where('nama_barang', 'like', '%' . $keyword . '%')->get();
    return view('customer.home', compact('barangs', 'keyword'));
}
}
?>