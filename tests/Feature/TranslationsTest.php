<?php

it('ships complete translations for at least twenty locales', function (): void {
    $root = dirname(__DIR__, 2) . '/resources/lang';
    $files = glob($root . '/*/messages.php') ?: [];
    $locales = array_map(static fn (string $file): string => basename(dirname($file)), $files);

    expect(count($locales))->toBeGreaterThanOrEqual(20);

    foreach (['en', 'zh_HK', 'zh_CN', 'zh_TW'] as $locale) {
        expect($locales)->toContain($locale);
    }

    $reference = array_keys(require $root . '/en/messages.php');
    sort($reference);

    foreach ($files as $file) {
        $locale = basename(dirname($file));
        $messages = require $file;
        $keys = array_keys($messages);
        sort($keys);

        $this->assertSame($reference, $keys, "Locale [{$locale}] has missing or extra message keys.");
        $this->assertNotContains(
            '',
            array_map(static fn (mixed $value): string => is_string($value) ? trim($value) : '', $messages),
            "Locale [{$locale}] has an empty message.",
        );
    }
});
