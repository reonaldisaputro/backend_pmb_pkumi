<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $code
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Enumeration> $enumerations
 * @property-read int|null $enumerations_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EnumerationType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EnumerationType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EnumerationType query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EnumerationType whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EnumerationType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EnumerationType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EnumerationType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|EnumerationType whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class EnumerationType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
    ];

    /**
     * Relasi ke Enumeration
     * Satu tipe memiliki banyak enumeration (1:N)
     */
    public function enumerations()
    {
        return $this->hasMany(Enumeration::class, 'type_id');
    }
}
