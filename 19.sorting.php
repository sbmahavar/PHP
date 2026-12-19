// Write a program for sorting

<?php
$a = array(11, 2, 33, 1, 4);
echo "<br> Before sorting : <br>";
print_r($a);

for ($i = 0; $i < 5; $i++)
{
    for ($j = $i + 1; $j < 5; $j++)
    {
        if ($a[$i] > $a[$j])
        {
            $c = $a[$i];
            $a[$i] = $a[$j];
            $a[$j] = $c;
        }
    }
}

echo "<br> After sorting : <br>";
print_r($a);
?>
