<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$auth->logout();

setFlash('success', 'You have been logged out.');
redirect('/index.php');