<?php

namespace Database\Factories;

use App\Models\Tenant\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * فکتوریِ «کاربرِ میزکار» — ساختِ دادهٔ آزمایشی در پایگاه‌دادهٔ مستأجر.
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    /** رمزِ مشترکِ نمونه‌ها. */
    protected static ?string $password;

    /**
     * حالتِ پیش‌فرضِ مدل.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mobile' => '09' . fake()->unique()->numerify('#########'),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => 'member',
            'status' => 'active',
            'remember_token' => Str::random(10),
        ];
    }

    /** کاربرِ مالکِ میزکار. */
    public function owner(): static
    {
        return $this->state(fn (array $attributes): array => ['role' => 'owner']);
    }

    /** کاربرِ حذف‌شده از میزکار. */
    public function removed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'removed',
            'removed_at' => now(),
        ]);
    }
}
