<?php

namespace App\Http\Controllers;

use App\Models\consultation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class consultationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Retrieve all consultations with related user and imageProfile
        $consultations = Consultation::with('user', 'user.imageProfile')->get();

        foreach ($consultations as $consultation) {
            if ($consultation->user && $consultation->user->imageProfile && $consultation->user->imageProfile->url) {
                $consultation->user->image = 'https://mibien.s3.us-east-2.amazonaws.com/' . $consultation->user->imageProfile->url;
            } else {
                $consultation->user->image = 'https://yocomparto.com.mx/wp-content/uploads/2024/02/placeholder.png';
            }

            // Opcional: Para evitar que la relación cargada (imageProfile) esté en la respuesta, puedes hacer:
            $consultation->user->unsetRelation('imageProfile');
        }

        return response()->json(['success' => true, 'data' => $consultations], 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            // Validar la solicitud entrante
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|min:10|max:15',
                'message' => 'required|string',
                'user_id' => 'required|exists:users,id'
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->all()], 400);
            }

            // Crear una nueva reserva
            $consultation = consultation::create([
                'name' => $request->input('name'),
                'last_name' => $request->input('last_name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'message' => $request->input('message'),
                'user_id' => $request->input('user_id'),
            ]);

            // Responder con éxito
            return response()->json(['success' => true, 'message' => 'Solicitud subida correctamente', 'data' => $consultation], 200);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['success' => false, 'message' => 'Error al subir la solicitud', 'error' => $e->getMessage()], 500);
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
            // Buscar la consulta por ID
            $consultation = Consultation::with('user')->findOrFail($id);
            return response()->json(['success' => true, 'data' => $consultation], 200);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['success' => false, 'message' => 'Consulta no encontrada', 'error' => $e->getMessage()], 404);
        }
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
        try {
            // Validar la solicitud entrante
            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'last_name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|email|max:255',
                'phone' => 'sometimes|required|string|min:10|max:15',
                'message' => 'sometimes|required|string',
                'user_id' => 'required|exists:users,id'
            ]);

            // Si la validación falla, devolver errores
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()->all()], 400);
            }

            // Buscar la consulta por ID
            $consultation = Consultation::findOrFail($id);

            // Actualizar los campos
            $consultation->update($request->all());

            // Responder con éxito
            return response()->json(['success' => true, 'message' => 'Consulta actualizada correctamente', 'data' => $consultation], 200);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['success' => false, 'message' => 'Error al actualizar la consulta', 'error' => $e->getMessage()], 500);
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
            // Buscar la consulta por ID
            $consultation = Consultation::findOrFail($id);

            // Eliminar la consulta
            $consultation->delete();

            // Responder con éxito
            return response()->json(['success' => true, 'message' => 'Consulta eliminada correctamente'], 200);
        } catch (\Exception $e) {
            // Manejar errores y devolver una respuesta de error
            return response()->json(['success' => false, 'message' => 'Error al eliminar la consulta', 'error' => $e->getMessage()], 500);
        }
    }

    public function TypeUser($id)
    {
        try {
            $consultation = User::findOrFail($id);

            $consultation->type_user = 3;

            $consultation->save();

            return response()->json(['success' => true, 'data' => $consultation], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado', 'error' => $e->getMessage()], 404);
        }
    }
}
