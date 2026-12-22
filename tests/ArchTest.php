<?php

arch()->preset()->php();

arch()->preset()->security();

arch('it will not use dd(), ddd(), env(), or exit()')
    ->expect(['dd', 'ddd', 'env', 'exit'])
    ->each->not->toBeUsed();

arch('the package does not depend on its tests')
    ->expect('Novius\LaravelLinkable')
    ->not->toUse('Novius\LaravelLinkable\Tests');
