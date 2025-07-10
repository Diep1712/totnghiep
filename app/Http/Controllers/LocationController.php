<?php
namespace App\Http\Controllers;

use App\Models\{District, Ward};

class LocationController extends Controller
{
    /* /api/districts/{province} */
    public function districts($province_id)
    {
        return District::where('province_id', $province_id)
                       ->orderBy('name')
                       ->get(['district_id as id', 'name']);   // alias để JS nhận id
    }

    /* /api/wards/{district} */
    public function wards($district_id)
    {
        return Ward::where('district_id', $district_id)
                   ->orderBy('name')
                   ->get(['id', 'name']);
    }
}
