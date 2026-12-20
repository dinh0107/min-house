<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'ip_address',
    'latitude',
    'longitude',
    'accuracy',
    'address',
    'page_url',
    'user_agent',
])]
class VisitorLocation extends Model
{
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'accuracy' => 'integer',
        ];
    }

    public function mapsUrl(): string
    {
        return sprintf('https://www.google.com/maps?q=%s,%s', $this->latitude, $this->longitude);
    }
}
