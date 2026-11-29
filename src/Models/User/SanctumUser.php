<?php

declare(strict_types=1);
/**
 * Playground
 */

namespace Playground\Models\User;

use Database\Factories\Playground\Models\User\SanctumUserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\Contracts\HasApiTokens as HasApiTokensContract;
use Laravel\Sanctum\HasApiTokens;
use Playground\Models\User;

/**
 * \Playground\Models\User\SanctumUser
 */
class SanctumUser extends User implements HasApiTokensContract
{
    use HasApiTokens;

    /** @use HasFactory<SanctumUserFactory> */
    use HasFactory;
}
