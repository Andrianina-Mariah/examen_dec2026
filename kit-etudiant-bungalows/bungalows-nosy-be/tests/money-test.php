<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Money;

assert_options(ASSERT_ACTIVE, 1);
assert_options(ASSERT_EXCEPTION, 1);

assert(Money::arrondir(5, 1, 2) === 3);
assert(Money::arrondir(4, 1, 2) === 2);
assert(Money::arrondir(180_000, 120, 100) === 216_000);
assert(Money::arrondir(180_000, 150, 100) === 270_000);

assert(Money::pourcentageAuMilleSuperieur(612_000, 30) === 184_000);
assert(Money::pourcentageAuMilleSuperieur(2_340_000, 30) === 702_000);
assert(Money::pourcentageAuMilleSuperieur(1, 1) === 1_000);

try {
    Money::arrondir(1, 1, 0);
    assert(false, 'Un diviseur nul doit être refusé.');
} catch (InvalidArgumentException) {
    // Résultat attendu.
}

echo "Money : OK\n";
