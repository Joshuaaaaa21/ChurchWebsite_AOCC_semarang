<?php

namespace Tests\Unit;

use App\Services\ImageStorageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class ImageStorageServiceTest extends TestCase
{
    public function test_it_stores_valid_images_and_deletes_only_managed_uploads(): void
    {
        Storage::fake('public');
        $service = new ImageStorageService;

        $file = UploadedFile::fake()->image('event-poster.jpg', 800, 600);
        $storedPath = $service->storeOptimizedUpload($file, 'events');

        $this->assertStringStartsWith('uploads/events/', $storedPath);
        Storage::disk('public')->assertExists($storedPath);

        $service->deleteManagedUpload($storedPath);
        Storage::disk('public')->assertMissing($storedPath);

        // Should never touch seeded public assets
        $service->deleteManagedUpload('assets/images/hero/hero-worship-bg.png');
    }

    public function test_it_rejects_non_image_files_disguised_with_image_extension(): void
    {
        Storage::fake('public');
        $service = new ImageStorageService;

        $fakeImage = UploadedFile::fake()->createWithContent('shell.jpg', '<?php echo "not an image";');

        $this->expectException(InvalidArgumentException::class);
        $service->storeOptimizedUpload($fakeImage, 'pastors');
    }

    public function test_it_stores_palette_indexed_png_without_failing_and_ignores_missing_delete(): void
    {
        Storage::fake('public');
        $service = new ImageStorageService;

        // Create a real 8-bit palette (indexed) PNG that triggers PHP 8 imagewebp() failure unless converted to truecolor
        $tmpFile = tempnam(sys_get_temp_dir(), 'aocc_pal_');
        $this->assertNotFalse($tmpFile);
        $pngPath = $tmpFile.'.png';

        $im = imagecreate(120, 80);
        $this->assertNotFalse($im);
        imagecolorallocate($im, 42, 166, 236);
        imagepng($im, $pngPath);
        imagedestroy($im);
        @unlink($tmpFile);

        $uploaded = new UploadedFile($pngPath, 'palette-banner.png', 'image/png', null, true);
        $storedPath = $service->storeOptimizedUpload($uploaded, 'worship');

        @unlink($pngPath);

        $this->assertStringStartsWith('uploads/worship/', $storedPath);
        Storage::disk('public')->assertExists($storedPath);

        // Deleting a non-existent upload path should never throw an exception
        $service->deleteManagedUpload('uploads/worship/does-not-exist-file.webp');
    }
}
