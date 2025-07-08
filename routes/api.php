<?php

use App\Http\Middleware\AuthenticateWithBasicAuth;
use App\Http\Middleware\EnsureTenantIsValid;
use App\Http\Middleware\EnsureWhitelist;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;

require_once __DIR__ . '/api/dgii.php';
require_once __DIR__ . '/api/voxel.php';
require_once __DIR__ . '/api/external.php';
