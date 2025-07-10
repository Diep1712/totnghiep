<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\BoardingHouse;
use App\Models\District;
use App\Models\Province;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BoardingHouseController extends Controller
{
    public function index()
    {
        $houses = BoardingHouse::with([
            'user:id,first_name',
            'images:id,imageable_id,image_url',
            'address.ward:id,name',
            'address.district:district_id,name',
        ])->latest('updated_at')->get();

        return view('boarding_houses.index', compact('houses'));
    }

    public function create()
    {
        $provinces = Province::orderBy('name')->get(['province_id', 'name']);
        return view('boarding_houses.create', compact('provinces'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'electricity_price' => 'required|integer|min:0',
            'water_price'       => 'required|integer|min:0',
            'other_price'       => 'nullable|integer|min:0',
            'province_id'       => 'required|exists:provinces,province_id',
            'district_id'       => 'required|exists:districts,district_id',
            'wards_id'          => 'required|exists:wards,id',
            'house_number'      => 'required|string|max:255',
            'street_name'       => 'required|string|max:255',
            'full_address'      => 'nullable|string|max:255',
            'min_area'          => 'required|integer|min:0',
            'max_area'          => 'required|integer|min:0|gte:min_area',
            'min_rent'          => 'required|integer|min:0',
            'max_rent'          => 'required|integer|min:0|gte:min_rent',
            'images'            => 'nullable|array|max:10',
            'images.*'          => 'file|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        $validator->after(function ($v) use ($request) {
            if (!District::where('district_id', $request->district_id)->where('province_id', $request->province_id)->exists()) {
                $v->errors()->add('district_id', 'District not in province.');
            }
            if (!Ward::where('id', $request->wards_id)->where('district_id', $request->district_id)->exists()) {
                $v->errors()->add('wards_id', 'Ward not in district.');
            }
        });

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        DB::transaction(function () use ($request) {
            $address = Address::create([
                'house_number' => $request->house_number,
                'street_name'  => $request->street_name,
                'full_address' => $request->full_address,
                'province_id'  => $request->province_id,
                'district_id'  => $request->district_id,
                'wards_id'     => $request->wards_id,
                'status'       => 1,
            ]);

            $house = BoardingHouse::create([
                'address_id'        => $address->id,
                'user_id'           => Auth::id(),
                'name'              => $request->name,
                'description'       => $request->description,
                'electricity_price' => $request->electricity_price,
                'water_price'       => $request->water_price,
                'other_price'       => $request->other_price ?? 0,
                'min_area'          => $request->min_area,
                'max_area'          => $request->max_area,
                'min_rent'          => $request->min_rent,
                'max_rent'          => $request->max_rent,
                'status'            => 1,
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $house->images()->create([
                        'image_url' => $file->store('boarding_houses', 'public'),
                        'status'    => 1,
                    ]);
                }
            }
        });

        return redirect()->route('boarding-houses.create')->with('success', 'Đã thêm nhà trọ.');
    }

    public function edit(BoardingHouse $house)
    {
        $provinces = Province::orderBy('name')->get(['province_id', 'name']);
        $districts = District::where('province_id', $house->address->province_id)->orderBy('name')->get(['district_id', 'name']);
        $wards     = Ward::where('district_id', $house->address->district_id)->orderBy('name')->get(['id', 'name']);

   return view('boarding_houses.edit', [
        'house'      => $house->load(['images','address.ward','address.district']),
        'provinces'  => $provinces,
        'districts'  => $districts,
        'wards'      => $wards,
    ]);
    }

    public function update(Request $req, BoardingHouse $house)
    {
        $rules = [
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'electricity_price' => 'required|integer|min:0',
            'water_price'       => 'required|integer|min:0',
            'other_price'       => 'nullable|integer|min:0',
            'province_id'       => 'required|exists:provinces,province_id',
            'district_id'       => 'required|exists:districts,district_id',
            'wards_id'          => 'required|exists:wards,id',
            'house_number'      => 'required|string|max:255',
            'street_name'       => 'required|string|max:255',
            'full_address'      => 'nullable|string|max:255',
            'min_area'          => 'required|integer|min:0',
            'max_area'          => 'required|integer|min:0|gte:min_area',
            'min_rent'          => 'required|integer|min:0',
            'max_rent'          => 'required|integer|min:0|gte:min_rent',
            'images'            => 'nullable|array|max:10',
            'images.*'          => 'file|mimes:jpg,jpeg,png,webp|max:2048',
        ];

        $req->validate($rules);

        DB::transaction(function () use ($req, $house) {
            $house->address->update([
                'house_number' => $req->house_number,
                'street_name'  => $req->street_name,
                'full_address' => $req->full_address,
                'province_id'  => $req->province_id,
                'district_id'  => $req->district_id,
                'wards_id'     => $req->wards_id,
            ]);

            $house->update([
                'name'              => $req->name,
                'description'       => $req->description,
                'electricity_price' => $req->electricity_price,
                'water_price'       => $req->water_price,
                'other_price'       => $req->other_price ?? 0,
                'min_area'          => $req->min_area,
                'max_area'          => $req->max_area,
                'min_rent'          => $req->min_rent,
                'max_rent'          => $req->max_rent,
            ]);

            if ($req->hasFile('images')) {
                foreach ($house->images as $img) {
                    Storage::disk('public')->delete($img->image_url);
                    $img->delete();
                }
                foreach ($req->file('images') as $file) {
                    $house->images()->create([
                        'image_url' => $file->store('boarding_houses', 'public'),
                        'status'    => 1,
                    ]);
                }
            }
        });

        return redirect()->route('boarding-houses.index')->with('success', 'Đã cập nhật.');
    }

    public function destroy(BoardingHouse $house)
    {
        DB::transaction(function () use ($house) {
            foreach ($house->images as $img) {
                Storage::disk('public')->delete($img->image_url);
            }
            $house->images()->delete();
            $house->address()->delete();
            $house->delete();
        });

        return back()->with('success', 'Đã xoá nhà trọ.');
    }
}
