<?php
echo "Versija 2";
echo "Skaiciotuvas";
echo "Nauja šaka";
$a = 10;
$b = 5;
$veiksmas = 1; // 1 - sudetis, 2 - atimtis, 3 - daugyba, 4 - dalyba

if ($veiksmas == 1) {
    $rezultatas = $a + $b;
    echo "Sudetis: $rezultatas";
} elseif ($veiksmas == 2) {
    $rezultatas = $a - $b;
    echo "Atimtis: $rezultatas";
} elseif ($veiksmas == 3) {
    $rezultatas = $a * $b;
    echo "Daugyba: $rezultatas";
} elseif ($veiksmas == 4) {
    $rezultatas = $a / $b;
    echo "Dalyba: $rezultatas";
}


?>