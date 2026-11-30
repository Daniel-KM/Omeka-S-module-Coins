<?php declare(strict_types=1);

require dirname(__DIR__, 3) . '/modules/Common/tests/Bootstrap.php';

\CommonTest\Bootstrap::bootstrap(
    [
        'Common',
        'Coins',
        // Optional: registered globally via STI on resource, so its table must
        // exist for resource value queries (linked resources).
        '?DigitalObject',
        // Optional: the core item browse view calls the contactUsSelector view
        // helper; install ContactUs in test so the helper is registered.
        '?ContactUs',
    ],
    'CoinsTest',
    __DIR__ . '/CoinsTest'
);
