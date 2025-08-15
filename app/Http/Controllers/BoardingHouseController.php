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
// ✅ BƯỚC 1: Thêm use statement cho trait AuthorizesRequests
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BoardingHouseController extends Controller
{
    // ✅ BƯỚC 2: Sử dụng trait trong class
    use AuthorizesRequests;

    public function index()
    {
        // ✅ CHỈ LẤY NHÀ TRỌ CỦA USER ĐANG ĐĂNG NHẬP
        $houses = BoardingHouse::where('user_id', Auth::id())
            ->with([
                'user:id,first_name',
                'images:id,imageable_id,image_url',
                'address.ward:ward_id,name',
                'address.district:district_id,name',
            ])->latest('updated_at')->get();

        return view('boarding_houses.index', compact('houses'));
    }

    public function create(Request $request)
    {
        // Hàm này không cần thay đổi
        $provinces = Province::orderBy('name')->get(['province_id', 'name']);
        
        $districts = collect();
        $wards     = collect();
        
        if ($request->filled('province_id')) {
            $districts = District::where('province_id', $request->province_id)
                ->orderBy('name')->get(['district_id', 'name']);
        }
        
        if ($request->filled('district_id')) {
            $wards = Ward::where('district_id', $request->district_id)
                ->orderBy('name')->get(['ward_id', 'name']);
        }
        
        return view('boarding_houses.create', compact(
            'provinces', 'districts', 'wards'
        ));
    }
    

    public function store(Request $request)
    {
        // Hàm này không cần thay đổi vì đã dùng Auth::id() khi tạo mới
        $rules = [
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'electricity_price' => 'required|integer|min:0',
            'water_price'       => 'required|integer|min:0',
            'other_price'       => 'nullable|integer|min:0',
            'province_id'       => 'required|exists:provinces,province_id',
            'district_id'       => 'required|exists:districts,district_id',
            'wards_id'          => 'required|exists:wards,ward_id',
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
            if ($request->province_id && $request->district_id && !District::where('district_id', $request->district_id)->where('province_id', $request->province_id)->exists()) {
                $v->errors()->add('district_id', 'District not in province.');
            }
            if ($request->district_id && $request->wards_id && !Ward::where('ward_id', $request->wards_id)->where('district_id', $request->district_id)->exists()) {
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

    public function edit(Request $request, BoardingHouse $house)
    {
        // ✅ KIỂM TRA QUYỀN
        $this->authorize('view', $house);

        $provinces = Province::orderBy('name')->get(['province_id', 'name']);

        $provinceId = $request->get('province_id', $house->address->province_id);
        $districtId = $request->get('district_id', $house->address->district_id);

        $districts = District::where('province_id', $provinceId)->orderBy('name')->get(['district_id', 'name']);
        
        $wards = Ward::where('district_id', $districtId)
            ->orderBy('name')->get(['ward_id', 'name']);
    
        return view('boarding_houses.edit', [
            'house'     => $house->load(['images', 'address.ward', 'address.district']),
            'provinces' => $provinces,
            'districts' => $districts,
            'wards'     => $wards,
        ]);
    }

    public function update(Request $req, BoardingHouse $house)
    {
        // 1. KIỂM TRA QUYỀN: Đảm bảo người dùng có quyền cập nhật nhà trọ này
        $this->authorize('update', $house);

        // 2. VALIDATE DỮ LIỆU: Các quy tắc phải khớp với các trường trong form
        $rules = [
            'name'              => 'required|string|max:255',
            'description'       => 'nullable|string',
            'electricity_price' => 'required|integer|min:0',
            'water_price'       => 'required|integer|min:0',
            'other_price'       => 'nullable|integer|min:0',
            'province_id'       => 'required|exists:provinces,province_id',
            'district_id'       => 'required|exists:districts,district_id',
            'wards_id'          => 'required|exists:wards,ward_id',
            'house_number'      => 'required|string|max:255',
            'street_name'       => 'required|string|max:255',
            'min_area'          => 'required|integer|min:0',
            'max_area'          => 'required|integer|min:0|gte:min_area',
            'min_rent'          => 'required|integer|min:0',
            'max_rent'          => 'required|integer|min:0|gte:min_rent',
            'images'            => 'nullable|array|max:10',
            'images.*'          => 'file|mimes:jpg,jpeg,png,webp|max:2048',
            'deleted_images'    => 'nullable|array',
            'deleted_images.*'  => 'integer|exists:images,id'
        ];

        $validatedData = $req->validate($rules);

        // 3. THỰC HIỆN CẬP NHẬT TRONG GIAO DỊCH (TRANSACTION)
        try {
            DB::transaction(function () use ($req, $house, $validatedData) {
                // Cập nhật thông tin địa chỉ
                $house->address->update([
                    'house_number' => $validatedData['house_number'],
                    'street_name'  => $validatedData['street_name'],
                    'province_id'  => $validatedData['province_id'],
                    'district_id'  => $validatedData['district_id'],
                    'wards_id'     => $validatedData['wards_id'],
                ]);

                // Cập nhật thông tin nhà trọ
                $house->update($validatedData);

                // --- Xử lý các ảnh bị xóa ---
                if (!empty($validatedData['deleted_images'])) {
                    $imagesToDelete = Image::whereIn('id', $validatedData['deleted_images'])
                                          // Bảo mật: Đảm bảo chỉ xóa ảnh thuộc nhà trọ này
                                          ->where('imageable_id', $house->id)
                                          ->where('imageable_type', BoardingHouse::class)
                                          ->get();
                    
                    foreach ($imagesToDelete as $image) {
                        Storage::disk('public')->delete($image->image_url);
                        $image->delete();
                    }
                }
                
                // --- Xử lý các ảnh mới được tải lên ---
                if ($req->hasFile('images')) {
                    foreach ($req->file('images') as $file) {
                        $house->images()->create([
                            'image_url' => $file->store('boarding_houses', 'public'),
                            'status'    => 1,
                        ]);
                    }
                }
            });
        } catch (\Exception $e) {
            // Nếu có lỗi, quay lại và báo lỗi
            return back()->with('error', 'Đã có lỗi xảy ra: ' . $e->getMessage())->withInput();
        }

        // 4. CHUYỂN HƯỚNG VÀ BÁO THÀNH CÔNG
        return redirect()->route('boarding-houses.index')->with('success', 'Đã cập nhật nhà trọ thành công.');
    }
    

    public function destroy(BoardingHouse $house)
    {
        // ✅ KIỂM TRA QUYỀN
        $this->authorize('delete', $house);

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
    