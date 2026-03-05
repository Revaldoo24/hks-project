<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class DealerInquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'subholding_id',
        'company_name',
        'contact_name',
        'email',
        'phone',
        'city',
        'message',
        'locale',
        'ip_address',
        'user_agent',
    ];

    public function subholding(): BelongsTo
    {
        return $this->belongsTo(Subholding::class);
    }
}
