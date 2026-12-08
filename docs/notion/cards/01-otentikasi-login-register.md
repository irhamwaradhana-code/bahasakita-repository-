# Otentikasi (Login, Register & Ingat Saya)

- **Status:** `Done`
- **Priority:** `High`
- **Start date:** `11/23/2026`
- **End date:** `12/01/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Menyediakan sistem otentikasi akun siswa dan administrator (login, registrasi siswa dengan pemetaan Rayon ke Pembimbing Siswa otomatis, fitur *Ingat Saya*, dan logout) dengan pengalihan peran otomatis antara portal siswa dan panel admin.

---

## Acceptance Criteria
- [x] Pengguna yang belum login diarahkan ke `/login` saat membuka root URL `/` atau halaman terproteksi.
- [x] Login dengan opsi `remember` menyimpan token *remember me* dan mengarahkan langsung ke tujuan tanpa *redirect loop* (`ERR_TOO_MANY_REDIRECTS`).
- [x] Pendaftaran akun siswa baru memetakan pilihan `rayon` ke `pembimbing_siswa` secara otomatis dan langsung mengarahkan ke `/onboarding`.
- [x] Pemisahan redirect setelah login: `admin` ke `admin.dashboard`, `siswa` belum onboarding ke `onboarding`, `siswa` selesai onboarding ke `beranda`.
- **Out of scope:** Reset password lewat email (Lupa Password) dan verifikasi email SMTP.

---

## Table
- **Table name:** `users`
- **Model:** `App\Models\User`
- **Migration:** `0001_01_01_000000_create_users_table.php`, `2026_11_24_144940_add_academic_info_to_users_table.php`, `2026_11_28_000002_add_profile_fields_to_users_table.php`
- **Relasi:** `User belongsTo Rombel`, `User hasMany Portfolio`, `User hasMany ReadingProgress`

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary key pengguna |
| `name` | `VARCHAR(255)` | Tidak | - | Nama lengkap pengguna |
| `role` | `VARCHAR(20)` | Tidak | `'siswa'` | Peran (`'admin'` atau `'siswa'`) |
| `email` | `VARCHAR(255)` | Tidak | - | Email unik untuk login |
| `nis` | `VARCHAR(20)` | Ya | `NULL` | Nomor Induk Siswa |
| `rayon` | `VARCHAR(50)` | Ya | `NULL` | Nama rayon SMK Wikrama |
| `pembimbing_siswa` | `VARCHAR(100)` | Ya | `NULL` | Terisi otomatis berdasar rayon |
| `sekolah` | `VARCHAR(100)` | Tidak | `'SMK Wikrama Bogor'` | Nama institusi sekolah |
| `password` | `VARCHAR(255)` | Tidak | - | Hash password (`bcrypt`) |
| `remember_token` | `VARCHAR(100)` | Ya | `NULL` | Token cookie fitur Ingat Saya |

---

## Controller & Route
- **Controller:** `App\Http\Controllers\AuthController` (`showLoginForm`, `login`, `showRegisterForm`, `register`, `logout`)

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | - | - |
| `GET` | `/login` | `login` | `guest` |
| `POST` | `/login` | `login.store` | `guest` |
| `GET` | `/register` | `register` | `guest` |
| `POST` | `/register` | `register.store` | `guest` |
| `POST` | `/logout` | `logout` | `auth` |

- **Validasi:**
  - `login`: `email` (`required|email`), `password` (`required`).
  - `register`: `name` (`required|string|max:100`), `nis` (`required|string|max:20`), `rayon` (`required|in:<daftar rayon>`), `email` (`required|email|max:100|unique:users,email`), `password` (`required|string|min:8`).
- **Hak akses:** `/login` dan `/register` khusus tamu (`guest`), `/logout` khusus pengguna login (`auth`). Middleware panel admin menggunakan `App\Http\Middleware\EnsureUserIsAdmin`.

---

## View (Blade)
- `resources/views/layout/auth.blade.php` — Layout split-screen otentikasi.
- `resources/views/auth/login.blade.php` — Form login, toggle lihat password, dan checkbox `Ingat Saya`.
- `resources/views/auth/register.blade.php` — Form registrasi siswa dengan auto-fill nama Pembimbing Siswa saat rayon dipilih.

---

## Flow
1. Pengguna membuka `/` $\rightarrow$ jika belum login diarahkan ke `/login`; jika sudah login via sesi atau cookie *Ingat Saya*, `bootstrap/app.php` dan route `/` langsung mengarahkan sesuai role (`admin.dashboard`, `onboarding`, atau `beranda`).
2. Pada halaman `/login`, pengguna memasukkan email, password, dan opsional mencentang `remember`.
3. `AuthController@login` memvalidasi kredensial lewat `Auth::attempt($credentials, $remember)` lalu me-regenerate session ID (`$request->session()->regenerate()`).
4. Pengguna baru yang mendaftar lewat `/register` otomatis login dan diarahkan ke `/onboarding` untuk melengkapi kelas, rombel, dan semester.
5. Saat `POST /logout` dijalankan, sesi di-invalidate dan CSRF token diregenerasi lalu kembali ke `/login`.

---

## Example
`bootstrap/app.php`
```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->redirectTo(
        guests: fn () => route('login'),
        users: fn () => Auth::user()?->isAdmin()
            ? route('admin.dashboard')
            : (Auth::user()?->hasCompletedOnboarding() ? route('beranda') : route('onboarding')),
    );
})
```

`app/Http/Controllers/AuthController.php`
```php
if (Auth::attempt($credentials, $remember)) {
    $request->session()->regenerate();
    $user = Auth::user();

    if ($user->isAdmin()) {
        return redirect()->intended(route('admin.dashboard'));
    }

    if (!$user->hasCompletedOnboarding()) {
        return redirect()->route('onboarding');
    }

    return redirect()->intended(route('beranda'));
}
```

---

## Edge Cases
- **Redirect Loop saat "Ingat Saya" aktif:** Dicegah dengan mengonfigurasi `redirectTo(guests:, users:)` di `bootstrap/app.php` dan pengecekan `Auth::check()` di route `/` agar middleware `guest` tidak melempar balik ke `/login`.
- **Rayon tidak valid pada request POST register:** Ditolak validasi `in:` terhadap kunci array `AuthController::getRayonPsList()`.
- **Akses halaman admin oleh siswa:** Diblokir oleh `EnsureUserIsAdmin` dengan HTTP `403`.

---

## Testing
- [x] Login dengan akun admin diarahkan ke `/admin/dashboard`.
- [x] Login siswa dengan "Ingat Saya" dicentang dan membuka ulang `/login` langsung redirect tanpa `ERR_TOO_MANY_REDIRECTS`.
- [x] Registrasi siswa baru mengisi kolom `pembimbing_siswa` otomatis dan masuk ke `/onboarding`.
- [x] Input email/password salah menampilkan pesan error dan mempertahankan input email (`onlyInput('email')`).
- [x] Akun siswa mencoba mengakses `/admin/dashboard` mendapat respons `403`.

---

## Deployment
- [x] `php artisan migrate` (tabel `users` + kolom akademik & profil)
- [x] `php artisan db:seed --class=AdminSeeder`
- [x] `php artisan route:clear && php artisan view:clear`
- **Rollback:** `php artisan migrate:rollback --step=1` jika membatalkan migrasi terakhir, atau pulihkan `routes/web.php` dan `bootstrap/app.php`.

---

## Changelog & Catatan
- **2026-11-24:** Pembuatan `AuthController`, halaman login/register split-screen, dan pemetaan rayon ke Pembimbing Siswa.
- **2026-11-29:** Perbaikan `ERR_TOO_MANY_REDIRECTS` ketika cookie fitur *Ingat Saya* aktif lewat konfigurasi `redirectTo` di `bootstrap/app.php` dan kondisi `Auth::check()` pada root `/`.
- **2026-12-01:** Audit Anti-Slop halaman auth (menghapus `backdrop-blur`, memperjelas kontras label, menambahkan `aria-label` tombol toggle password).

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi (termasuk fitur *Ingat Saya*).
- [x] Template auth & middleware terverifikasi tanpa error.
- [x] Engineering Docs telah diperbarui sesuai implementasi terbaru.
