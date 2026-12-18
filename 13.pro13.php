<?php
    for ($a = 1; $a <= 5; $a++)
    {
        for ($c = 5; $c >= $a; $c--)
        {
            echo "&nbsp; &nbsp;";
        }
        for ($b = 1; $b <= $a; $b++)
        {
            echo "* &nbsp; &nbsp;";
        }
        echo "<br>";
    }
?>