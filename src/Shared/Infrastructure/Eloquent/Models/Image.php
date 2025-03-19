<?php

namespace Src\Shared\Infrastructure\Eloquent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Src\Shared\Infrastructure\Eloquent\Casts\ImageFile;

class Image extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'extension',
        'file',
        'path',
    ];
    protected $casts = [
        'file' => ImageFile::class
    ];
    public function imageable()
    {
        return $this->morphTo();
    }
}
