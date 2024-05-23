<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\Property;
use App\Models\usersInm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserInmController extends BaseController
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    /*Este método devuelve una lista de usuarios de las inmobiliarias.*/
    public function index($id)
    {
        $user = Auth::user($id);
        $users = usersInm::with('owner', 'imageProfile')->where('user_id', $id)->latest();
        $users = $users->get();
        foreach ($users as $user) {
            if ($user->imageProfile && $user->imageProfile->url) {
                $user->image = 'https://mibien.s3.us-east-2.amazonaws.com/' . $user->imageProfile->url;
            } else {
                $user->image = 'https://www.pacifictrellisfruit.com/wp-content/uploads/2016/04/default-placeholder-300x300.png';
            }
            // Opcional: Para evitar que la relación cargada (imageProfile) esté en la respuesta, puedes hacer:
            $user->unsetRelation('imageProfile');
        }

        return $this->successResponse(['data' => $users], 200);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(RegisterRequest $request)
    {
        $user = usersInm::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
            'last_name' => $request->input('last_name'),
            'phone_number' => $request->input('phone_number'),
            'type_user' => $request->input('type_user'),
            'user_id' => $request->input('user_id'),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;
        if ($request->type_user) {
            $user->email_verified_at = now();
            $user->save();
        }
        $user->hasVerifiedEmail = false;

        $copyUser = $user;
        $copyUser->image = null;

        return $this->successResponse(['access_token' => $token, 'token_type' => 'Bearer', 'data' => $user]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $id)
    {
        $user = usersInm::with('owner')->findOrFail($id);

        $request->validate([
            'name' => 'required',
            'last_name' => 'required',
            'phone_number' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->name = $request->input('name');
        $user->last_name = $request->input('last_name');
        $user->phone_number = $request->input('phone_number');
        $user->email = $request->input('email');
        $user->save();

        return $this->successResponse(['data' => $user, "message" => 'El usuario se ha modificado exitosamente'], 200);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = usersInm::find($id);
        if (!$user) {
            return $this->errorResponse('Asesor no encontrado', 404);
        }
        $user->delete();
        return $this->successResponse(['message' => 'Asesor eliminado con éxito'], 200);
    }

    public function countAsesores()
    {
        $count = usersInm::count();
        return $this->successResponse(['count' => $count]);
    }

    public function countAse($user_id)
    {
        $count = usersInm::where('user_id', $user_id)->count();
        return $this->successResponse(['count' => $count]);
    }

    public function countPropertyInm($user_id)
    {
        $count = Property::where('user_id', $user_id)->count();

        return $this->successResponse(['count' => $count]);
    }

    public function countRentInm($user_id)
    {
        $propertiesForRent = Property::where('user_id', $user_id)
            ->whereHas('rules', function ($query) {
                $query->where('name', '=', 'Renta');
            })->count();

        return response()->json(['propertiesForRent' => $propertiesForRent]);
    }

    public function countVentInm($user_id)
    {
        $propertiesForSale = Property::where('user_id', $user_id)
            ->whereHas('rules', function ($query) {
                $query->where('name', '=', 'Venta');
            })->count();

        return response()->json(['propertiesForSale' => $propertiesForSale]);
    }
}
