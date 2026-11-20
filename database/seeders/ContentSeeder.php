<?php

namespace Database\Seeders;

use App\Enums\DocumentCategory;
use App\Enums\GalleryItemType;
use App\Enums\TeamGroup;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\NewsPost;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Sample website content with placeholder images and documents. Development only.
 */
class ContentSeeder extends Seeder
{
    /**
     * @var list<string>
     */
    private const UPLOAD_DIRECTORIES = ['news', 'products', 'gallery', 'team', 'documents'];

    public function run(): void
    {
        foreach (self::UPLOAD_DIRECTORIES as $directory) {
            Storage::disk('public')->deleteDirectory($directory);
        }

        $this->seedProducts();
        $this->seedNews();
        $this->seedGallery();
        $this->seedTeam();
        $this->seedDocuments();
    }

    private function seedProducts(): void
    {
        $catalogue = [
            'Transmission Poles' => [
                ['Treated Electricity Transmission Poles', true],
                ['Telecommunication Poles', false],
            ],
            'Building and Fencing Poles' => [
                ['Treated Fencing Poles', true],
                ['Construction Poles', false],
            ],
            'Sawn Timber' => [
                ['Pine Sawn Timber', true],
                ['Eucalyptus Sawn Timber', false],
            ],
            'Seedlings' => [
                ['Pine Seedlings', true],
                ['Eucalyptus Seedlings', false],
            ],
        ];

        $categoryOrder = 0;

        foreach ($catalogue as $categoryName => $products) {
            $category = ProductCategory::create([
                'name' => $categoryName,
                'sort_order' => $categoryOrder++,
            ]);

            foreach ($products as $productOrder => [$name, $featured]) {
                Product::factory()->for($category, 'category')->create([
                    'name' => $name,
                    'image' => $this->placeholderImage('products', $name),
                    'is_featured' => $featured,
                    'sort_order' => $productOrder,
                ]);
            }
        }
    }

    private function seedNews(): void
    {
        NewsPost::factory(12)->make()->each(function (NewsPost $post) {
            $post->cover_image = $this->placeholderImage('news', $post->title);
            $post->save();
        });

        NewsPost::factory(2)->draft()->create();
        NewsPost::factory()->scheduled()->create();
    }

    private function seedGallery(): void
    {
        foreach (['Plantation Tour 2026', 'Nursery Operations', 'Community Outreach'] as $title) {
            $album = GalleryAlbum::factory()->create([
                'title' => $title,
                'cover_image' => $this->placeholderImage('gallery/covers', $title),
            ]);

            foreach (range(1, 6) as $order) {
                $album->items()->create([
                    'type' => GalleryItemType::Image,
                    'image_path' => $this->placeholderImage('gallery/items', "{$title} {$order}"),
                    'caption' => fake()->sentence(6),
                    'sort_order' => $order,
                ]);
            }

            $album->items()->create([
                'type' => GalleryItemType::Video,
                'video_url' => 'https://www.youtube.com/watch?v='.fake()->regexify('[A-Za-z0-9_-]{11}'),
                'caption' => "{$title} video",
                'sort_order' => 7,
            ]);
        }
    }

    private function seedTeam(): void
    {
        $team = [
            TeamGroup::Board->value => [
                'Board Chairperson', 'Vice Board Chairperson', 'Board Member', 'Board Member', 'Board Member',
            ],
            TeamGroup::Management->value => [
                'Managing Director', 'Director - Finance', 'Director - Plantations',
                'Director - Marketing and Sales', 'Company Secretary',
            ],
        ];

        foreach ($team as $group => $positions) {
            foreach ($positions as $order => $position) {
                $name = fake()->name();

                TeamMember::factory()->create([
                    'name' => $name,
                    'position' => $position,
                    'group' => $group,
                    'photo' => $this->placeholderImage('team', $name, 600, 600),
                    'sort_order' => $order,
                ]);
            }
        }
    }

    private function seedDocuments(): void
    {
        $documents = [
            ['Annual Report 2024', DocumentCategory::AnnualReport, '2025-06-30'],
            ['Annual Report 2025', DocumentCategory::AnnualReport, '2026-06-30'],
            ['Procurement Policy', DocumentCategory::Policy, '2025-01-15'],
            ['Corporate Brochure', DocumentCategory::Brochure, '2026-03-01'],
        ];

        foreach ($documents as [$title, $category, $publishedAt]) {
            $path = 'documents/'.Str::slug($title).'.pdf';
            Storage::disk('public')->put($path, $this->placeholderPdf($title));

            Document::create([
                'title' => $title,
                'category' => $category,
                'file_path' => $path,
                'published_at' => $publishedAt,
                'is_published' => true,
            ]);
        }
    }

    private function placeholderImage(string $directory, string $label, int $width = 1200, int $height = 800): string
    {
        $image = imagecreatetruecolor($width, $height);

        $shades = [[27, 94, 32], [46, 125, 50], [56, 142, 60], [85, 107, 47], [104, 159, 56]];
        [$r, $g, $b] = $shades[crc32($label) % count($shades)];
        imagefill($image, 0, 0, imagecolorallocate($image, $r, $g, $b));

        $text = Str::limit($label, 40);
        $font = 5;
        imagestring(
            $image,
            $font,
            (int) (($width - imagefontwidth($font) * strlen($text)) / 2),
            (int) (($height - imagefontheight($font)) / 2),
            $text,
            imagecolorallocate($image, 255, 255, 255),
        );

        ob_start();
        imagejpeg($image, null, 80);
        $contents = ob_get_clean();

        $path = $directory.'/'.Str::slug($label).'-'.Str::lower(Str::random(6)).'.jpg';
        Storage::disk('public')->put($path, $contents);

        return $path;
    }

    private function placeholderPdf(string $title): string
    {
        $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], "ZAFFICO - {$title} (sample document)");
        $stream = "BT /F1 18 Tf 72 720 Td ({$text}) Tj ET";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= 'xref'."\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf.'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }
}
