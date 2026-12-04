<?php

use App\Enums\DocumentCategory;

/**
 * Documents sourced from zaffico.co.zm (November 2026 import).
 *
 * @return list<array<string, mixed>>
 */
return [
    [
        'title' => 'Strategic Plan 2024 to 2028',
        'category' => DocumentCategory::Brochure,
        'file_path' => 'documents/strategic-plan-2024-2028.pdf',
        'published_at' => '2024-08-27',
    ],
    [
        'title' => 'Notice of Extraordinary General Meeting (November 2025)',
        'category' => DocumentCategory::Other,
        'file_path' => 'documents/notice-of-egm-2025.pdf',
        'published_at' => '2025-11-20',
    ],
    [
        'title' => 'Notice of Annual General Meeting 2025',
        'category' => DocumentCategory::Other,
        'file_path' => 'https://bit.ly/424FrZm',
        'published_at' => '2025-03-13',
    ],
    [
        'title' => 'Annual General Meeting 2025 — Abridged Statement',
        'category' => DocumentCategory::AnnualReport,
        'file_path' => 'https://bit.ly/3FpmQOZ',
        'published_at' => '2025-03-13',
    ],
    [
        'title' => 'Annual General Meeting 2025 — Trading Statement',
        'category' => DocumentCategory::FinancialStatement,
        'file_path' => 'https://bit.ly/421xy70',
        'published_at' => '2025-03-13',
    ],
];
