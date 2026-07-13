<?php

setcookie(
"user_email",
"",
time()-3600
);

header("location:auth.php");

?>