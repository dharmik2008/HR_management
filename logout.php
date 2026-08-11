<?php
require_once __DIR__ . '/backend/bootstrap.php';

Session::destroy();

// Redirect to login page
redirect('index.php');