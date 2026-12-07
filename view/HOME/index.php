<?php

require_once __DIR__ . "/../../config/auth.php";
require_login("../../login.php");
header("Location: ../../index.php");
exit;

?>