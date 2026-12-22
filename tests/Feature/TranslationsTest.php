<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

/**
 * The translations of the package, by locale: the locales and their files are discovered.
 *
 * @return array<string, array<string, mixed>> Keys as used in the code, such as `messages.file`
 */
function packageTranslations(): array
{
    $translations = [];

    foreach (File::directories(dirname(__DIR__, 2).'/lang') as $directory) {
        $translations[basename($directory)] = collect(File::allFiles($directory))
            ->mapWithKeys(fn (SplFileInfo $file) => Arr::dot(
                require $file->getPathname(),
                $file->getBasename('.php').'.',
            ))
            ->all();
    }

    return $translations;
}

/**
 * @return array<int, string>
 */
function placeholders(string $translation): array
{
    preg_match_all('/:([a-z][a-z_]*)/i', $translation, $matches);

    return collect($matches[1])->map(fn (string $name) => strtolower($name))->unique()->sort()->values()->all();
}

it('has the same translations in every locale', function () {
    $translations = packageTranslations();
    $keys = array_keys(Arr::first($translations));

    expect($translations)->toHaveKeys(['en', 'fr'])
        ->and($keys)->not->toBeEmpty();

    foreach ($translations as $locale => $messages) {
        expect(array_keys($messages))->toEqualCanonicalizing($keys, "Keys of the locale $locale");
    }
});

it('has no empty translation', function () {
    foreach (packageTranslations() as $locale => $messages) {
        expect(array_keys(array_filter($messages, blank(...))))->toBe([], "Empty translations of the locale $locale");
    }
});

it('has the same placeholders in every locale', function () {
    $translations = packageTranslations();
    $expected = array_map(placeholders(...), Arr::first($translations));
    ksort($expected);

    foreach ($translations as $locale => $messages) {
        $actual = array_map(placeholders(...), $messages);
        ksort($actual);

        expect($actual)->toBe($expected, "Placeholders of the locale $locale");
    }
});

it('declares every translation used by the package', function () {
    $root = dirname(__DIR__, 2);
    $used = collect([...File::allFiles("$root/src"), ...File::allFiles("$root/resources/views")])
        ->flatMap(function (SplFileInfo $file) {
            preg_match_all('/[\'"]laravel-linkable::([\w.-]+)[\'"]/', File::get($file->getPathname()), $matches);

            return $matches[1];
        })
        // The views have the same namespace as the translations
        ->reject(fn (string $key) => view()->exists("laravel-linkable::$key"))
        ->unique()
        ->values()
        ->all();

    expect($used)->not->toBeEmpty();

    foreach (packageTranslations() as $locale => $messages) {
        expect(array_values(array_diff($used, array_keys($messages))))->toBe([], "Missing translations of the locale $locale");
    }
});
