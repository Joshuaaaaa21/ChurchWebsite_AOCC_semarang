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
}
