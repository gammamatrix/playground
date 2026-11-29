<?php

declare(strict_types=1);
/**
 * Playground
 */

namespace Playground\Models\User;

use Database\Factories\Playground\Models\User\PassportUserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
use Playground\Models\User;

/**
 * \Playground\Models\User\PassportUser
 */
class PassportUser extends User implements OAuthenticatable
{
    use HasApiTokens;

    /** @use HasFactory<PassportUserFactory> */
    use HasFactory;
}
