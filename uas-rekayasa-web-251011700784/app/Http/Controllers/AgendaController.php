<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgendaController extends Controller
{
    public function publicIndex()
    {
        $agendas = Agenda::orderBy('tanggal_kegiatan')->get();

        return view('home', compact('agendas'));
    }

    public function index(Request $request)
    {
        $query = Agenda::query();

        if ($request->filled('cari')) {
            $keyword = $request->string('cari')->toString();

            $query->where(function ($builder) use ($keyword) {
                $builder->where('nama_kegiatan', 'like', "%{$keyword}%")
                    ->orWhere('lokasi', 'like', "%{$keyword}%")
                    ->orWhere('penyelenggara', 'like', "%{$keyword}%");
            });
        }

        // DataTables mengelola pencarian, pengurutan, dan pagination di browser.
        $agendas = $query->orderByDesc('tanggal_kegiatan')->get();

        return view('admin.agendas.index', compact('agendas'));
    }

    public function create()
    {
        return view('admin.agendas.form', ['agenda' => new Agenda()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('agenda', 'public');
        }

        Agenda::create($data);

        return redirect()->route('admin.agendas.index')
            ->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function show(Agenda $agenda)
    {
        return view('admin.agendas.show', compact('agenda'));
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agendas.form', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('gambar')) {
            if ($agenda->gambar) {
                Storage::disk('public')->delete($agenda->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('agenda', 'public');
        }

        $agenda->update($data);

        return redirect()->route('admin.agendas.index')
            ->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda)
    {
        if ($agenda->gambar) {
            Storage::disk('public')->delete($agenda->gambar);
        }

        $agenda->delete();

        return redirect()->route('admin.agendas.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }

    public function pdf()
    {
        $agendas = Agenda::orderBy('tanggal_kegiatan')->get();

        return Pdf::loadView('admin.agendas.pdf', compact('agendas'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-agenda-kegiatan.pdf');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tanggal_kegiatan' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'penyelenggara' => ['required', 'string', 'max:255'],
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'tanggal_kegiatan.required' => 'Tanggal kegiatan wajib diisi.',
            'tanggal_kegiatan.date' => 'Tanggal kegiatan tidak valid.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'penyelenggara.required' => 'Penyelenggara wajib diisi.',
        ]);
    }
}
