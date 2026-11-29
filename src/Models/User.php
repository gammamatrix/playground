<?php

declare(strict_types=1);
/**
 * Playground
 */

namespace Playground\Models;

use Database\Factories\Playground\Models\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * \Playground\Models\User
 *
 * @property string $id
 * @property ?scalar $created_by_id
 * @property ?scalar $modified_by_id
 * @property string $user_type
 * @property ?Carbon $created_at
 * @property ?Carbon $updated_at
 * @property ?Carbon $email_verified_at
 * @property ?Carbon $banned_at
 * @property ?Carbon $suspended_at
 * @property int $gids
 * @property int $po
 * @property int $pg
 * @property int $pw
 * @property int $status
 * @property int $rank
 * @property int $size
 * @property ?array<string, mixed> $matrix
 * @property ?int $x
 * @property ?int $y
 * @property ?int $z
 * @property ?float $r
 * @property ?float $theta
 * @property ?float $rho
 * @property ?float $phi
 * @property ?float $elevation
 * @property ?float $latitude
 * @property ?float $longitude
 * @property bool $active
 * @property bool $banned
 * @property bool $flagged
 * @property bool $internal
 * @property bool $locked
 * @property bool $problem
 * @property bool $retired
 * @property bool $suspended
 * @property bool $unknown
 * @property string $name
 * @property string $email
 * @property string $locale
 * @property string $phone
 * @property string $timezone
 * @property string $role
 * @property string $description
 * @property string $image
 * @property string $avatar
 * @property ?string[] $abilities
 * @property ?array<string, mixed> $accounts
 * @property ?array<string, mixed> $address
 * @property ?array<string, mixed> $assets
 * @property ?array<string, mixed> $contact
 * @property ?array<string, mixed> $meta
 * @property ?array<int, array<string, mixed>> $notes
 * @property ?array<string, mixed> $options
 * @property ?array<string, mixed> $registration
 * @property ?string[] $roles
 * @property ?array<string, mixed> $permissions
 * @property ?string[] $privileges
 * @property ?array<string, mixed> $ui
 *
 * NOTE: This model does not include all available Laravel and Playground
 *       features. Read more on the Playground Wiki.
 *
 * @link https://github.com/gammamatrix/playground/wiki
 */
class User extends Authenticatable implements Contracts\Abilities, Contracts\Admin, Contracts\Privileges, Contracts\Role, Contracts\WithMatrix, MustVerifyEmail
{
    use Concerns\Abilities;
    use Concerns\Admin;
    use Concerns\Privileges;
    use Concerns\Role;

    /** @use HasFactory<UserFactory> */
    use HasFactory;

    use HasUuids;
    use Notifiable;
    use Scopes\ScopeFilterColumns;
    use Scopes\ScopeFilterDates;
    use Scopes\ScopeFilterFlags;
    use Scopes\ScopeFilterIds;
    use Scopes\ScopeFilterTrash;
    use Scopes\ScopeSort;
    use SoftDeletes;

    protected $attributes = [
        'created_by_id' => null,
        'modified_by_id' => null,
        'user_type' => null,
        'created_at' => null,
        'updated_at' => null,
        'deleted_at' => null,
        'banned_at' => null,
        'suspended_at' => null,
        'gids' => 0,
        'po' => 0,
        'pg' => 0,
        'pw' => 0,
        'status' => 0,
        'rank' => 0,
        'size' => 0,
        'matrix' => null,
        'x' => null,
        'y' => null,
        'z' => null,
        'r' => null,
        'theta' => null,
        'rho' => null,
        'phi' => null,
        'elevation' => null,
        'latitude' => null,
        'longitude' => null,
        'active' => true,
        'banned' => false,
        'flagged' => false,
        'internal' => false,
        'locked' => false,
        'problem' => false,
        'suspended' => false,
        'unknown' => false,
        'name' => '',
        'email' => '',
        'password' => '',
        'phone' => null,
        'locale' => '',
        'timezone' => '',
        'label' => '',
        'title' => '',
        'byline' => '',
        'slug' => null,
        'url' => '',
        'description' => '',
        'introduction' => '',
        'content' => null,
        'summary' => null,
        'icon' => '',
        'image' => '',
        'avatar' => '',
        // JSON
        'ui' => null,
        // Abilities are shared with SPAs
        'abilities' => null,
        'accounts' => null,
        'address' => null,
        'assets' => null,
        'contact' => null,
        'meta' => null,
        'notes' => null,
        'options' => null,
        'registration' => null,
        'roles' => null,
        'permissions' => null,
        'privileges' => null,
        'sources' => null,
    ];

    protected $fillable = [
        'user_type',
        'resolved_at',
        'suspended_at',
        'abilities',
        'role',
        'roles',
        'permissions',
        'gids',
        'po',
        'pg',
        'pw',
        'status',
        'rank',
        'size',
        'matrix',
        'x',
        'y',
        'z',
        'r',
        'theta',
        'rho',
        'phi',
        'elevation',
        'latitude',
        'longitude',
        'active',
        'banned',
        'flagged',
        'internal',
        'locked',
        'problem',
        'suspended',
        'unknown',
        'name',
        'email',
        'address',
        'password',
        'phone',
        'locale',
        'timezone',
        'label',
        'title',
        'byline',
        'slug',
        'url',
        'description',
        'introduction',
        'content',
        'summary',
        'icon',
        'image',
        'avatar',
        'ui',
        'assets',
        'meta',
        'options',
        'sources',
    ];

    protected $hidden = [
        'banned_at',
        'suspended_at',
        'password',
        'remember_token',
        'banned',
        'flagged',
        'internal',
        'problem',
        'suspended',
        'unknown',
        'accounts',
        'address',
        'contact',
        'meta',
        'notes',
        'options',
        'registration',
        'roles',
        'permissions',
        'privileges',
        'sources',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'banned_at' => 'datetime',
            'suspended_at' => 'datetime',
            'gids' => 'integer',
            'po' => 'integer',
            'pg' => 'integer',
            'pw' => 'integer',
            'status' => 'integer',
            'rank' => 'integer',
            'size' => 'integer',
            // Matrix
            'matrix' => 'array',
            'x' => 'integer',
            'y' => 'integer',
            'z' => 'integer',
            'r' => 'float',
            'theta' => 'float',
            'rho' => 'float',
            'phi' => 'float',
            'elevation' => 'float',
            'latitude' => 'float',
            'longitude' => 'float',
            // Boolean
            'active' => 'boolean',
            'banned' => 'boolean',
            'flagged' => 'boolean',
            'internal' => 'boolean',
            'locked' => 'boolean',
            'problem' => 'boolean',
            'suspended' => 'boolean',
            'unknown' => 'boolean',
            // 'id' => 'uuid',
            'name' => 'string',
            'email' => 'string',
            'locale' => 'string',
            'phone' => 'encrypted',
            'timezone' => 'string',
            'role' => 'string',
            'description' => 'string',
            'image' => 'string',
            'avatar' => 'string',
            // json
            'abilities' => 'array',
            'accounts' => 'encrypted:array',
            'address' => 'encrypted:array',
            'assets' => 'array',
            'contact' => 'encrypted:array',
            'meta' => 'encrypted:array',
            'notes' => 'encrypted:array',
            'options' => 'encrypted:array',
            'registration' => 'encrypted:array',
            'roles' => 'array',
            'permissions' => 'array',
            'privileges' => 'array',
            'ui' => 'array',
        ];
    }

    /**
     * Disable auto-incrementing primary when using a UUID column.
     *
     * @var bool
     */
    public $incrementing = false;

    protected $perPage = 250;

    protected $table = 'users';

    /**
     * @return HasOne<User, $this>
     */
    public function creator(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'created_by_id');
    }

    /**
     * @return HasOne<User, $this>
     */
    public function modifier(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'modified_by_id');
    }
}
