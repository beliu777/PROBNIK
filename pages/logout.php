<?php
require __DIR__ . '/../helpers/db.php';
session_destroy();
header('Location: ./login.php');
exit;