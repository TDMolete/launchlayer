<?php
require_once '../includes/config.php';
require_once '../includes/classes/Auth.php';

$auth = new Auth();
$auth->logout();

set_flash('success', 'You have been logged out.');
redirect('/index.php');