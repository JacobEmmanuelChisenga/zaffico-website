<?php

namespace Tests\Unit;

use App\Support\PublicMedia;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicMediaTest extends TestCase
{
    public function test_bundled_asset_urls_use_the_public_directory(): void
    {
        $path = 'images/brand/zaffico-icon.png';

        $this->assertTrue(PublicMedia::isBundledAsset($path));
        $this->assertSame(asset($path), PublicMedia::url($path));
    }

    public function test_storage_paths_use_the_public_disk_url(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('news/example.jpg', 'test');

        $url = PublicMedia::url('news/example.jpg');

        $this->assertNotNull($url);
        $this->assertStringContainsString('/storage/news/example.jpg', $url);
    }
}
