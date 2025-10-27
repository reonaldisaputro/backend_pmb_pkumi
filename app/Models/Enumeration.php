<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $type_id
 * @property string $name
 * @property string|null $alt_name
 * @property string|null $description
 * @property string|null $code
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\EnumerationType $type
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration ofTypeCode(string $code)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration whereAltName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration whereTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Enumeration whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Enumeration extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_id',
        'name',
        'alt_name',
        'description',
        'code',
        'is_active',
    ];

    /**
     * Relasi ke EnumerationType
     * Banyak enumeration dimiliki oleh satu type (N:1)
     */
    public function type()
    {
        return $this->belongsTo(EnumerationType::class, 'type_id');
    }

    /**
     * Scope untuk mengambil enumerations berdasarkan code type (misal: 'ROLE', 'STAT')
     */
    public function scopeOfTypeCode($query, string $code)
    {
        return $query->whereHas('type', function ($q) use ($code) {
            $q->where('code', $code);
        });
    }

    /**
     * Scope untuk aktif saja
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
