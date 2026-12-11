<?php
namespace App\Http\Controllers;
use App\Models\Agenda; use Illuminate\Http\Request; use Barryvdh\DomPDF\Facade\Pdf; use Illuminate\Support\Facades\Storage;
class AgendaController extends Controller {
 public function publicIndex(){ $agendas=Agenda::latest('tanggal_kegiatan')->get(); return view('home',compact('agendas')); }
 public function index(Request $request){ $q=Agenda::query(); if($request->filled('cari')) $q->where('nama_kegiatan','like','%'.$request->cari.'%')->orWhere('lokasi','like','%'.$request->cari.'%'); $agendas=$q->latest()->paginate(10)->withQueryString(); return view('admin.agendas.index',compact('agendas')); }
 public function show(Agenda $agenda){ return view('admin.agendas.show',compact('agenda')); }
 public function create(){ return view('admin.agendas.form',['agenda'=>new Agenda]); }
 public function store(Request $request){ $data=$request->validate(['nama_kegiatan'=>'required|string|max:255','gambar'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048','tanggal_kegiatan'=>'required|date','lokasi'=>'required|string|max:255','penyelenggara'=>'required|string|max:255']); if($request->hasFile('gambar')) $data['gambar']=$request->file('gambar')->store('agenda','public'); Agenda::create($data); return redirect()->route('admin.agendas.index')->with('success','Agenda berhasil ditambahkan.'); }
 public function edit(Agenda $agenda){ return view('admin.agendas.form',compact('agenda')); }
 public function update(Request $request, Agenda $agenda){ $data=$request->validate(['nama_kegiatan'=>'required|string|max:255','gambar'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048','tanggal_kegiatan'=>'required|date','lokasi'=>'required|string|max:255','penyelenggara'=>'required|string|max:255']); if($request->hasFile('gambar')) { if($agenda->gambar) Storage::disk('public')->delete($agenda->gambar); $data['gambar']=$request->file('gambar')->store('agenda','public'); } $agenda->update($data); return redirect()->route('admin.agendas.index')->with('success','Agenda berhasil diperbarui.'); }
 public function destroy(Agenda $agenda){ if($agenda->gambar) Storage::disk('public')->delete($agenda->gambar); $agenda->delete(); return redirect()->route('admin.agendas.index')->with('success','Agenda berhasil dihapus.'); }
 public function pdf(){ $agendas=Agenda::orderBy('tanggal_kegiatan')->get(); return Pdf::loadView('admin.agendas.pdf',compact('agendas'))->setPaper('a4','landscape')->download('laporan-agenda-kegiatan.pdf'); }
}
