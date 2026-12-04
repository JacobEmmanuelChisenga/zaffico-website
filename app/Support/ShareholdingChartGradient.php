<?php

namespace App\Support;

class ShareholdingChartGradient
{
    public const SEGMENT_GAP_PERCENT = 0.45;

    public const TRACK_COLOR = '#e7e5e4';

    /**
     * @param  list<array{color: string, percent: int|float}>  $holdings
     */
    public static function conic(array $holdings, float $filledPercent = 100): string
    {
        $stops = [];
        $cursor = 0.0;
        $gap = self::SEGMENT_GAP_PERCENT;

        foreach ($holdings as $index => $holding) {
            $segmentStart = $cursor;
            $segmentEnd = $cursor + (float) $holding['percent'];

            if ($filledPercent <= $segmentStart) {
                break;
            }

            $paintEnd = min($segmentEnd, $filledPercent);

            if ($paintEnd > $segmentStart) {
                $innerStart = $segmentStart + ($index === 0 ? 0 : $gap / 2);
                $innerEnd = $paintEnd - (($paintEnd >= $segmentEnd && $index < count($holdings) - 1) ? $gap / 2 : 0);

                if ($innerEnd > $innerStart) {
                    $stops[] = $holding['color'].' '.$innerStart.'% '.$innerEnd.'%';
                }
            }

            if ($filledPercent >= $segmentEnd && $index < count($holdings) - 1) {
                $stops[] = '#ffffff '.max($segmentEnd - $gap, $segmentStart).'% '.$segmentEnd.'%';
            }

            $cursor = $segmentEnd;
        }

        if ($filledPercent < 100) {
            $stops[] = self::TRACK_COLOR.' '.max($filledPercent, 0).'% 100%';
        }

        return 'conic-gradient(from -90deg, '.implode(', ', $stops).')';
    }
}