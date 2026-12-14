<?php
// ─── KADIS — Bootstrap: load config, DB, helpers ────────────────────────────
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/helpers.php';

startSession();
