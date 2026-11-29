<?php

declare(strict_types=1);

namespace Database\Factories\Playground\Models\User;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Playground\Models\User\PassportUser;

/**
 * \Database\Factories\Playground\Models\User\PassportUserFactory
 *
 * @extends Factory<PassportUser>
 */
class PassportUserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<PassportUser>
     */
    protected $model = PassportUser::class;

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password = null;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        if (empty(static::$password)) {
            $password = config('auth.testing.password');
            $test_password_hashed = config('auth.testing.hashed');

            if (empty($password) || ! is_string($password)) {
                $password = md5(Carbon::now()->format('c'));
                $test_password_hashed = false;
            }

            if (! $test_password_hashed) {
                $password = Hash::make($password);
            }

            static::$password = $password;
        }

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user has the admin role.
     *
     * @return Factory<PassportUser>
     */
    public function admin(): Factory
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    /**
     * Indicate that the user has the guest role.
     *
     * @return Factory<PassportUser>
     */
    public function guest(): Factory
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'guest',
        ]);
    }

    /**
     * Indicate that the user has the manager role.
     *
     * @return Factory<PassportUser>
     */
    public function manager(): Factory
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'manager',
        ]);
    }

    /**
     * Indicate that the user has the root role.
     *
     * @return Factory<PassportUser>
     */
    public function root(): Factory
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'root',
        ]);
    }

    /**
     * Indicate that the user has the wheel role.
     *
     * @return Factory<PassportUser>
     */
    public function wheel(): Factory
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'wheel',
        ]);
    }
}
