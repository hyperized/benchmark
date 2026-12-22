<?php

declare(strict_types=1);

return (new PhpCsFixer\Config())
    ->setRules([
        '@PER-CS2.0' => true,
        'strict_param' => true,
        'declare_strict_types' => true,
    ])
    // php-cs-fixer 3.95 supports PHP syntax up to 8.5 and refuses to run on 8.6 otherwise.
    ->setUnsupportedPhpVersionAllowed(true)
    ->setFinder(
        PhpCsFixer\Finder::create()->in(__DIR__ . '/src')
    );
