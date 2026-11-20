<?php

namespace Database\Seeders;

use App\Enums\DocumentCategory;
use App\Enums\GalleryItemType;
use App\Enums\TeamGroup;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\NewsPost;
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
    private const UPLOAD_DIRECTORIES = ['news', 'gallery', 'team', 'documents'];

    public function run(): void
    {
        foreach (self::UPLOAD_DIRECTORIES as $directory) {
            Storage::disk('public')->deleteDirectory($directory);
        }

        $this->seedNews();
        $this->seedGallery();
        $this->seedTeam();
        $this->seedDocuments();
    }

    private function seedNews(): void
    {
        foreach (NewsPost::factory(12)->make() as $post) {
            $post->cover_image = $this->placeholderImage('news', $post->title);
            $post->save();
        }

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
        TeamMember::query()->delete();

        // Real profiles. Source photos live under public/images/ and are copied into
        // storage so admins can replace them later through the CMS.
        // Mundia Mundia appears on both Board and Management, as on the current site.
        $board = [
            [
                'name' => 'Dr. Alvert Namasamu Ng\'andu',
                'position' => 'Independent Non-Executive Director and Chairperson of the Board of Directors',
                'photo' => 'Dr.-Alvert-N.-Ngandu-scaled-1-400x400.jpg',
                'bio' => "Dr. Ng'andu holds a PhD in Dynamics from the University of Nottingham, United Kingdom; an MSc in Automobile Product Engineering from the Cranfield Institute of Technology, United Kingdom; and a B.Eng. in Mechanical Engineering from the University of Zambia.\n\n"
                    ."He has served as Executive Director at the Zambia Centre for Accountancy Studies (ZCAS), where he was also the inaugural Vice Chancellor of ZCAS University. He is currently Vice Chancellor of Eden University and Chairman of the National Space Science Programme Technical Steering Committee.\n\n"
                    .'Dr. Ng\'andu is a qualified Court-Annexed Mediator with training in Arbitration. He has served on boards of national significance including the ZESCO Board of Directors (past Chairman), the University of Zambia Council, the Zambia Standards Council, the Engineers\' Registration Board and the ZAMREN Board of Directors.',
            ],
            [
                'name' => 'Prof. Felix Kanungwe Kalaba',
                'position' => 'Independent Non-Executive Director and Chairperson of the Operations Committee of the Board of Directors',
                'photo' => 'Prof.-Felix-K.-Kalaba-scaled-1-400x400.jpg',
                'bio' => "Prof. Kalaba holds a Bachelor of Science Degree in Forestry from Copperbelt University, a Master of Science Degree in Forest Science from Stellenbosch University, and a PhD in Environment from the University of Leeds, United Kingdom.\n\n"
                    ."He is Dean of the School of Natural Resources at Copperbelt University and has over 19 years' experience in the forestry and environment sector, leading research in forestry, biodiversity and climate change.\n\n"
                    .'Prof. Kalaba was awarded the Environment and Climate Change Award for leadership in research in 2021. He was a Lead Author for the Intergovernmental Panel on Climate Change (IPCC) Sixth Assessment Report (Working Group II) and is Board Chairperson of the African Research Impact Network (ARIN).',
            ],
            [
                'name' => 'Peter Mutale Kang\'ombe',
                'position' => 'Independent Non-Executive Director and Chairperson of the Audit and Risk Management Committee of the Board of Directors',
                'photo' => 'Peter-M.-Kangombe-scaled-1-400x400.jpg',
                'bio' => "Peter has over 30 years of professional experience in financial management, auditing, tax planning, accounting, project management, business advisory and insolvency in Zambia and the United Kingdom.\n\n"
                    ."He is a Fellow of the Association of Chartered Certified Accountants (ACCA, United Kingdom) and of the Zambia Institute of Chartered Accountants (ZICA), and holds a Bachelor of Science degree from the University of Zambia.\n\n"
                    .'He has completed LuSE and Securities and Exchange Commission requirements as a securities broker and registered representative. He is an Accredited Insolvency Practitioner and Court-Annexed Mediator in Zambia, and runs PMK Investment Management Limited and Equisolve Advisory Services.',
            ],
            [
                'name' => 'Mwema K. Litana',
                'position' => 'Independent Non-Executive Director and Chairperson of the Finance Committee of the Board of Directors',
                'photo' => 'Mwema-K.-Litana-scaled-1-400x400.jpg',
                'bio' => "Mwema is an entrepreneur and a Business-to-Consumer (B2C) and retention specialist, with over 20 years' experience in financial services and project management in the United Kingdom and Zambia.\n\n"
                    ."She holds a Bachelor of Arts with Honours Degree in International Studies and Economics from the University of Birmingham, and a Diploma in Business Studies from Dudley College. Her career began at HSBC in the UK, followed by senior roles at Lloyds Banking Group and as Head of Retail Products at United Bank for Africa, Zambia.\n\n"
                    .'She founded Kubamba Red Hot Chillis, a value-chain agribusiness, and serves as Executive Director at Dilients Limited. She is also Vice President of the Go Forward Association, supporting women and youths in mining and agricultural co-operatives.',
            ],
            [
                'name' => 'Chanda Mutoni',
                'position' => 'Independent Non-Executive Director and Chairperson of the Business Development Committee of the Board of Directors',
                'photo' => 'Chanda-Mutoni-scaled-1-400x400.jpg',
                'bio' => "Chanda is a highly experienced financial services professional with over 17 years in the industry. He served as Managing Director of Stockbrokers Zambia Limited and is now an independent capital markets consultant.\n\n"
                    ."He holds a Bachelor of Commerce degree from the University of Cape Town, South Africa, and has advised clients ranging from Zambian entrepreneurs to large corporates across a broad spectrum of sectors.\n\n"
                    .'He is Co-Founder of eNgoma Solutions Limited, a Zambian social-impact technology company, and serves on the Advisory Board of Kalene Hill Partners Limited.',
            ],
            [
                'name' => 'Lekani Banda',
                'position' => 'Non-Executive Director',
                'photo' => 'Lekani-Banda-1-400x400.jpg',
                'bio' => "Lekani is a proven and seasoned business leader and executive with over 22 years of work experience, including more than 13 years in management roles.\n\n"
                    .'He holds a Bachelor\'s Degree in Accountancy, a professional qualification under the Association of Chartered Certified Accountants (ACCA), and a Master of Business Administration from Heriot-Watt University, Edinburgh, Scotland. He is a Fellow of ACCA and of the Zambia Institute of Chartered Accountants (ZICA).',
            ],
            [
                'name' => 'Matete Sichizya',
                'position' => 'Non-Executive Director',
                'photo' => 'Matete-Sichizya-1-400x400.jpg',
                'bio' => "Matete is a Chartered Accountant by profession with over 20 years' work experience spanning tax administration, insurance, pensions and financial services.\n\n"
                    .'He holds an MSc, is a Fellow of the Association of Chartered Certified Accountants (FCCA), and holds a Bachelor of Accountancy. He has hands-on experience in strategic management, financial management, administration, project management, change management and enterprise risk management.',
            ],
            [
                'name' => 'Mundia Mundia',
                'position' => 'Managing Director',
                'photo' => 'MD-Zaffico-51-scaled-1-400x400.jpg',
                'bio' => "Mundia is a senior executive with over 20 years' experience in the private and public sectors.\n\n"
                    .'He holds a Bachelor\'s Degree in Accounting from Copperbelt University and a Master\'s in Business Administration from Heriot-Watt University, Edinburgh, Scotland.',
            ],
        ];

        $management = [
            [
                'name' => 'Mundia Mundia',
                'position' => 'Managing Director',
                'photo' => 'MD-Zaffico-51-scaled-1-400x400.jpg',
                'bio' => "Mundia is a senior executive with over 20 years' experience in the private and public sectors.\n\n"
                    .'He holds a Bachelor\'s Degree in Accounting from Copperbelt University and a Master\'s in Business Administration from Heriot-Watt University, Edinburgh, Scotland.',
            ],
            [
                'name' => 'Brian Jere',
                'position' => 'Finance Director',
                'photo' => 'Mr-Jere_a-400x400.jpg',
                'bio' => "Brian is a Chartered Accountant and Certified Enterprise Risk Officer who holds a Bachelor's Degree in Accountancy from Copperbelt University. He has over 19 years' experience in corporate restructuring, risk management and internal audit.\n\n"
                    .'Before becoming Finance Director, he served as Director Internal Audit at ZAFFICO. Earlier roles include Chief Internal Auditor at the Rural Electrification Authority and positions at the Zambia Development Agency and the Zambia Privatisation Agency.',
            ],
            [
                'name' => 'Veronica Lumbo',
                'position' => 'Director Human Resource',
                'photo' => 'Veronica.jpg',
                'bio' => 'Veronica is an experienced Human Resource Practitioner who holds a Bachelor of Arts Degree in Demography and Economics from the University of Zambia and a Master of Science Degree in Labour Relations and Human Resource from the University of Rhode Island, USA.',
            ],
            [
                'name' => 'Mulawo Mwaba',
                'position' => 'Director Legal',
                'photo' => 'Mulawo Mwaba.jpg',
                'bio' => 'Mulawo is a legal practitioner with over 10 years\' experience. He is a holder of a Bachelor of Laws degree from the University of Zambia and an advocate of the High Court for Zambia.',
            ],
            [
                'name' => 'Ireen Lungu Chipili',
                'position' => 'Head – Commercial',
                'photo' => 'Irene.jpg',
                'bio' => "Irene has a diverse portfolio in strategic communication embracing environmental conservation, Corporate Social Responsibility, and governance.\n\n"
                    .'She holds a Bachelor of Arts degree from the University of Zambia (UNZA), a Master of Science in Project Management and a Master of Public Relations.',
            ],
            [
                'name' => 'Mapande Mapande',
                'position' => 'Head ICT',
                'photo' => 'Mapande.jpg',
                'bio' => 'Mapande is an ICT professional with over 10 years\' experience. He holds a Master of Business Administration and a Bachelor\'s Degree in Information Technology from Northrise University.',
            ],
            [
                'name' => 'Khayalami Ngono',
                'position' => 'Head – Strategy & Business Development',
                'photo' => 'khayalami.jpg',
                'bio' => 'Khayalami is a seasoned Corporate Finance professional with over 14 years of experience. He holds a Bachelor of Arts degree from the University of Zambia.',
            ],
            [
                'name' => 'Boniface Locha',
                'position' => 'Head Procurement',
                'photo' => 'Boniface.jpg',
                'bio' => "Boniface is a Procurement Specialist with wide hands-on experience in major construction works, goods and equipment, consultancy services, running and service contracts, and strategic sourcing.\n\n"
                    .'He has experience in the banking and financial sector and in government and quasi-government institutions, having worked for the Zambia Public Procurement Agency (ZPPA), the Ministry of Tourism, the Zambia Revenue Authority and the National Savings and Credit Bank.',
            ],
        ];

        foreach ($board as $order => $member) {
            $this->createTeamMember($member, TeamGroup::Board, $order, 'images/boardmembers');
        }

        foreach ($management as $order => $member) {
            $this->createTeamMember($member, TeamGroup::Management, $order, 'images/managementteam');
        }
    }

    /**
     * @param  array{name: string, position: string, photo: string, bio: string}  $member
     */
    private function createTeamMember(array $member, TeamGroup $group, int $order, string $photoFolder): void
    {
        TeamMember::create([
            'name' => $member['name'],
            'position' => $member['position'],
            'group' => $group,
            'photo' => $this->copyPublicImage($photoFolder.'/'.$member['photo'], 'team', $member['name']),
            'bio' => $member['bio'],
            'sort_order' => $order,
            'is_active' => true,
        ]);
    }

    private function copyPublicImage(string $relativePublicPath, string $directory, string $label): string
    {
        $source = public_path($relativePublicPath);

        if (! is_file($source)) {
            throw new \RuntimeException("Missing team photo: {$relativePublicPath}");
        }

        $extension = pathinfo($source, PATHINFO_EXTENSION) ?: 'jpg';
        $path = $directory.'/'.Str::slug($label).'.'.$extension;
        Storage::disk('public')->put($path, file_get_contents($source));

        return $path;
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
