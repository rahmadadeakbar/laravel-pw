<?php

namespace App\Http\Controllers;

use App\Services\SupabaseMahasiswaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function __construct(private readonly SupabaseMahasiswaService $mahasiswa) {}

    public function index(): View
    {
        return view('mahasiswa.index', [
            'mahasiswa' => $this->mahasiswa->all(),
        ]);
    }

    public function create(): View
    {
        return view('mahasiswa.form', [
            'student' => null,
            'formTitle' => 'Tambah Mahasiswa',
            'formAction' => route('mahasiswa.store'),
            'formMethod' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->mahasiswa->create($this->validatedData($request));

        return redirect()->route('mahasiswa.index')->with('status', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(int $mahasiswa): View
    {
        $student = $this->mahasiswa->find($mahasiswa);

        abort_if($student === null, 404);

        return view('mahasiswa.form', [
            'student' => $student,
            'formTitle' => 'Ubah Data Mahasiswa',
            'formAction' => route('mahasiswa.update', $mahasiswa),
            'formMethod' => 'PUT',
        ]);
    }

    public function update(Request $request, int $mahasiswa): RedirectResponse
    {
        abort_if($this->mahasiswa->update($mahasiswa, $this->validatedData($request)) === null, 404);

        return redirect()->route('mahasiswa.index')->with('status', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(int $mahasiswa): RedirectResponse
    {
        abort_unless($this->mahasiswa->delete($mahasiswa), 404);

        return redirect()->route('mahasiswa.index')->with('status', 'Data mahasiswa berhasil dihapus.');
    }

    /**
     * @return array{nim: string, nama: string, email: string, jurusan: string}
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nim' => ['required', 'string', 'max:50'],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'jurusan' => ['required', 'string', 'max:150'],
        ]);
    }
}
