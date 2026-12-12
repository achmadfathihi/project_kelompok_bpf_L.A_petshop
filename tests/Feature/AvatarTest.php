<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvatarTest extends TestCase
{
    use RefreshDatabase;

    private function pelanggan(): User
    {
        return User::factory()->create(['phone' => '08123456' . random_int(1000, 9999)])->refresh();
    }

    public function test_pelanggan_bisa_mengunggah_foto_profil(): void
    {
        Storage::fake('public');
        $user = $this->pelanggan();

        $this->actingAs($user)->from(route('profil.edit'))
            ->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->image('foto.png', 1200, 800)])
            ->assertRedirect(route('profil.edit'))
            ->assertSessionHas('status', 'Foto profil diperbarui.');

        $path = $user->fresh()->avatar;
        $this->assertStringStartsWith('avatar/', $path);
        Storage::disk('public')->assertExists($path);
        [$w, $h, $type] = getimagesizefromstring(Storage::disk('public')->get($path));
        $this->assertSame([320, 320, IMAGETYPE_JPEG], [$w, $h, $type]);
    }

    public function test_foto_lama_dihapus_saat_diganti(): void
    {
        Storage::fake('public');
        $user = $this->pelanggan();
        $this->actingAs($user)->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->image('a.jpg', 400, 400)]);
        $old = $user->fresh()->avatar;

        $this->actingAs($user)->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->image('b.jpg', 400, 400)]);

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($user->fresh()->avatar);
    }

    public function test_file_bukan_gambar_ditolak(): void
    {
        Storage::fake('public');
        $user = $this->pelanggan();

        $this->actingAs($user)
            ->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->create('virus.php.jpg', 10, 'application/x-php')])
            ->assertSessionHasErrors('avatar');
        $this->assertNull($user->fresh()->avatar);
    }

    public function test_gambar_terlalu_kecil_atau_terlalu_besar_ditolak(): void
    {
        Storage::fake('public');
        $user = $this->pelanggan();

        $this->actingAs($user)->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->image('kecil.jpg', 50, 50)])
            ->assertSessionHasErrors('avatar');
        $this->actingAs($user)->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->image('besar.jpg', 400, 400)->size(6000)])
            ->assertSessionHasErrors('avatar');
    }

    public function test_pelanggan_bisa_menghapus_foto(): void
    {
        Storage::fake('public');
        $user = $this->pelanggan();
        $this->actingAs($user)->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->image('a.jpg', 400, 400)]);
        $path = $user->fresh()->avatar;

        $this->actingAs($user)->delete(route('profil.foto.hapus'))->assertSessionHas('status', 'Foto profil dihapus.');

        Storage::disk('public')->assertMissing($path);
        $this->assertNull($user->fresh()->avatar);
    }

    public function test_tamu_dan_staf_tidak_bisa_mengunggah(): void
    {
        Storage::fake('public');
        $this->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->image('a.jpg', 400, 400)])->assertRedirect();

        $kasir = User::factory()->create();
        $kasir->forceFill(['role' => 'kasir', 'is_active' => true])->save();
        $this->actingAs($kasir)->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->image('a.jpg', 400, 400)])->assertForbidden();
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_halaman_profil_dan_header_menampilkan_foto(): void
    {
        Storage::fake('public');
        $user = $this->pelanggan();
        $this->actingAs($user)->get(route('profil.edit'))->assertOk()->assertSee('Unggah foto')->assertDontSee('Hapus foto');

        $this->actingAs($user)->post(route('profil.foto'), ['avatar' => UploadedFile::fake()->image('a.jpg', 400, 400)]);
        $url = $user->fresh()->avatar_url;
        $this->actingAs($user->fresh())->get(route('profil.edit'))->assertOk()
            ->assertSee($url, false)->assertSee('class="ps-avatar" src="' . $url, false)->assertSee('Hapus foto');
    }
}
