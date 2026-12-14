<?php
/**
 * Αποσύνδεση (logout)
 *
 * @package MunicipalLibrary
 */
require_once __DIR__ . '/includes/config.php';

logout_user();

session_start();
set_flash('success', 'Αποσυνδεθήκατε.');

redirect('index.php');
