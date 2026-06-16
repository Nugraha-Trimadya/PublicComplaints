<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Responses;
use App\Models\User;
use App\Models\Comments;
use App\Helpers\RegionHelper;


class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'description',
        'type',
        'province',
        'regency',
        'subdistrict',
        'village',
        'voting',
        'viewers',
        'image',
        'statement'
    ];
    protected $casts = [
        'voting' => 'array',
    ];

    public function getImageAttribute($value)
    {
        return asset('storage/' . $value);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comments::class);
    }

    public function responses()
    {
        return $this->hasMany(Responses::class);
    }

    public function response()
    {
        return $this->hasOne(Responses::class, 'report_id');
    }

    /**
     * Get vote count for this report
     */
    public function getVoteCountAttribute()
    {
        $voting = $this->voting ?? [];
        return is_array($voting) ? count($voting) : 0;
    }
    
    /**
     * Accessor untuk province_name - konversi ID ke nama jika perlu
     */
    public function getProvinceNameAttribute()
    {
        // Jika province sudah berupa nama (bukan angka), return langsung
        if (!is_numeric($this->province)) {
            return $this->province;
        }
        
        // Jika berupa ID (angka), konversi ke nama
        return RegionHelper::getProvinceName($this->province);
    }
    
    /**
     * Accessor untuk regency_name - konversi ID ke nama jika perlu
     */
    public function getRegencyNameAttribute()
    {
        if (!is_numeric($this->regency)) {
            return $this->regency;
        }
        
        return RegionHelper::getRegencyName($this->province, $this->regency);
    }
    
    /**
     * Accessor untuk subdistrict_name - konversi ID ke nama jika perlu
     */
    public function getSubdistrictNameAttribute()
    {
        if (!is_numeric($this->subdistrict)) {
            return $this->subdistrict;
        }
        
        return RegionHelper::getSubdistrictName($this->regency, $this->subdistrict);
    }
    
    /**
     * Accessor untuk village_name - konversi ID ke nama jika perlu
     */
    public function getVillageNameAttribute()
    {
        if (!is_numeric($this->village)) {
            return $this->village;
        }
        
        return RegionHelper::getVillageName($this->subdistrict, $this->village);
    }
    
}
