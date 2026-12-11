# Catatan: CRUD Admin Project

Catatan pribadi buat ngulang sendiri. Fokusnya CRUD admin project pakai `Route::resource`.

---

## 1. Konsep: `Route::resource` bikin 7 route sekaligus

Di `routes/web.php`, satu baris ini:

```php
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('project', AdminProjectController::class);
});
```

otomatis bikin 7 route. Jadi **kamu tidak perlu nulis route satu-satu** — cukup bikin method di controller-nya:

| Method | URL | Route name | Fungsi |
|---|---|---|---|
| index | GET `/admin/project` | `admin.project.index` | Tampil daftar |
| create | GET `/admin/project/create` | `admin.project.create` | Tampil form tambah |
| store | POST `/admin/project` | `admin.project.store` | Simpan data baru |
| show | GET `/admin/project/{id}` | `admin.project.show` | Tampil detail |
| edit | GET `/admin/project/{id}/edit` | `admin.project.edit` | Tampil form edit |
| update | PUT/PATCH `/admin/project/{id}` | `admin.project.update` | Simpan perubahan |
| destroy | DELETE `/admin/project/{id}` | `admin.project.destroy` | Hapus data |

Cek daftar route kapan saja:
```sh
php artisan route:list --name=admin.project
```

> **Penting:** Kalau baru bikin route/method, kadang perlu `php artisan route:clear` biar tidak baca cache lama.

---

## 2. File yang dibuat / diubah

```
app/Http/Controllers/AdminProjectController.php   ← diubah (isi semua method)
routes/web.php                                     ← sudah ada, tidak perlu diubah
resources/views/admin/project/index.blade.php      ← diubah (tambah alert + tombol Detail)
resources/views/admin/project/create.blade.php     ← BARU
resources/views/admin/project/edit.blade.php       ← BARU
resources/views/admin/project/show.blade.php       ← BARU
resources/views/admin/project/_form.blade.php      ← BARU (form dipakai bareng create & edit)
```

Data project ada di `public/images/` (disimpan langsung sebagai nama file, bukan folder upload Laravel).

---

## 3. Controller — bagian per bagian

### Read (index) — sudah ada sebelumnya
```php
public function index()
{
    $projects = Project::latest()->get();
    return view('admin.project.index', compact('projects'));
}
```

### Create — form tambah
```php
public function create()
{
    return view('admin.project.create');
}
```

### Store — simpan data baru
```php
public function store(Request $request)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'teknologi'   => 'required|string|max:255',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'status'      => 'required|in:Selesai,In Progress',
    ], [
        // pesan custom bahasa Indonesia, opsional
    ]);

    $data = $request->only(['title', 'description', 'teknologi', 'status']);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $namaFile = time() . '_' . $file->getClientOriginalName();  // biar nama unik
        $file->move(public_path('images'), $namaFile);
        $data['image'] = $namaFile;
    }

    Project::create($data);

    return redirect()->route('admin.project.index')
        ->with('success', 'Project berhasil ditambahkan.');
}
```

**Poin penting upload:**
- Form **wajib** punya `enctype="multipart/form-data"`, kalau tidak file tidak terkirim.
- `time() . '_' . namaasli` dipakai supaya nama file unik → file tidak saling menimpa.
- `$file->move(public_path('images'), $namaFile)` → file masuk ke `public/images/`.
- Yang disimpan ke database cuma **nama filenya** (`1793074844_project4.jpg`), bukan path lengkap.
- Rule `image` itu beneran cek **isi** file, bukan cuma ekstensi. File teks yang di-rename jadi `.jpg` akan ditolak.

### Edit — form edit (isi data lama)
```php
public function edit(string $id)
{
    $project = Project::findOrFail($id);
    return view('admin.project.edit', compact('project'));
}
```

### Update — simpan perubahan
```php
public function update(Request $request, string $id)
{
    $project = Project::findOrFail($id);

    // validasi sama seperti store ...

    $data = $request->only(['title', 'description', 'teknologi', 'status']);

    if ($request->hasFile('image')) {
        // hapus gambar lama dulu supaya tidak jadi sampah
        if ($project->image && file_exists(public_path('images/' . $project->image))) {
            unlink(public_path('images/' . $project->image));
        }

        $file = $request->file('image');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('images'), $namaFile);
        $data['image'] = $namaFile;
    }
    // kalau tidak upload gambar baru, $data['image'] tidak diset
    // → gambar lama otomatis tetap dipakai

    $project->update($data);

    return redirect()->route('admin.project.index')
        ->with('success', 'Project berhasil diperbarui.');
}
```

### Destroy — hapus
```php
public function destroy(string $id)
{
    $project = Project::findOrFail($id);

    if ($project->image && file_exists(public_path('images/' . $project->image))) {
        unlink(public_path('images/' . $project->image));
    }

    $project->delete();

    return redirect()->route('admin.project.index')
        ->with('success', 'Project berhasil dihapus.');
}
```

---

## 4. View

### `_form.blade.php` — form dipakai bareng

Dibikin terpisah karena isi form create & edit **sama persis**, bedanya cuma:
- URL action
- Ada/tidaknya gambar lama
- Teks tombol

Caranya: file ini cek `isset($project)`. Kalau ada → mode edit, kalau tidak → mode create.

```blade
@php
    $isEdit = isset($project);
@endphp

<input type="text" name="title"
    class="form-control @error('title') is-invalid @enderror"
    value="{{ old('title', $isEdit ? $project->title : '') }}">
@error('title')
    <div class="invalid-feedback">{{ $message }}</div>
@enderror
```

**Pola penting: `old('title', $project->title ?? '')`**
- `old()` → kalau validasi gagal, isi form tidak hilang, tetap ada isian user.
- Kalau tidak ada `old()`, user harus ngetik ulang dari awal setiap kali gagal validasi. Nyebelin.

### `create.blade.php` — perhatikan `enctype`
```blade
<form action="{{ route('admin.project.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.project._form')
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
```

### `edit.blade.php` — butuh `@method('PUT')`
```blade
<form action="{{ route('admin.project.update', $project->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')          {{-- HTML form cuma kenal GET & POST, jadi PUT harus dipalsukan --}}
    @include('admin.project._form', ['project' => $project])
    <button type="submit" class="btn btn-primary">Update</button>
</form>
```

### Menampilkan pesan sukses di `index.blade.php`
```blade
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
```
Muncul karena controller pakai `->with('success', '...')` saat redirect.

---

## 5. Jebakan yang sering kena

| Masalah | Penyebab |
|---|---|
| File tidak terkirim, `hasFile()` selalu false | Lupa `enctype="multipart/form-data"` di `<form>` |
| Error 419 Page Expired | Lupa `@csrf` di dalam form |
| Update/Delete malah jadi GET / tidak jalan | Lupa `@method('PUT')` atau `@method('DELETE')` |
| Gambar tidak muncul | Yang di-DB harus **nama file saja**, view pakai `asset('images/' . $project->image)` |
| Isi form hilang saat validasi gagal | Lupa pakai `old('nama_field', ...)` |
| "File harus berupa gambar" padahal sudah .jpg | Isi file bukan gambar asli (misal .txt di-rename .jpg) |
| Route baru tidak kebaca | `php artisan route:clear` lalu cek `route:list` |

---

## 6. Cara tes tanpa buka browser

Jalankan server:
```sh
php artisan serve
```

Alur manual: buka `http://127.0.0.1:8000/admin/project` → Tambah Project → isi form → Simpan → cek muncul di tabel → Edit → ubah → Update → Hapus.

Kalau mau lihat error yang jelas, buka `storage/logs/laravel.log`.

---

## 7. Checklist alur kerja CRUD (buat ngulang sendiri)

Kalau nanti bikin CRUD modul baru (misal `Kategori`), urutannya:

1. **Model + migration** → `php artisan make:model Kategori -m`
2. Isi migration → `php artisan migrate`
3. **Controller** → `php artisan make:controller AdminKategoriController --resource`
4. Isi 7 method di controller
5. **Route** → tambahkan `Route::resource('kategori', AdminKategoriController::class);` di grup admin
6. **View** → bikin folder `resources/views/admin/kategori/` isi `index`, `create`, `edit`, `show`, `_form`
7. Tambahkan menu link di `resources/views/admin/template.blade.php`
8. Tes semua: create → read → update → delete
