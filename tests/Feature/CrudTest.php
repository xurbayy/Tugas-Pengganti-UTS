<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    private User $petugas;

    protected function setUp(): void
    {
        parent::setUp();

        $this->petugas = User::factory()->create(['role' => User::ROLE_PETUGAS]);
    }

    public function test_kategori_bisa_ditambah(): void
    {
        $this->actingAs($this->petugas)
            ->post('/kategori', ['nama' => 'Fiksi', 'keterangan' => 'Novel'])
            ->assertRedirect('/kategori');

        $this->assertDatabaseHas('kategori', ['nama' => 'Fiksi']);
    }

    public function test_kategori_wajib_isi_nama(): void
    {
        $this->actingAs($this->petugas)
            ->post('/kategori', ['nama' => ''])
            ->assertSessionHasErrors('nama');
    }

    public function test_nama_kategori_tidak_boleh_sama(): void
    {
        Kategori::create(['nama' => 'Fiksi']);

        $this->actingAs($this->petugas)
            ->post('/kategori', ['nama' => 'Fiksi'])
            ->assertSessionHasErrors('nama');
    }

    public function test_buku_bisa_ditambah_dan_tampil_di_daftar(): void
    {
        $kategori = Kategori::create(['nama' => 'Teknologi']);

        $this->actingAs($this->petugas)->post('/buku', [
            'kategori_id' => $kategori->id,
            'judul' => 'Belajar Laravel',
            'pengarang' => 'Tim Kampus',
            'penerbit' => 'Informatika',
            'tahun' => 2024,
            'stok' => 2,
        ])->assertRedirect('/buku');

        $this->assertDatabaseHas('buku', ['judul' => 'Belajar Laravel']);
        $this->actingAs($this->petugas)->get('/buku')->assertSee('Belajar Laravel');
    }

    public function test_stok_buku_tidak_boleh_negatif(): void
    {
        $kategori = Kategori::create(['nama' => 'Teknologi']);

        $this->actingAs($this->petugas)->post('/buku', [
            'kategori_id' => $kategori->id,
            'judul' => 'Buku Aneh',
            'pengarang' => 'Penulis',
            'stok' => -1,
        ])->assertSessionHasErrors('stok');
    }

    public function test_email_anggota_tidak_boleh_ganda(): void
    {
        Anggota::create([
            'nama' => 'Andi',
            'email' => 'andi@mail.test',
            'telepon' => '081200000001',
            'alamat' => 'Jl. Merdeka 1',
        ]);

        $this->actingAs($this->petugas)->post('/anggota', [
            'nama' => 'Andi Lain',
            'email' => 'andi@mail.test',
            'telepon' => '081200000002',
            'alamat' => 'Jl. Melati 2',
        ])->assertSessionHasErrors('email');
    }

    public function test_semua_kolom_anggota_wajib_diisi(): void
    {
        $this->actingAs($this->petugas)
            ->post('/anggota', ['nama' => 'Tanpa Data'])
            ->assertSessionHasErrors(['email', 'telepon', 'alamat']);

        $this->assertDatabaseMissing('anggota', ['nama' => 'Tanpa Data']);
    }

    public function test_telepon_anggota_harus_angka(): void
    {
        $this->actingAs($this->petugas)->post('/anggota', [
            'nama' => 'Rina',
            'email' => 'rina2@mail.test',
            'telepon' => 'bukan-angka',
            'alamat' => 'Jl. Kenanga 3',
        ])->assertSessionHasErrors('telepon');
    }

    public function test_peminjaman_mengurangi_stok_dan_pengembalian_menambah_stok(): void
    {
        $buku = $this->bukuDenganStok(2);
        $anggota = Anggota::create(['nama' => 'Siti', 'email' => 'siti@mail.test']);

        $this->actingAs($this->petugas)->post('/peminjaman', [
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => Peminjaman::STATUS_DIPINJAM,
        ])->assertRedirect('/peminjaman');

        $this->assertSame(1, $buku->fresh()->stok);

        $pinjam = Peminjaman::first();

        $this->actingAs($this->petugas)->put('/peminjaman/'.$pinjam->id, [
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => Peminjaman::STATUS_DIKEMBALIKAN,
            'tanggal_kembali' => now()->toDateString(),
        ])->assertRedirect('/peminjaman');

        $this->assertSame(2, $buku->fresh()->stok);
        $this->assertSame(Peminjaman::STATUS_DIKEMBALIKAN, $pinjam->fresh()->status);
    }

    public function test_tanggal_kembali_wajib_isi_kalau_status_dikembalikan(): void
    {
        $buku = $this->bukuDenganStok(1);
        $anggota = Anggota::create(['nama' => 'Budi', 'email' => 'budi@mail.test']);

        $this->actingAs($this->petugas)->post('/peminjaman', [
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => Peminjaman::STATUS_DIKEMBALIKAN,
        ])->assertSessionHasErrors('tanggal_kembali');
    }

    public function test_buku_yang_masih_dipinjam_tidak_bisa_dihapus(): void
    {
        $buku = $this->bukuDenganStok(1);
        $anggota = Anggota::create(['nama' => 'Rina', 'email' => 'rina@mail.test']);

        Peminjaman::create([
            'anggota_id' => $anggota->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => now()->toDateString(),
            'status' => Peminjaman::STATUS_DIPINJAM,
        ]);

        $this->actingAs($this->petugas)->delete('/buku/'.$buku->id)->assertRedirect();

        $this->assertDatabaseHas('buku', ['id' => $buku->id]);
    }

    private function bukuDenganStok(int $stok): Buku
    {
        $kategori = Kategori::firstOrCreate(['nama' => 'Umum']);

        return Buku::create([
            'kategori_id' => $kategori->id,
            'judul' => 'Buku Uji',
            'pengarang' => 'Penulis Uji',
            'stok' => $stok,
        ]);
    }
}