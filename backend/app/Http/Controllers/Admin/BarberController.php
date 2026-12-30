<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BarberRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
Use App\Http\Resources\UserResource;

class BarberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barbers = User::where('role', 'barber')->get();
        return response()->json([
            'message' => 'Barbers retrieved successfully',
            'data' => $barbers
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BarberRequest $request)
    {
        $validatedData = $request->validated();
        $barber = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'role' => 'barber',
            'password' => bcrypt($validatedData['password']),
            'avatar' => $validatedData['avatar'] ?? null,
        ]);
        return response()->json([
            'message' => 'Barber created successfully',
            'data' => UserResource::make($barber)
        ], 201);
        }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $barber = User::where('role', 'barber')->find($id);
        if (!$barber) {
            return response()->json([
                'message' => 'Barber not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Barber retrieved successfully',
            'data' => UserResource::make($barber)
        ]);
    }


    public function update(Request $request, string $id)
    {
        $barber = User::where('role', 'barber')->findOrFail($id);
        $data = $request->only(['name', 'email', 'phone', 'password', 'avatar']);
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $barber->id,
            'phone' => 'sometimes|required|string|max:20|unique:users,phone,' . $barber->id,
            'password' => 'sometimes|required|string|min:8',
            'avatar' => 'nullable|image|max:2048',
        ]);

        

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $barber->update($data);

        return response()->json([
            'message' => 'Barber updated successfully',
            'data' => UserResource::make($barber)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barber = User::where('role', 'barber')->find($id);
        if (!$barber) {
            return response()->json([
                'message' => 'Barber not found'
            ], 404);
        }

        $barber->delete();

        return response()->json([
            'message' => 'Barber deleted successfully'
        ]);
    }
    }
