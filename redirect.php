<?php

require_once __DIR__ . '/../../main.inc.php';

// Redirect to the external RH app (adjust URL if needed)
header("Location: http://localhost:5173/login", true, 302);

exit;