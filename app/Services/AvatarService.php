<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Menyimpan foto profil pelanggan.
 *
 * Foto tidak disimpan apa adanya, tetapi digambar ulang menjadi JPEG persegi 320 x 320:
 * - ukuran file kecil (sekitar 20-40 KB) walaupun yang diunggah foto HP 5 MB,
 * - metadata EXIF ikut terbuang, termasuk lokasi GPS tempat foto diambil,
 * - isi file pasti gambar murni, bukan file lain yang menyamar jadi .jpg.
 */
class AvatarService
{
    public const SIZE = 320;
    public const DIR = 'avatar';

    public function store(UploadedFile $file): string
    {
        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (! $src instanceof GdImage) {
            throw new RuntimeException('File tidak bisa dibaca sebagai gambar.');
        }
        $src = $this->fixOrientation($src, $file->getRealPath());

        // potong bagian tengah jadi persegi, lalu kecilkan
        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);
        $dst = imagecreatetruecolor(self::SIZE, self::SIZE);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255)); // latar putih untuk PNG/WebP transparan
        imagecopyresampled($dst, $src, 0, 0, intdiv($w - $side, 2), intdiv($h - $side, 2), self::SIZE, self::SIZE, $side, $side);

        ob_start();
        imagejpeg($dst, null, 85);
        $jpeg = (string) ob_get_clean();

        $path = self::DIR . '/' . Str::uuid() . '.jpg';
        Storage::disk('public')->put($path, $jpeg);

        return $path;
    }

    public function delete(?string $path): void
    {
        // hanya hapus file di folder avatar, jangan sampai menghapus file lain
        if ($path && str_starts_with($path, self::DIR . '/')) {
            Storage::disk('public')->delete($path);
        }
    }

    /** Foto dari HP sering tersimpan miring dan hanya "diputar" lewat EXIF. */
    private function fixOrientation(GdImage $img, string $path): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $img;
        }
        $exif = @exif_read_data($path);
        $rotated = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => imagerotate($img, 180, 0),
            6 => imagerotate($img, -90, 0),
            8 => imagerotate($img, 90, 0),
            default => $img,
        };

        return $rotated instanceof GdImage ? $rotated : $img;
    }
}
