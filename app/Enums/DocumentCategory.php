<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum DocumentCategory: string implements HasLabel
{
    case AnnualReport = 'annual_report';
    case FinancialStatement = 'financial_statement';
    case Policy = 'policy';
    case Brochure = 'brochure';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::AnnualReport => 'Annual Report',
            self::FinancialStatement => 'Financial statement',
            self::Policy => 'Policy',
            self::Brochure => 'Brochure',
            self::Other => 'Shareholder notice',
        };
    }
}
