//Write a program of if-else-if loop
<?php
    $age = -5;
    if ($age >= 18 && $age < 100)
    {
        echo "you are old voter";
    }
    else if ($age < 25)
    {
        echo "you are young voter";
    }
    else if ($age < 0)
    {
        echo "wrong input";
    }
    else
    {
        echo "you can't vote";
    }
?>