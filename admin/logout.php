<?php
require_once('../functions/auth_functions.php');
auth_checkSession();
if (!empty($_SESSION['admin'])) {
    auth_logout();
    exit();
}
