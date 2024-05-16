<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class UserAddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('frontend.dashboard.address.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $addresses = json_decode(Storage::get('vietnam-provinces.json'), true);
        return view('frontend.dashboard.address.create', compact('addresses')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function getDistricts(Request $request)
    {
        $provinceName = $request->province; 
        $addresses = json_decode(Storage::get('vietnam-provinces.json'), true);
        
        foreach ($addresses as $province) {
            if ($province['name'] === $provinceName) {
                $districts = array_map(function ($district) {
                    return $district['name'];
                }, $province['districts']);
    
                return response()->json($districts);
            }
        }
    
        return response()->json([]);
    }
    
    

    public function getWards(Request $request)
    {
        $province = $request->province;
        $district = $request->district;
        $addresses = json_decode(Storage::get('vietnam-provinces.json'), true);
    
        foreach ($addresses as $provinceData) {
            if ($provinceData['name'] === $province) {
                foreach ($provinceData['districts'] as $d) {
                    if ($d['name'] === $district) {
                        $wards = array_map(function($ward) {
                            return $ward['name'];
                        }, $d['wards']);
    
                        return response()->json($wards);
                    }
                }
            }
        }
    
        return response()->json([]);
    }
}
