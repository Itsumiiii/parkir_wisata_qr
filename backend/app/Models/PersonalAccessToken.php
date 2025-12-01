<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

class PersonalAccessToken extends SanctumPersonalAccessToken
{
    // Extending the default Sanctum PersonalAccessToken model
    // This is optional and only needed if you want to customize the token behavior
}