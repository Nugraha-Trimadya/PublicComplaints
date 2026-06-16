<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Responses;

class Progress extends Model
{
    use HasFactory;
    
    protected $table = 'response_progress';
    
    protected $fillable = [
        'response_id', 
        'histories'
    ];

    protected $casts = [
        'histories' => 'array'
    ];

    public function response()
    {
        return $this->belongsTo(Responses::class);
    }
}
