<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * v1.1 / S-01: версия PHP в composer.json должна быть не ниже той, которую
 * требуют пакеты из composer.lock, иначе `composer install` падает на заявленной версии.
 */
class ReleaseConsistencyTest extends TestCase
{
    private function lowerBound(string $constraint): string
    {
        // из "^7.2 || ^8.0" берём наименьшую допустимую версию среди вариантов
        $min = null;
        foreach (preg_split('/\s*\|\|?\s*/', $constraint) as $alt) {
            if (preg_match('/(\d+\.\d+(?:\.\d+)?)/', $alt, $m)) {
                if ($min === null || version_compare($m[1], $min, '<')) {
                    $min = $m[1];
                }
            }
        }

        return $min ?? '0';
    }

    public function test_s01_composer_json_php_is_not_lower_than_lock_requirements(): void
    {
        $root = dirname(__DIR__, 2);
        $json = json_decode(file_get_contents($root.'/composer.json'), true);
        $lock = json_decode(file_get_contents($root.'/composer.lock'), true);

        $declared = $this->lowerBound($json['require']['php']);
        $needed = '0';
        $culprit = '';

        foreach ($lock['packages'] ?? [] as $package) {
            $required = $package['require']['php'] ?? null;
            if ($required !== null && version_compare($this->lowerBound($required), $needed, '>')) {
                $needed = $this->lowerBound($required);
                $culprit = $package['name'];
            }
        }

        $this->assertGreaterThanOrEqual(
            0,
            version_compare($declared, $needed),
            "composer.json заявляет PHP {$declared}, а {$culprit} из composer.lock требует PHP {$needed}"
        );
        $this->assertSame($json['require']['php'], $lock['platform']['php'], 'platform в composer.lock не совпадает с composer.json');
    }
}
