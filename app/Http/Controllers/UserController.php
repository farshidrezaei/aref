<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserIndexRequest;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(UserIndexRequest $request)
    {

        $users = User::query()
            ->when($request->validated('search'), fn(Builder $query, string $search) => $query->where('name', 'like', '%' . $search . '%'))
            ->when($request->validated('birth_date_from'), fn(Builder $query,$from) => $query->where('birthday', '>=', $from))
            ->when($request->validated('birth_date_to'), fn(Builder $query,$to) => $query->where('birthday', '<=', $to))
            ->paginate(10);

        return UserResource::collection($users);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'birthday' => $request->birthday,
            'email' => $request->email,
            'password' => $request->password
        ]);
        return UserResource::make($user);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $user = User::findOrFail($id);
        return UserResource::make($user);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request, int $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'name' => $request->name,
            'birthday' => $request->birthday,
            'email' => $request->email,
        ]);
        return UserResource::make($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->noContent();
    }
}
