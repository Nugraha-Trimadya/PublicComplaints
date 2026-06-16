<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\ResponsesProgress;
use App\Models\Report;

class Responses extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'staff_id',
        'response_status',
        'reject_message'
    ];

    public function reports()
    {
        return $this->belongsTo(Report::class , 'report_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function progress()
    {
        return $this->hasOne(Progress::class, 'response_id');
    }
}
