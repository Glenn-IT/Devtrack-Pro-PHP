<?php
// logout.php
session_start();
session_destroy();
header('Location: /Devtrack-Pro-PHP/login.php');
exit;
