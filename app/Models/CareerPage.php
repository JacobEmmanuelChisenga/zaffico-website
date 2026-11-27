<?php

namespace App\Models;

use Database\Factories\CareerPageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'lead', 'intro', 'how_to_apply', 'contact_email'])]
class CareerPage extends Model
{
    /** @use HasFactory<CareerPageFactory> */
    use HasFactory;

    public const DEFAULT_SLUG = 'careers';

    public static function content(): self
    {
        return static::query()->firstOrCreate(
            ['slug' => self::DEFAULT_SLUG],
            [
                'lead' => 'Join the team growing Zambia’s industrial forestry and wood-processing sector.',
                'intro' => '<p>Zaffico Plc offers careers in plantations, nurseries, processing, logistics and corporate services across Zambia. We invest in training, safety and sustainable operations.</p>',
                'how_to_apply' => '<p>To apply for an advertised role, send your CV and a short cover letter by email. Include the job title in the subject line. Only shortlisted candidates will be contacted.</p>',
                'contact_email' => config('zaffico.contact.email'),
            ]
        );
    }
}
