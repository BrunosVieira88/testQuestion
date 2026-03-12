<?php

$input = trim("
7 6 4 2 1
1 2 7 8 9
9 7 6 2 1
1 3 2 4 5
8 6 4 4 1
1 3 6 7 9
");

$lines = explode("\n", $input);
$safe = 0;

foreach ($lines as $line) {
    $n = array_map('intval', preg_split('/\s+/', trim($line)));
    if (safe($n)) $safe++;
}

echo "Relatórios seguros: ".$safe.PHP_EOL;

function safe($n)
{
    $dir = null;

    for ($i = 0; $i < count($n)-1; $i++) {

        $d = $n[$i+1] - $n[$i];

        if ($d == 0) return false;
        if (abs($d) > 3) return false;

        if ($dir === null) {
            $dir = $d > 0 ? 1 : -1;
        }

        if ($dir == 1 && $d < 0) return false;
        if ($dir == -1 && $d > 0) return false;
    }

    return true;
}
