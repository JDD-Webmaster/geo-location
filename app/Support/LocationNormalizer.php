<?php

namespace App\Support;

/**
 * Normalizes messy human/LLM-supplied location strings into canonical keys.
 */
final class LocationNormalizer
{
    /** Common spelling variants and colloquial names for Nigerian states. */
    public const STATE_ALIASES = [
        'akwa-ibom' => 'akwa ibom',
        'akwaibom' => 'akwa ibom',
        'cross-river' => 'cross river',
        'crossriver' => 'cross river',
        'federal capital territory' => 'fct',
        'federal-capital-territory' => 'fct',
        'abuja' => 'fct',
        'fct abuja' => 'fct',
        'fct-abuja' => 'fct',
        'niger state' => 'niger',
        'lagos state' => 'lagos',
        'rivers state' => 'rivers',
        'kano state' => 'kano',
    ];

    public static function normalize(string $value): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[_\-]+/', ' ', $value) ?? $value;
        $value = preg_replace('/\s+/', ' ', $value) ?? $value;

        return trim($value);
    }

    public static function canonicalStateKey(string $value): string
    {
        $normalized = self::normalize($value);

        return self::STATE_ALIASES[$normalized] ?? $normalized;
    }
}
