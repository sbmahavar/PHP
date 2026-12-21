<?php
setcookie("user_id", "12345", time() + 3600, "/");
if (isset($_COOKIE["user_id"]))
{
    echo "User ID: " . $_COOKIE["user_id"];
}
else
{
    echo "User ID not set.";
}
?>
