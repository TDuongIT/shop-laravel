<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\UserAddress;
use Illuminate\Support\Facades\Auth;

class UserAddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $addresses = UserAddress::where('user_id', Auth::user()->id)->get();
        return view('frontend.dashboard.address.index', compact('addresses'));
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
        $request->validate([
            'name' => ['required', 'max:200'],
            'email' => ['required', 'max:200', 'email'],
            'phone' => ['required', 'max:200'],
            'province' => ['required', 'max:200'],
            'district' => ['required', 'max:200'],
            'ward' => ['required', 'max:200'],
            'note' => ['required'],
        ]);

        $address = new UserAddress();
        $address->user_id = Auth::user()->id;
        $address->name = $request->name;
        $address->email = $request->email;
        $address->phone = $request->phone;
        $address->province = $request->province;
        $address->district = $request->district;
        $address->ward = $request->ward;
        $address->note = $request->note;
        $address->save();

        toastr('Thêm thành công!', 'success', 'Success');

        return redirect()->route('user.address.index');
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
        $address = UserAddress::findOrFail($id);
        $addresses = json_decode(Storage::get('vietnam-provinces.json'), true);

        return view('frontend.dashboard.address.edit', compact(['address', 'addresses']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => ['required', 'max:200'],
            'email' => ['required', 'max:200', 'email'],
            'phone' => ['required', 'max:200'],
            'province' => ['required', 'max:200'],
            'district' => ['required', 'max:200'],
            'ward' => ['required', 'max:200'],
            'note' => ['required'],
        ]);

        $address = UserAddress::findOrFail($id);
        $address->user_id = Auth::user()->id;
        $address->name = $request->name;
        $address->email = $request->email;
        $address->phone = $request->phone;
        $address->province = $request->province;
        $address->district = $request->district;
        $address->ward = $request->ward;
        $address->note = $request->note;
        $address->save();

        toastr('Sửa thành công!', 'success', 'Success');

        return redirect()->route('user.address.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $address = UserAddress::findOrFail($id);
        $address->delete();

        return response(['status' => 'success', 'message' => 'Xóa thành công!']);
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
