<?php

namespace Tests\Feature;

use App\Support\ImageStorage;
use Tests\TestCase;

class ImageStorageTest extends TestCase
{
    public function test_managed_upload_paths_use_the_public_bucket_url_when_image_disk_is_s3(): void
    {
        config([
            'filesystems.image_disk' => 's3',
            'filesystems.disks.s3.driver' => 's3',
            'filesystems.disks.s3.key' => 'test-access-key',
            'filesystems.disks.s3.secret' => 'test-secret-key',
            'filesystems.disks.s3.region' => 'ap-southeast-1',
            'filesystems.disks.s3.bucket' => 'sth-lexora-media',
            'filesystems.disks.s3.endpoint' => 'https://project-ref.storage.supabase.co/storage/v1/s3',
            'filesystems.disks.s3.url' => 'https://project-ref.supabase.co/storage/v1/object/public/sth-lexora-media',
            'filesystems.disks.s3.use_path_style_endpoint' => true,
        ]);

        $this->assertSame('s3', ImageStorage::diskName());
        $this->assertSame(
            'https://project-ref.supabase.co/storage/v1/object/public/sth-lexora-media/facilities/contoh.jpg',
            ImageStorage::url('facilities/contoh.jpg'),
        );
    }

    public function test_built_in_asset_paths_are_not_treated_as_uploaded_images(): void
    {
        config(['filesystems.image_disk' => 's3']);

        $this->assertFalse(ImageStorage::isManaged('images/moot-court.png'));
        $this->assertFalse(ImageStorage::isManaged('https://example.test/gambar.jpg'));
        $this->assertTrue(ImageStorage::isManaged('facilities/contoh.jpg'));
        $this->assertSame('images/moot-court.png', ImageStorage::url('images/moot-court.png'));
    }
}
