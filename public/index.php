<?php

// Toutes les pages passent par ici : on démarre Laravel, puis il répond à la demande

use Illuminate\Http\Request;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
