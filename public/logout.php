<?php
require_once '../config/session_check.php';
session_destroy();
header('Location: index.php');
exit;
