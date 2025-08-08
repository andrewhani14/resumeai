<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'subscription_type',
        'stripe_customer_id',
        'stripe_subscription_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Check if user has pro subscription
     */
    public function isPro(): bool
    {
        return $this->subscription_type === 'pro';
    }

    /**
     * Check if user can generate content (based on subscription limits)
     */
    public function canGenerate(): bool
    {
        if ($this->isPro()) {
            return true;
        }

        // For free users, check monthly limits
        $monthlyGenerations = $this->generations()
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return $monthlyGenerations < 6; // 3 resumes + 3 cover letters
    }

    /**
     * Get user's generations
     */
    public function generations()
    {
        return $this->hasMany(Generation::class);
    }
}
