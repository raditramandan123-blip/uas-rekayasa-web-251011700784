<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Agenda extends Model { protected $fillable=['nama_kegiatan','gambar','tanggal_kegiatan','lokasi','penyelenggara']; protected function casts(): array { return ['tanggal_kegiatan'=>'date']; } }
