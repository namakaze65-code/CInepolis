<?php

namespace App\Http\Controllers;

use App\Models\MasterBioskop;
use App\Models\MasterFilm;
use App\Models\MasterFnb;
use App\Models\MasterGenre;
use App\Models\MasterHargaTiket;
use App\Models\MasterJadwalTayang;
use App\Models\MasterKursi;
use App\Models\MasterMetodePembayaran;
use App\Models\MasterPromo;
use App\Models\MasterStudio;
use App\Models\MasterUser;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MasterController extends Controller
{
    private function safeDelete(callable $callback, string $label): RedirectResponse
    {
        try {
            $callback();
            return back()->with('success', "Data {$label} berhasil dihapus.");
        } catch (QueryException $e) {
            return back()->withErrors(["Data {$label} tidak dapat dihapus karena masih digunakan oleh data lain (relasi aktif)."]);
        }
    }

    // ==================== 1. MASTER BIOSKOP ====================
    public function bioskopIndex(): View
    {
        $bioskops = MasterBioskop::withCount('studios')->orderBy('id_bioskop', 'desc')->get();
        return view('master.bioskop', compact('bioskops'));
    }

    public function bioskopStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_bioskop' => ['required', 'string', 'max:120'],
            'alamat' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:80'],
        ]);
        MasterBioskop::create($data);
        return back()->with('success', 'Data Bioskop berhasil ditambahkan.');
    }

    public function bioskopUpdate(Request $request, MasterBioskop $bioskop): RedirectResponse
    {
        $data = $request->validate([
            'nama_bioskop' => ['required', 'string', 'max:120'],
            'alamat' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:80'],
        ]);
        $bioskop->update($data);
        return back()->with('success', 'Data Bioskop berhasil diperbarui.');
    }

    public function bioskopDestroy(MasterBioskop $bioskop): RedirectResponse
    {
        return $this->safeDelete(fn () => $bioskop->delete(), 'Bioskop');
    }

    // ==================== 2. MASTER GENRE ====================
    public function genreIndex(): View
    {
        $genres = MasterGenre::withCount('films')->orderBy('id_genre', 'desc')->get();
        return view('master.genre', compact('genres'));
    }

    public function genreStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_genre' => ['required', 'string', 'max:80', 'unique:master_genre,nama_genre'],
        ]);
        MasterGenre::create($data);
        return back()->with('success', 'Data Genre berhasil ditambahkan.');
    }

    public function genreUpdate(Request $request, MasterGenre $genre): RedirectResponse
    {
        $data = $request->validate([
            'nama_genre' => ['required', 'string', 'max:80', Rule::unique('master_genre', 'nama_genre')->ignore($genre->id_genre, 'id_genre')],
        ]);
        $genre->update($data);
        return back()->with('success', 'Data Genre berhasil diperbarui.');
    }

    public function genreDestroy(MasterGenre $genre): RedirectResponse
    {
        return $this->safeDelete(fn () => $genre->delete(), 'Genre');
    }

    // ==================== 3. MASTER STUDIO ====================
    public function studioIndex(): View
    {
        $studios = MasterStudio::with('bioskop')->withCount('kursis')->orderBy('id_bioskop')->orderBy('nama_studio')->get();
        $bioskops = MasterBioskop::orderBy('nama_bioskop')->get();
        return view('master.studio', compact('studios', 'bioskops'));
    }

    public function studioStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_bioskop' => ['required', 'exists:master_bioskop,id_bioskop'],
            'nama_studio' => ['required', 'string', 'max:80'],
            'kapasitas' => ['required', 'integer', 'min:4', 'max:300'],
            'jenis_studio' => ['required', 'in:Regular,Macro XE,VIP/Luxe'],
        ]);
        MasterStudio::create($data);
        return back()->with('success', 'Data Studio berhasil ditambahkan.');
    }

    public function studioUpdate(Request $request, MasterStudio $studio): RedirectResponse
    {
        $data = $request->validate([
            'id_bioskop' => ['required', 'exists:master_bioskop,id_bioskop'],
            'nama_studio' => ['required', 'string', 'max:80'],
            'kapasitas' => ['required', 'integer', 'min:4', 'max:300'],
            'jenis_studio' => ['required', 'in:Regular,Macro XE,VIP/Luxe'],
        ]);
        $studio->update($data);
        return back()->with('success', 'Data Studio berhasil diperbarui.');
    }

    public function studioDestroy(MasterStudio $studio): RedirectResponse
    {
        return $this->safeDelete(fn () => $studio->delete(), 'Studio');
    }

    // ==================== 4. MASTER KURSI ====================
    public function kursiIndex(Request $request): View
    {
        $selectedStudio = $request->integer('id_studio') ?: null;
        $studios = MasterStudio::with('bioskop')->orderBy('id_bioskop')->orderBy('nama_studio')->get();

        $query = MasterKursi::with('studio.bioskop')->orderBy('id_studio')->orderBy('baris')->orderBy('nomor_kursi');
        if ($selectedStudio) {
            $query->where('id_studio', $selectedStudio);
        }
        $kursis = $query->get();

        return view('master.kursi', compact('kursis', 'studios', 'selectedStudio'));
    }

    public function kursiStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_studio' => ['required', 'exists:master_studio,id_studio'],
            'baris' => ['required', 'string', 'max:5'],
            'nomor_kursi' => [
                'required',
                'string',
                'max:10',
                Rule::unique('master_kursi', 'nomor_kursi')->where('id_studio', $request->id_studio),
            ],
        ]);
        $data['baris'] = strtoupper($data['baris']);
        $data['nomor_kursi'] = strtoupper($data['nomor_kursi']);

        MasterKursi::create($data);
        $totalKursi = MasterKursi::where('id_studio', $data['id_studio'])->count();
        MasterStudio::where('id_studio', $data['id_studio'])->where('kapasitas', '<', $totalKursi)->update(['kapasitas' => $totalKursi]);
        return back()->with('success', 'Data Kursi berhasil ditambahkan.');
    }

    public function kursiUpdate(Request $request, MasterKursi $kursi): RedirectResponse
    {
        $data = $request->validate([
            'id_studio' => ['required', 'exists:master_studio,id_studio'],
            'baris' => ['required', 'string', 'max:5'],
            'nomor_kursi' => [
                'required',
                'string',
                'max:10',
                Rule::unique('master_kursi', 'nomor_kursi')
                    ->where('id_studio', $request->id_studio)
                    ->ignore($kursi->id_kursi, 'id_kursi'),
            ],
        ]);
        $data['baris'] = strtoupper($data['baris']);
        $data['nomor_kursi'] = strtoupper($data['nomor_kursi']);

        $kursi->update($data);
        return back()->with('success', 'Data Kursi berhasil diperbarui.');
    }

    public function kursiDestroy(MasterKursi $kursi): RedirectResponse
    {
        $studioId = $kursi->id_studio;
        return $this->safeDelete(function () use ($kursi, $studioId) {
            $kursi->delete();
            $totalKursi = MasterKursi::where('id_studio', $studioId)->count();
            if ($totalKursi > 0) {
                MasterStudio::where('id_studio', $studioId)->update(['kapasitas' => $totalKursi]);
            }
        }, 'Kursi');
    }

    public function kursiGenerate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_studio' => ['required', 'exists:master_studio,id_studio'],
            'jumlah_baris' => ['required', 'integer', 'min:1', 'max:12'],
            'kursi_per_baris' => ['required', 'integer', 'min:1', 'max:16'],
        ]);

        $rows = array_slice(range('A', 'Z'), 0, (int) $data['jumlah_baris']);
        $added = 0;

        foreach ($rows as $row) {
            for ($c = 1; $c <= (int) $data['kursi_per_baris']; $c++) {
                $code = $row . $c;
                $exists = MasterKursi::where('id_studio', $data['id_studio'])->where('nomor_kursi', $code)->exists();
                if (! $exists) {
                    MasterKursi::create([
                        'id_studio' => $data['id_studio'],
                        'baris' => $row,
                        'nomor_kursi' => $code,
                    ]);
                    $added++;
                }
            }
        }

        // Sync kapasitas studio
        $totalKursi = MasterKursi::where('id_studio', $data['id_studio'])->count();
        MasterStudio::where('id_studio', $data['id_studio'])->update(['kapasitas' => $totalKursi]);

        return back()->with('success', "Berhasil generate {$added} kursi baru (total kursi studio kini {$totalKursi}).");
    }

    // ==================== 5. MASTER FILM ====================
    public function filmIndex(): View
    {
        $films = MasterFilm::with('genre')->orderBy('id_film', 'desc')->get();
        $genres = MasterGenre::orderBy('nama_genre')->get();
        return view('master.film', compact('films', 'genres'));
    }

    private function resolveFilmPoster(Request $request, ?string $fallback = null): ?string
    {
        // 1. Prioritas: data URI terkompresi dari browser (cepat & 100% permanen di DB lokal maupun Vercel)
        $posterData = $request->input('poster_data');
        if (is_string($posterData) && str_starts_with($posterData, 'data:image/')) {
            return $posterData;
        }

        // 2. Fallback: file upload langsung (disimpan permanen sebagai base64 data URI di DB)
        if ($request->hasFile('poster_file') && $request->file('poster_file')->isValid()) {
            $file = $request->file('poster_file');
            $mime = $file->getMimeType() ?: 'image/jpeg';
            $raw = file_get_contents($file->getRealPath());
            if ($raw !== false) {
                return 'data:' . $mime . ';base64,' . base64_encode($raw);
            }
        }

        // 3. URL Poster (mendukung URL panjang hingga 2000 karakter maupun data:image/)
        $posterUrl = trim((string) $request->input('poster_url', ''));
        if ($posterUrl !== '') {
            return $posterUrl;
        }

        return $fallback;
    }

    public function filmStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_genre' => ['required', 'exists:master_genre,id_genre'],
            'judul_film' => ['required', 'string', 'max:150'],
            'durasi' => ['required', 'integer', 'min:30', 'max:360'],
            'rating_usia' => ['required', 'in:SU,R13+,D17+,21+'],
            'sinopsis' => ['required', 'string'],
            'poster_data' => ['nullable', 'string', 'max:2500000'],
            'poster_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,avif,bmp,jfif', 'max:5120'],
            'poster_url' => ['nullable', 'string', 'max:2000', function ($attr, $value, $fail) {
                if ($value && ! str_starts_with($value, 'http://') && ! str_starts_with($value, 'https://') && ! str_starts_with($value, 'data:image/')) {
                    $fail('URL poster harus diawali dengan https:// atau http://.');
                }
            }],
        ], [
            'poster_file.mimes' => 'Format poster harus berupa gambar (JPG, PNG, WEBP, GIF, AVIF, atau JFIF).',
            'poster_file.max' => 'Ukuran file poster maksimal 5 MB.',
            'poster_file.uploaded' => 'File poster gagal diunggah (ukuran terlalu besar). Gunakan gambar di bawah 5 MB.',
            'poster_url.max' => 'URL poster terlalu panjang (maksimal 2000 karakter).',
        ]);

        $poster = $this->resolveFilmPoster($request, null);

        MasterFilm::create([
            'id_genre' => $data['id_genre'],
            'judul_film' => $data['judul_film'],
            'durasi' => $data['durasi'],
            'rating_usia' => $data['rating_usia'],
            'sinopsis' => $data['sinopsis'],
            'poster' => $poster,
        ]);

        return back()->with('success', 'Data Film berhasil ditambahkan.');
    }

    public function filmUpdate(Request $request, MasterFilm $film): RedirectResponse
    {
        $data = $request->validate([
            'id_genre' => ['required', 'exists:master_genre,id_genre'],
            'judul_film' => ['required', 'string', 'max:150'],
            'durasi' => ['required', 'integer', 'min:30', 'max:360'],
            'rating_usia' => ['required', 'in:SU,R13+,D17+,21+'],
            'sinopsis' => ['required', 'string'],
            'poster_data' => ['nullable', 'string', 'max:2500000'],
            'poster_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,avif,bmp,jfif', 'max:5120'],
            'poster_url' => ['nullable', 'string', 'max:2000', function ($attr, $value, $fail) {
                if ($value && ! str_starts_with($value, 'http://') && ! str_starts_with($value, 'https://') && ! str_starts_with($value, 'data:image/')) {
                    $fail('URL poster harus diawali dengan https:// atau http://.');
                }
            }],
        ], [
            'poster_file.mimes' => 'Format poster harus berupa gambar (JPG, PNG, WEBP, GIF, AVIF, atau JFIF).',
            'poster_file.max' => 'Ukuran file poster maksimal 5 MB.',
            'poster_file.uploaded' => 'File poster gagal diunggah (ukuran terlalu besar). Gunakan gambar di bawah 5 MB.',
            'poster_url.max' => 'URL poster terlalu panjang (maksimal 2000 karakter).',
        ]);

        $oldPoster = $film->poster;
        $poster = $this->resolveFilmPoster($request, $oldPoster);

        if ($poster !== $oldPoster && $oldPoster && ! str_starts_with($oldPoster, 'http') && ! str_starts_with($oldPoster, 'data:')) {
            Storage::disk('public')->delete($oldPoster);
        }

        $film->update([
            'id_genre' => $data['id_genre'],
            'judul_film' => $data['judul_film'],
            'durasi' => $data['durasi'],
            'rating_usia' => $data['rating_usia'],
            'sinopsis' => $data['sinopsis'],
            'poster' => $poster,
        ]);

        return back()->with('success', 'Data Film berhasil diperbarui.');
    }

    public function filmDestroy(MasterFilm $film): RedirectResponse
    {
        return $this->safeDelete(function () use ($film) {
            $poster = $film->poster;
            $film->delete();
            if ($poster && ! str_starts_with($poster, 'http') && ! str_starts_with($poster, 'data:')) {
                Storage::disk('public')->delete($poster);
            }
        }, 'Film');
    }

    // ==================== 6. MASTER HARGA TIKET ====================
    public function hargaIndex(): View
    {
        $hargas = MasterHargaTiket::orderBy('jenis_studio')->orderBy('jenis_hari')->get();
        return view('master.harga', compact('hargas'));
    }

    public function hargaStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_hari' => ['required', 'in:Weekday,Weekend,Holiday'],
            'jenis_studio' => ['required', 'in:Regular,Macro XE,VIP/Luxe'],
            'harga' => ['required', 'integer', 'min:10000', 'max:2000000'],
        ]);
        MasterHargaTiket::create($data);
        return back()->with('success', 'Data Harga Tiket berhasil ditambahkan.');
    }

    public function hargaUpdate(Request $request, MasterHargaTiket $harga): RedirectResponse
    {
        $data = $request->validate([
            'jenis_hari' => ['required', 'in:Weekday,Weekend,Holiday'],
            'jenis_studio' => ['required', 'in:Regular,Macro XE,VIP/Luxe'],
            'harga' => ['required', 'integer', 'min:10000', 'max:2000000'],
        ]);
        $harga->update($data);
        return back()->with('success', 'Data Harga Tiket berhasil diperbarui.');
    }

    public function hargaDestroy(MasterHargaTiket $harga): RedirectResponse
    {
        return $this->safeDelete(fn () => $harga->delete(), 'Harga Tiket');
    }

    // ==================== 7. MASTER JADWAL TAYANG ====================
    public function jadwalIndex(): View
    {
        $jadwals = MasterJadwalTayang::with(['film', 'studio.bioskop', 'hargaTiket'])
            ->orderByDesc('tanggal')
            ->orderBy('jam_tayang')
            ->get();
        $films = MasterFilm::orderBy('judul_film')->get();
        $studios = MasterStudio::with('bioskop')->orderBy('id_bioskop')->orderBy('nama_studio')->get();
        $hargas = MasterHargaTiket::orderBy('jenis_studio')->orderBy('jenis_hari')->get();

        return view('master.jadwal', compact('jadwals', 'films', 'studios', 'hargas'));
    }

    public function jadwalStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_film' => ['required', 'exists:master_film,id_film'],
            'id_studio' => ['required', 'exists:master_studio,id_studio'],
            'id_harga' => ['required', 'exists:master_harga_tiket,id_harga'],
            'tanggal' => ['required', 'date'],
            'jam_tayang' => ['required'],
        ]);
        $jamNorm = strlen((string) $data['jam_tayang']) === 5 ? $data['jam_tayang'] . ':00' : $data['jam_tayang'];
        $bentrok = MasterJadwalTayang::where('id_studio', $data['id_studio'])
            ->whereDate('tanggal', $data['tanggal'])
            ->where('jam_tayang', $jamNorm)
            ->exists();
        if ($bentrok) {
            return back()->withErrors(['jam_tayang' => 'Jadwal bentrok: studio tersebut sudah memiliki tayangan pada tanggal dan jam yang sama.']);
        }
        $data['jam_tayang'] = $jamNorm;
        MasterJadwalTayang::create($data);
        return back()->with('success', 'Data Jadwal Tayang berhasil ditambahkan.');
    }

    public function jadwalUpdate(Request $request, MasterJadwalTayang $jadwal): RedirectResponse
    {
        $data = $request->validate([
            'id_film' => ['required', 'exists:master_film,id_film'],
            'id_studio' => ['required', 'exists:master_studio,id_studio'],
            'id_harga' => ['required', 'exists:master_harga_tiket,id_harga'],
            'tanggal' => ['required', 'date'],
            'jam_tayang' => ['required'],
        ]);
        $jamNorm = strlen((string) $data['jam_tayang']) === 5 ? $data['jam_tayang'] . ':00' : $data['jam_tayang'];
        $bentrok = MasterJadwalTayang::where('id_studio', $data['id_studio'])
            ->whereDate('tanggal', $data['tanggal'])
            ->where('jam_tayang', $jamNorm)
            ->where('id_jadwal', '!=', $jadwal->id_jadwal)
            ->exists();
        if ($bentrok) {
            return back()->withErrors(['jam_tayang' => 'Jadwal bentrok: studio tersebut sudah memiliki tayangan pada tanggal dan jam yang sama.']);
        }
        $data['jam_tayang'] = $jamNorm;
        $jadwal->update($data);
        return back()->with('success', 'Data Jadwal Tayang berhasil diperbarui.');
    }

    public function jadwalDestroy(MasterJadwalTayang $jadwal): RedirectResponse
    {
        return $this->safeDelete(fn () => $jadwal->delete(), 'Jadwal Tayang');
    }

    // ==================== 8. MASTER METODE PEMBAYARAN ====================
    public function metodeIndex(): View
    {
        $metodes = MasterMetodePembayaran::orderBy('id_pembayaran', 'desc')->get();
        return view('master.metode', compact('metodes'));
    }

    public function metodeStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_metode' => ['required', 'string', 'max:80', 'unique:master_metode_pembayaran,nama_metode'],
        ]);
        MasterMetodePembayaran::create($data);
        return back()->with('success', 'Data Metode Pembayaran berhasil ditambahkan.');
    }

    public function metodeUpdate(Request $request, MasterMetodePembayaran $metode): RedirectResponse
    {
        $data = $request->validate([
            'nama_metode' => [
                'required',
                'string',
                'max:80',
                Rule::unique('master_metode_pembayaran', 'nama_metode')->ignore($metode->id_pembayaran, 'id_pembayaran'),
            ],
        ]);
        $metode->update($data);
        return back()->with('success', 'Data Metode Pembayaran berhasil diperbarui.');
    }

    public function metodeDestroy(MasterMetodePembayaran $metode): RedirectResponse
    {
        return $this->safeDelete(fn () => $metode->delete(), 'Metode Pembayaran');
    }

    // ==================== 9. MASTER PROMO ====================
    public function promoIndex(): View
    {
        $promos = MasterPromo::orderBy('id_promo', 'desc')->get();
        return view('master.promo', compact('promos'));
    }

    public function promoStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode_promo' => ['required', 'string', 'max:40', 'unique:master_promo,kode_promo'],
            'diskon' => ['required', 'integer', 'min:1', 'max:100'],
            'periode_mulai' => ['required', 'date'],
            'periode_selesai' => ['required', 'date', 'after_or_equal:periode_mulai'],
        ]);
        $data['kode_promo'] = strtoupper($data['kode_promo']);
        MasterPromo::create($data);
        return back()->with('success', 'Data Promo berhasil ditambahkan.');
    }

    public function promoUpdate(Request $request, MasterPromo $promo): RedirectResponse
    {
        $data = $request->validate([
            'kode_promo' => [
                'required',
                'string',
                'max:40',
                Rule::unique('master_promo', 'kode_promo')->ignore($promo->id_promo, 'id_promo'),
            ],
            'diskon' => ['required', 'integer', 'min:1', 'max:100'],
            'periode_mulai' => ['required', 'date'],
            'periode_selesai' => ['required', 'date', 'after_or_equal:periode_mulai'],
        ]);
        $data['kode_promo'] = strtoupper($data['kode_promo']);
        $promo->update($data);
        return back()->with('success', 'Data Promo berhasil diperbarui.');
    }

    public function promoDestroy(MasterPromo $promo): RedirectResponse
    {
        return $this->safeDelete(fn () => $promo->delete(), 'Promo');
    }

    // ==================== 10. MASTER USER ====================
    public function userIndex(): View
    {
        $users = MasterUser::orderBy('id_user', 'desc')->get();
        return view('master.user', compact('users'));
    }

    public function userStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'unique:master_user,username'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:Admin,Operator'],
        ]);
        $data['password'] = Hash::make($data['password']);
        MasterUser::create($data);
        return back()->with('success', 'Data User berhasil ditambahkan.');
    }

    public function userUpdate(Request $request, MasterUser $user): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'username' => [
                'required',
                'string',
                'max:60',
                Rule::unique('master_user', 'username')->ignore($user->id_user, 'id_user'),
            ],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:Admin,Operator'],
        ]);

        $payload = [
            'nama' => $data['nama'],
            'username' => $data['username'],
            'role' => $data['role'],
        ];
        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
        return back()->with('success', 'Data User berhasil diperbarui.');
    }

    public function userDestroy(Request $request, MasterUser $user): RedirectResponse
    {
        if ($request->user()->id_user === $user->id_user) {
            return back()->withErrors(['Akun yang sedang login tidak dapat dihapus.']);
        }
        return $this->safeDelete(fn () => $user->delete(), 'User');
    }

    // ==================== 11. F&B / CONCESSION ====================
    public function fnbIndex(): View
    {
        $fnbs = MasterFnb::orderBy('kategori')->orderBy('nama_item')->get();
        return view('master.fnb', compact('fnbs'));
    }

    public function fnbStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_item' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'in:Paket Combo,Popcorn,Minuman,Snack'],
            'harga' => ['required', 'integer', 'min:1000', 'max:1000000'],
            'stok' => ['required', 'integer', 'min:0', 'max:10000'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ]);
        MasterFnb::create($data);
        return back()->with('success', 'Data F&B / Concession berhasil ditambahkan.');
    }

    public function fnbUpdate(Request $request, MasterFnb $fnb): RedirectResponse
    {
        $data = $request->validate([
            'nama_item' => ['required', 'string', 'max:120'],
            'kategori' => ['required', 'in:Paket Combo,Popcorn,Minuman,Snack'],
            'harga' => ['required', 'integer', 'min:1000', 'max:1000000'],
            'stok' => ['required', 'integer', 'min:0', 'max:10000'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ]);
        $fnb->update($data);
        return back()->with('success', 'Data F&B / Concession berhasil diperbarui.');
    }

    public function fnbDestroy(MasterFnb $fnb): RedirectResponse
    {
        return $this->safeDelete(fn () => $fnb->delete(), 'F&B');
    }
}