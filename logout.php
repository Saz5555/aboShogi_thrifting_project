<?php
session_start();
session_destroy();
header("Location: loginNew.php");
exit();
?>