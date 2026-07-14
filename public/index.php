<?php
// Mulai session
session_start();

// Autoloading sederhana (nanti bisa dikembangkan)
require_once '../config/config.php';
require_once '../core/Router.php';
require_once '../core/Controller.php';
require_once '../core/Model.php';
require_once '../config/Database.php';

// Inisialisasi Router
$router = new Router();