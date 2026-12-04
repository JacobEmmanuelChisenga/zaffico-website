<?php

namespace Database\Seeders;

use App\Enums\GalleryItemType;
use App\Enums\TeamGroup;
use App\Models\CsrInitiative;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\NewsPost;
use App\Models\Plantation;
use App\Models\TeamMember;
use App\Models\ValueAdditionSection;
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
    private const UPLOAD_DIRECTORIES = ['news', 'gallery', 'team', 'documents', 'csr'];

    public function run(): void
    {
        foreach (self::UPLOAD_DIRECTORIES as $directory) {
            Storage::disk('public')->deleteDirectory($directory);
        }

        $this->seedNews();
        $this->seedGallery();
        $this->seedTeam();
        $this->seedDocuments();
        $this->seedPlantations();
        $this->seedValueAddition();
        $this->seedCsr();
        $this->call(CareerSeeder::class);
        $this->call(SiteContentSeeder::class);
    }

    public function seedNews(): void
    {
        $posts = require __DIR__.'/data/zaffico_news_posts.php';

        $slugs = collect($posts)->pluck('slug');

        NewsPost::query()->whereNotIn('slug', $slugs)->delete();

        foreach ($posts as $post) {
            if (($post['cover_image'] ?? null) !== 'document' && blank($post['cover_image'] ?? null)) {
                $post['cover_image'] = $this->placeholderImage('news', $post['title']);
            }

            NewsPost::updateOrCreate(
                ['slug' => $post['slug']],
                collect($post)->except('slug')->merge([
                    'is_published' => true,
                ])->all(),
            );
        }
    }

    public function seedGallery(): void
    {
        $albums = require __DIR__.'/data/zaffico_gallery_albums.php';

        $slugs = collect($albums)->pluck('slug');

        GalleryAlbum::query()->whereNotIn('slug', $slugs)->delete();

        foreach ($albums as $albumData) {
            $items = $albumData['items'];
            unset($albumData['items']);

            $album = GalleryAlbum::updateOrCreate(
                ['slug' => $albumData['slug']],
                collect($albumData)->except('slug')->merge([
                    'is_published' => true,
                ])->all(),
            );

            foreach ($album->items as $item) {
                $item->delete();
            }

            foreach ($items as $order => $item) {
                $album->items()->create([
                    'type' => GalleryItemType::Image,
                    'image_path' => $item['image'],
                    'caption' => $item['caption'],
                    'sort_order' => $order + 1,
                ]);
            }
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

    public function seedDocuments(): void
    {
        $documents = require __DIR__.'/data/zaffico_documents.php';

        $titles = collect($documents)->pluck('title');

        Document::query()->whereNotIn('title', $titles)->delete();

        foreach ($documents as $document) {
            $record = Document::updateOrCreate(
                ['title' => $document['title']],
                collect($document)->except('title')->merge([
                    'is_published' => true,
                ])->all(),
            );

            $record->syncFileMetadata();
            $record->saveQuietly();
        }
    }

    private function seedPlantations(): void
    {
        $sort = 1;

        foreach (config('zaffico.plantations') as $title) {
            if ($title === 'Ndola Plantations') {
                Plantation::create([
                    'title' => 'Ndola Plantations',
                    'slug' => 'ndola-plantations',
                    'location' => 'Ndola and Luanshya, Copperbelt',
                    'excerpt' => 'ZAFFICO PLC’s largest plantation group, with a total net area of 17,577.82 hectares across 741 compartments.',
                    'body' => $this->ndolaPlantationsBody(),
                    'sort_order' => $sort++,
                    'is_published' => true,
                    'published_at' => now()->subDay(),
                ]);

                continue;
            }

            Plantation::create([
                'title' => $title,
                'location' => null,
                'excerpt' => "An overview of ZAFFICO’s {$title} plantation group.",
                'body' => "<p>Content for {$title} is being prepared for the website. Please check back soon for full details of this plantation group.</p>",
                'sort_order' => $sort++,
                'is_published' => true,
                'published_at' => now()->subDay(),
            ]);
        }
    }

    private function ndolaPlantationsBody(): string
    {
        return <<<'HTML'
<p>Ndola Plantations Group is one of the four oldest Copperbelt based ZAFFICO PLC Plantations Group. It is also ZAFFICO PLC’s largest plantation group with a total net area of <strong>17,577.82 hectares</strong> spread across <strong>741 compartments</strong>. The Group has 90% of its tree plantations in the city of Ndola while 10% is in Luanshya district.</p>
<p>Pine and Eucalyptus are the main exotic commercial tree species grown by Ndola Plantations Group. Pine covers a total net area of <strong>14,414.70 hectares</strong> equivalent to 82% of the total net area while Eucalyptus covers <strong>2,353.9 hectares</strong> representing 13% of the total area. Gmelina is also grown and covers a total net area of 99.4. A total of 709.8 hectares has been clear felled and will be replanted during the 2021 replanting season.</p>
<p>The majority of the stands under Ndola Plantations are young stands below the age of 15 years that account for 87.3% of the net area and covers a net area of 15,344 hectares. The clear felled compartments account for 4% of the net area equivalent to 710 hectares.</p>
<p>In quest to meet the strategic vision of replanting all clear felled areas Ndola Plantation Group has two nurseries which are Dola Hill and Mishishi Nurseries. The Dola Hill nursery has a total area of 2.6ha and it has a capacity of 3,500,000 seedlings while Mishishi nursery has a total area of 1.2ha and a capacity of 2,500,000 seedlings. Only the Dola Hill Nursery is operation at the moment as it has the capacity to raise the required seedlings to meet the replanting target for the Group.</p>
<h2>Current operations</h2>
<p>The station is currently undertaking manual and mechanical weeding, slashing, nursery operations, grading of firebreaks and fire control operations.</p>
<p>The Group creates over 3,000 direct and indirect jobs by contracting 266 small scale roundwood customers and one large scale roundwood customer who are involved in sawmilling and wood processing. The transport sector also benefits from the harvesting operations at Ndola plantations as roundwood customers contract transporters to ferry roundwood from the harvesting sites to sawmilling sites and from the sawmilling sites to various timber sales points. Roundwood and sawn timber from the Plantation is used at various stages of construction hence benefiting the sector. The carpentry and joinery is another sector benefiting as their raw material is processed from roundwood.</p>
HTML;
    }

    public function seedValueAddition(): void
    {
        $sections = [
            [
                'title' => 'Pole treatment',
                'slug' => 'pole-treatment',
                'image' => 'images/projects/poletreatement.png',
                'excerpt' => 'Kalulushi–Sabina Road plant, commissioned 9 February 2018.',
                'body' => <<<'HTML'
<p>In the quest to diversify its business in accordance with the Strategic Plan, ZAFFICO operates a Pole Treatment Plant situated on Kalulushi-Sabina Road, 3.5 kilometres from the Kitwe–Chingola junction. ZAFFICO’s Pole Treatment Plant was commissioned by the Republican President on <strong>9 February 2018</strong>.</p>
<p>The poles are treated using two preservatives, namely <strong>Tanalith (CCA)</strong> and <strong>Creosote</strong>. The main product line for the plant is transmission poles and any other poles which can be used for fencing and construction.</p>
<p>The plant is currently in full production with a capacity to treat between <strong>4,000 and 6,000 poles per month</strong>.</p>
HTML,
                'sort_order' => 1,
            ],
            [
                'title' => 'Wood preservation',
                'slug' => 'wood-preservation',
                'image' => 'images/projects/woodprservation.png',
                'excerpt' => 'Longer service life for poles and less pressure on natural forests.',
                'body' => <<<'HTML'
<p>Treating wood with the appropriate preservative increases its service life to approximately <strong>30 to 40 years</strong> on average. It also helps to conserve our trees against deforestation due to accelerated indiscriminate logging.</p>
<p>ZAFFICO is able to treat different sizes of poles to international standard as certified by the <strong>Zambia Bureau of Standards (ZABS)</strong>. The poles are derived from <strong>Eucalyptus grandis</strong> and <strong>Eucalyptus cloeziana</strong>.</p>
<p>The pole size ranges from 1.5m to 20m with the diameter range of 2cm to 5cm as minimum to 17.5cm–20cm as maximum. However, special orders that are customer tailored are considered.</p>
HTML,
                'sort_order' => 2,
            ],
            [
                'title' => 'Fencing poles',
                'slug' => 'fencing-poles',
                'image' => 'images/projects/fancingpoles.png',
                'body' => <<<'HTML'
<p>These pole sizes can be used for fencing and construction of farms, animal ranches, chicken runs and residences. These sizes range from <strong>1.5m to 4m</strong>. They can also be used for the construction of thatched houses such as chalets.</p>
<p>The diameter ranges are <strong>2cm–5cm</strong>, <strong>6cm–10cm</strong>, <strong>11cm–15cm</strong> and <strong>16cm–20cm</strong>.</p>
HTML,
                'sort_order' => 3,
            ],
            [
                'title' => 'Construction poles',
                'slug' => 'construction-poles',
                'image' => 'images/projects/constructionpoles.png',
                'body' => <<<'HTML'
<p>To support the construction industry in Zambia, ZAFFICO PLC produces poles ranging from <strong>5m to 8m</strong>. These can be used for the construction of chalets, bridges and other commercial structures like hotels.</p>
<p>However, fencing poles may also be used as trusses to hold the roof of sheds and shelters while the bigger sizes are used as standing pillars.</p>
HTML,
                'sort_order' => 4,
            ],
            [
                'title' => 'Transmission and utility poles',
                'slug' => 'transmission-utility-poles',
                'image' => 'images/projects/transmissionandutilitypoles.png',
                'excerpt' => '9m to 20m poles for power, telecom, rural electrification and mining.',
                'body' => <<<'HTML'
<p>This is another category of poles produced by ZAFFICO PLC which ranges from <strong>9m to 20m</strong>. A utility pole is a wooden pole used to support overhead power lines such as cable, fibre optic cable and related equipment among them transformers and street lights.</p>
<p>Utility poles carry electrical cables as a way to keep them insulated from the ground and out of the way of people and vehicles. The 16m to 20m poles are mostly used in the mines to increase the ground clearance for power lines for the huge machinery used. The diameters range from <strong>15cm to 23cm</strong>.</p>
<p>Currently, ZAFFICO’s major clients for transmission poles are:</p>
<ul>
<li>ZESCO</li>
<li>ZAMTEL</li>
<li>Rural Electrification Authority (REA)</li>
<li>Kansanshi Mine</li>
<li>Kalumbila Mine</li>
</ul>
HTML,
                'sort_order' => 5,
            ],
            [
                'title' => 'Sawn timber and wet mill',
                'slug' => 'sawn-timber',
                'image' => 'images/projects/sawmill.jpeg',
                'excerpt' => 'Processed timber from plantation roundwood, including the Kalulushi industrial wet mill.',
                'body' => <<<'HTML'
<p>ZAFFICO supplies quality <strong>sawn timber</strong> for construction, joinery and furniture manufacturing, processed from responsibly managed plantation-grown Eucalyptus and pine.</p>
<p>As part of its 2024–2028 value-addition and industrialisation plan, the Corporation established an <strong>industrial wet mill in Kalulushi (US$7 million)</strong>, operational since 2025, to move further from selling raw roundwood toward processed wood products.</p>
<p>The poles treated at the adjacent treatment plant and timber from the wet mill support Zambia’s construction, energy and agricultural sectors.</p>
HTML,
                'sort_order' => 6,
            ],
            [
                'title' => 'Strategic investments',
                'slug' => 'strategic-investments',
                'excerpt' => 'Capital projects that expand boards, processing lines and plantation feedstock.',
                'body' => <<<'HTML'
<p>ZAFFICO has invested approximately <strong>US$41 million</strong> in timber value addition since 2018 to shift from selling raw timber to manufacturing processed wood products.</p>
<h3>Key investments and projects</h3>
<ul>
<li><strong>Particleboard factory (US$30 million):</strong> Construction is underway, with about US$18 million committed to the contractor for design, production and installation. Commissioning is slated for <strong>2028</strong> to boost local manufacturing and reduce board imports.</li>
<li><strong>Treatment and processing lines (US$3 million–US$4 million):</strong> Advanced creosote pole and timber treatment, plus a curio line and kiln to serve construction and agroforestry demand.</li>
</ul>
<h3>Planned products and growth</h3>
<ul>
<li>Long-term plans include <strong>plywood</strong> and <strong>briquettes</strong>.</li>
<li>Plantation expansion targets aim to scale from roughly <strong>50,000–62,000 hectares</strong> toward <strong>100,000 hectares by 2028</strong>, supported by capital raising including a <strong>K1 billion rights issue</strong> at K2.53 per share (launched June 2026).</li>
</ul>
HTML,
                'sort_order' => 7,
            ],
        ];

        $slugs = collect($sections)->pluck('slug');

        ValueAdditionSection::query()->whereNotIn('slug', $slugs)->delete();

        foreach ($sections as $section) {
            ValueAdditionSection::updateOrCreate(
                ['slug' => $section['slug']],
                $section + [
                    'is_published' => true,
                    'published_at' => now()->subDay(),
                ],
            );
        }
    }

    public function seedCsr(): void
    {
        $initiatives = require __DIR__.'/data/zaffico_csr_initiatives.php';

        $slugs = collect($initiatives)->pluck('slug');

        CsrInitiative::query()->whereNotIn('slug', $slugs)->delete();

        foreach ($initiatives as $initiative) {
            $newsPostId = null;

            if ($slug = $initiative['news_post_slug'] ?? null) {
                $newsPostId = NewsPost::query()->where('slug', $slug)->value('id');
            }

            unset($initiative['news_post_slug']);

            CsrInitiative::updateOrCreate(
                ['slug' => $initiative['slug']],
                $initiative + [
                    'news_post_id' => $newsPostId,
                ],
            );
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
