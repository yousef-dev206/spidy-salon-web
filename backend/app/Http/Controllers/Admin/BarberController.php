<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BarberRequest;
use App\Models\User;
use Illuminate\Http\Request;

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
        $barber = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'barber',
        ]);
        return response()->json([
            'message' => 'Barber created successfully',
            'data' => $barber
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
            'data' => $barber
        ]);
    }


    public function update(BarberRequest $request, string $id)
    {
        $barber = User::where('role', 'barber')->findOrFail($id);

        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $barber->update($data);

        return response()->json([
            'message' => 'Barber updated successfully',
            'data' => $barber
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
