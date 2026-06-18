<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Prodi;
use App\Models\Jurusan;
class ProdiController extends Controller
{
    public function index()
    {
        $prodi = Prodi::with('jurusan')->get();
        return view('admin/prodi/index', compact('prodi'));

    }

    public function create()
    {
        $jurusan =Jurusan::all();
        return view('admin.prodi.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_prodi' => ['required', 'string', 'max:50', 'unique:tbl_prodi,nama_prodi'],
            'jurusan_id' => ['required', 'exists:tbl_jurusan,id'],
        ], [
            'nama_prodi.required' => 'Nama prodi wajib diisi',
            'nama_prodi.unique' => 'Nama prodi sudah digunakan',
        ]);
        // Simpan data prodi ke database
        $Prodi = new Prodi();

        $Prodi->nama_prodi = $request->nama_prodi;
        $Prodi->jurusan_id = $request->jurusan_id;

        $Prodi->save();

        return redirect()->route('prodi.create')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $prodi = Prodi::findOrFail($id);
        $jurusan = Jurusan::all();
        return view('admin.prodi.edit', compact('prodi', 'jurusan'));
    }

    public function update(Request $request, $id)
    {
        $prodi = Prodi::findOrFail($id);

        $validated = $request->validate([
            'nama_prodi' => 'required|string|max:60',
            'jurusan_id' => 'required'
            ], [  
            
            'nama_prodi.required' => 'Nama prodi wajib diisi',
            'jurusan_id.required' => 'Jurusan wajib dipilih',
            ]);
            // Update data prodi
            $prodi->nama_prodi = $validated['nama_prodi'];
            $prodi->jurusan_id = $validated['jurusan_id'];
            $prodi->save();

        return redirect()->route('prodi.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $prodi = Prodi::findOrFail($id);
        $prodi->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}