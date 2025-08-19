<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\UserCollection;
use App\Http\Resources\UserResource;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        
        $currentPage = $request->get('current_page') ?? 1;
        $regsPerge = 3;

        $skip = ($currentPage - 1) * $regsPerge;
        $users = User::skip($skip)->take($regsPerge)->orderByDesc('id')->get();
        // return response()->json($users, 200);
        return new UserCollection($users);

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreUserRequest $request)
    {

        $data = $request->validated();

        try {
            $user = new User();
            $user->fill($data);
            $user->password = Hash::make(123);
            $user->save();
            // return response()->json($user, 201);
            return new UserResource($user);
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'Falha ao inserir usuário!'
            ], 400);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        try {
            $user = User::findOrFail($id);
            // return response()->json($user, 200);
            return new UserResource($user);
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'Falha ao carregar usuário!'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserRequest $request, $id)
    {
        $data = $request->validated();

        try {
            $user = User::findOrFail($id);
            $user->update($data);
            // return response()->json($user, 200);
            return new UserResource($user);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Usuário não encontrado!'
            ], 404);
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'Falha ao alterar usuário!'
            ], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        try {
            $removed = User::destroy($id);
            if (!$removed) {
                throw new Exception();
            }
            return response()->json(null, 204);
        } catch (\Exception $ex) {
            return response()->json([
                'message' => 'Falha ao remover usuário!'
            ], 400);
        }
    }
}
