<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\User;
class DatabaseSeeder extends Seeder { public function run(): void { User::updateOrCreate(['username'=>'admin'],['name'=>'Administrator','password'=>'Admin123!','role'=>'admin']); } }
