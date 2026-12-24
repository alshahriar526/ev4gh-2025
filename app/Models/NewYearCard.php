<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewYearCard extends Model
{
    use HasFactory;

    public const DESIGNS = ['full', 'frame', 'postcard', 'side'];

    protected $fillable = [
        'slug',
        'year',
        'design',
        'name',
        'designation',
        'greeting',
        'image',
        'is_public',
        'downloads',
        'shares',
        'ip_hash',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    protected $hidden = ['ip_hash'];

    /** Share links use the slug, never the numeric id. */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /** "#EV4GH #HappyNewYear2027 / name / designation / greeting" - the text people paste into their post. */
    public function caption(): string
    {
        return trim(implode("\n", array_filter([
            '#EV4GH #HappyNewYear' . $this->year,
            $this->name,
            $this->designation,
            $this->greeting ? "\n" . $this->greeting : null,
        ])));
    }
}
