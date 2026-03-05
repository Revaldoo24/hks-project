<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class ProductRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'subholding_id',
        'product_id',
        'product_name',
        'serial_number',
        'purchase_date',
        'purchase_store',
        'full_name',
        'email',
        'phone',
        'city',
        'notes',
        'locale',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    public function subholding(): BelongsTo
    {
        return $this->belongsTo(Subholding::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
