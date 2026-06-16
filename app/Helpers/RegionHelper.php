<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class RegionHelper
{
    /**
     * Get province name from ID
     */
    public static function getProvinceName($id)
    {
        if (!is_numeric($id)) {
            return $id; // Sudah berupa nama
        }

        return Cache::remember("province_{$id}", 86400, function () use ($id) {
            try {
                $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
                if ($response->successful()) {
                    $provinces = $response->json();
                    foreach ($provinces as $province) {
                        if ($province['id'] == $id) {
                            return $province['name'];
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::error("Failed to fetch province name: " . $e->getMessage());
            }
            return $id; // Return ID if failed
        });
    }

    /**
     * Get regency name from ID
     */
    public static function getRegencyName($provinceId, $regencyId)
    {
        if (!is_numeric($regencyId)) {
            return $regencyId; // Sudah berupa nama
        }

        return Cache::remember("regency_{$regencyId}", 86400, function () use ($provinceId, $regencyId) {
            try {
                $response = Http::get("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$provinceId}.json");
                if ($response->successful()) {
                    $regencies = $response->json();
                    foreach ($regencies as $regency) {
                        if ($regency['id'] == $regencyId) {
                            return $regency['name'];
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::error("Failed to fetch regency name: " . $e->getMessage());
            }
            return $regencyId;
        });
    }

    /**
     * Get subdistrict name from ID
     */
    public static function getSubdistrictName($regencyId, $subdistrictId)
    {
        if (!is_numeric($subdistrictId)) {
            return $subdistrictId; // Sudah berupa nama
        }

        return Cache::remember("subdistrict_{$subdistrictId}", 86400, function () use ($regencyId, $subdistrictId) {
            try {
                $response = Http::get("https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$regencyId}.json");
                if ($response->successful()) {
                    $subdistricts = $response->json();
                    foreach ($subdistricts as $subdistrict) {
                        if ($subdistrict['id'] == $subdistrictId) {
                            return $subdistrict['name'];
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::error("Failed to fetch subdistrict name: " . $e->getMessage());
            }
            return $subdistrictId;
        });
    }

    /**
     * Get village name from ID
     */
    public static function getVillageName($subdistrictId, $villageId)
    {
        if (!is_numeric($villageId)) {
            return $villageId; // Sudah berupa nama
        }

        return Cache::remember("village_{$villageId}", 86400, function () use ($subdistrictId, $villageId) {
            try {
                $response = Http::get("https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$subdistrictId}.json");
                if ($response->successful()) {
                    $villages = $response->json();
                    foreach ($villages as $village) {
                        if ($village['id'] == $villageId) {
                            return $village['name'];
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::error("Failed to fetch village name: " . $e->getMessage());
            }
            return $villageId;
        });
    }
}
