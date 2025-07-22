<?php
require_once('../functions/auth_functions.php');
start_session();

if (!empty($_SESSION['admin'])) {
    auth_logout();
} else {
    header('Location: login.php');
    exit();
}