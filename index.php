<?php
/**
 * Program az 1 millió alatti prímek és kerek prímek megszámolására.
 * A kerek prím olyan prím, amelynek minden számjegy-rotációja is prím.
 */

// Időmérés indítása
$start_time = microtime(true);

$limit = 1000000;

// 1. Eratoszthenész szitája algoritmus
// Létrehozunk egy tömböt, ahol minden index egy számot jelöl (0 és 1 nem prím)
$isPrime = array_fill(0, $limit, true);
$isPrime[0] = $isPrime[1] = false;

for ($p = 2; $p * $p < $limit; $p++) {
    if ($isPrime[$p]) {
        // Ha p prím, akkor minden többszöröse nem prím
        for ($i = $p * $p; $i < $limit; $i += $p) {
            $isPrime[$i] = false;
        }
    }
}

// 2. Számoljuk össze az összes prímet és keressük meg a kerek prímeket
$prime_count = 0;
$circular_prime_count = 0;

for ($n = 2; $n < $limit; $n++) {
    if ($isPrime[$n]) {
        $prime_count++;
        
        // Ellenőrizzük, hogy a prím "kerek-e"
        if (is_circular($n, $isPrime)) {
            $circular_prime_count++;
        }
    }
}

/**
 * Ellenőrzi, hogy egy adott szám kerek prím-e.
 * * @param int $n A vizsgálandó szám.
 * @param array $isPrime A prímeket tartalmazó logikai tömb.
 * @return bool Igaz, ha kerek prím.
 */
function is_circular($n, &$isPrime) {
    $s = (string)$n;
    $len = strlen($s);
    
    // Ha a szám többjegyű és tartalmaz páros számjegyet vagy 5-öst, 
    // akkor valamelyik forgatása biztosan osztható lesz 2-vel vagy 5-tel (kivéve a 2-t és az 5-öt).
    if ($len > 1) {
        if (preg_match('/[024568]/', $s)) {
            return false;
        }
    }

    // Számjegyek forgatása
    for ($i = 1; $i < $len; $i++) {
        // Levágjuk az első számjegyet és a végére rakjuk
        $s = substr($s, 1) . $s[0];
        $rotation = (int)$s;
        
        // Ha a forgatás nem prím, akkor az eredeti szám nem kerek prím
        if (!$isPrime[$rotation]) {
            return false;
        }
    }
    
    return true;
}

// Időmérés vége
$end_time = microtime(true);
$execution_time = $end_time - $start_time;

// Kimenet formázása
echo "Az 1.000.000 alatti prímek száma: " . $prime_count . "\n";
echo "Az 1.000.000 alatti kerek prímek száma: " . $circular_prime_count . "\n";
echo "Futási idő: " . $execution_time . " másodperc\n";