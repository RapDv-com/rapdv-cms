<?php

declare(strict_types=1);

namespace App\Entities;

use Illuminate\Database\Eloquent\Relations\HasMany;
use RapDv\Database\RapDvBaseEntity;

/**
 * @property string $id
 * @property string|null $key
 * @property string|null $title HTML
 * @property string|null $description HTML
 * @property string|null $content HTML
 * @property \Illuminate\Support\Carbon|null $publishedDate
 */
class Post extends RapDvBaseEntity {
  protected $table = "posts";
  protected $casts = ["publishedDate" => "datetime"];

  public function comments(): HasMany {
    return $this->hasMany(Comment::class, "postId");
  }

  public static function findByKey(?string $key): ?self {
    return $key !== null ? self::query()->where("key", $key)->first() : null;
  }
}
