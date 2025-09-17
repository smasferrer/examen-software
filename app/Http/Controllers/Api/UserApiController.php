<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class UserApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() 
    { 
        return User::latest('id')->paginate(10); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);
        $u = User::create($data);
        return response()->json($u, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $u = User::find($id);
        if (!$u) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        return $u;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, $id)
    {
        $u = User::find($id);
        if (!$u) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        $u->update($data);
        return response()->json($u, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $u = User::find($id);
        if (!$u) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        $u->delete();
        return response()->noContent();
    }
}
