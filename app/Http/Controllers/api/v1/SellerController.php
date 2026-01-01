<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreSellerRequest;
use App\Http\Requests\ListSellerRequest;
use App\Http\Resources\SellerResource;
use App\Models\Seller;
use App\Models\User;
use App\Enums\HttpStatus;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;
 use Illuminate\Support\Facades\DB;


class SellerController extends Controller
{
    public function store(StoreSellerRequest $request)
    {

        DB::beginTransaction();

        try {
           // 1️⃣ Create Seller
            $seller = Seller::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'mobile_no' => $request->mobile_no,
                'country'   => $request->country,
                'state'     => $request->state,
                'skills'    => $request->skills,
                'password'  => Hash::make($request->password),
            ]);

            // ❌ If seller not created → force exception
            if (!$seller) {
                throw new Exception('Seller creation failed');
            }

            // 2️⃣ Create User ONLY after seller success
            $user = User::create([
                'name'     => $seller->name,
                'email'    => $seller->email,
                'password' => $seller->password, // reuse hashed password
                'role_id'  => 2,
            ]);

            // ❌ If user not created → force exception
            if (!$user) {
                throw new Exception('User creation failed');
            }

            // ✅ Commit only if BOTH succeed
            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Seller and User created successfully',
                'data'    => new SellerResource($seller)
            ], HttpStatus::CREATED->value);

        } catch (Exception $e) {

            // ❌ Rollback transaction on error
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => 'Failed to create seller',
                'error'   => $e->getMessage(),
            ], HttpStatus::INTERNAL_SERVER_ERROR->value);
        }

    }


    public function index(ListSellerRequest $request)
    {
        try {
            $search   = $request->search;
            $perPage  = $request->per_page ?? 10;

            $query = Seller::query();

            // 🔍 Search by name, email, mobile
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile_no', 'like', "%{$search}%");
                });
            }

            // 📄 Pagination
            $sellers = $query->orderBy('id', 'desc')
                            ->paginate($perPage);

            return response()->json([
                'status'  => true,
                'message' => 'Seller list fetched successfully',
                'data'    => SellerResource::collection($sellers),
                'pagination' => [
                    'current_page' => $sellers->currentPage(),
                    'per_page'     => $sellers->perPage(),
                    'total'        => $sellers->total(),
                    'last_page'    => $sellers->lastPage(),
                ]
            ], HttpStatus::OK->value);

        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch seller list',
                'error'   => $e->getMessage(),
            ], HttpStatus::INTERNAL_SERVER_ERROR->value);
        }
    }





}



