<?php
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	header('Allow: POST');
	exit('Metode permintaan tidak diizinkan.');
}

require_admin();

destroy_admin_session();
header('Location: login.php');
exit;