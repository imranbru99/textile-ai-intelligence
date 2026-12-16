<?php

it('keeps English and Bangla labels aligned', function () {
    $english = require __DIR__.'/../../lang/en/ui.php';
    $bangla = require __DIR__.'/../../lang/bn/ui.php';
    expect(array_keys($english))->toEqualCanonicalizing(array_keys($bangla));
    foreach ($bangla as $label) {
        expect($label)->not->toBeEmpty();
    }
});
