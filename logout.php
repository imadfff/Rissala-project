<?php
require_once __DIR__ . '/php/helpers.php';
session_destroy();
header('Location: index.php');
exit;
