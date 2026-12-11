<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Club extends Model {

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'acronym',
        'slug',
        'description',
        'logo_path',
        'cover_image_path',
        'website',
        'social_links',
        'founded_at',
    ];

    protected function casts(): array {
        return [
            'social_links' => 'array',
            'founded_at' => 'date',
        ];
    }

    public function getRouteKeyName(): string {
        return 'slug';
    }

    public function users(): BelongsToMany {
        return $this->belongsToMany(User::class, 'memberships')
            ->using(Membership::class)
            ->withPivot(['join_at', 'status'])
            ->withTimestamps();
    }
}
