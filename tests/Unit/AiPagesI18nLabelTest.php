<?php

declare(strict_types=1);

use function Safe\file_get_contents;
use function Safe\preg_match;

/*
 * Le azioni delle pagine AI Completion e FineTuning non hanno etichette
 * hardcoded: il testo viene dai file di lingua del modulo (it/en), come
 * gia' avviene per campi e notifiche di FineTuning. Census 2026-12-26:
 * 95 frasi hardcoded nei metodi UI Filament di Modules app, AI 3 -> 0.
 */

/**
 * @param  array<array-key, mixed>  $lang
 */
function aiLangLabel(array $lang, string ...$path): string
{
    $node = $lang;
    foreach ($path as $key) {
        if (! is_array($node) || ! array_key_exists($key, $node)) {
            return '';
        }
        $node = $node[$key];
    }

    return is_string($node) ? $node : '';
}

it('traduce le etichette delle azioni Completion e FineTuning in it ed en', function (): void {
    foreach (['it', 'en'] as $locale) {
        $completion = require __DIR__.'/../../lang/'.$locale.'/completion.php';
        expect(is_array($completion))->toBeTrue();
        /** @var array<array-key, mixed> $completion */
        expect(aiLangLabel($completion, 'actions', 'completion', 'label'))->not->toBe('')
            ->and(aiLangLabel($completion, 'actions', 'sentiment', 'label'))->not->toBe('');

        $fineTuning = require __DIR__.'/../../lang/'.$locale.'/fine_tuning.php';
        expect(is_array($fineTuning))->toBeTrue();
        /** @var array<array-key, mixed> $fineTuning */
        expect(aiLangLabel($fineTuning, 'action_label'))->not->toBe('');
    }
});

it('non lascia etichette hardcoded nelle pagine Completion e FineTuning', function (): void {
    foreach (['Completion', 'FineTuning'] as $page) {
        $source = file_get_contents(__DIR__.'/../../app/Filament/Pages/'.$page.'.php');
        expect(preg_match("/->label\('[A-Z][A-Za-z]+ /", $source))->toBe(0);
    }
});
