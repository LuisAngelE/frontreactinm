<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Traits\S3ImageManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\booksend;
use Illuminate\Support\Facades\Validator;

class PropertyController extends BaseController
{
    use S3ImageManager;

    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show', 'book', 'uploadImage']);

    }

    public function index()
    {
        $properties = Property::with('address', 'details', 'rules', 'owner', 'images')->latest()->take(5)->get();

        $count = 1;
        foreach ($properties as $property) {
            if ($property->images) {
                foreach ($property->images as $image) {
                    $image->url = $this->getS3URL('properties',$property->id . '_' . $count);
                    //$image->url = 'https://c21mibien.s3.us-east-2.amazonaws.com/production'.$property->id . '_' . $count;
                    $count++;
                }
                $count = 1;
            }
        }
        return $this->successResponse(['data' => $properties], 201);
    }

    public function store(Request $request){

        try{
            $validator = Validator::make($request->all(),[
                'name'  => 'required',           
                'description'  => 'required',
                'category_id'  => 'required',
                // 'user_id'  => 'required',
                // 'status'  => 'required',
                'rule_id'  => 'required',
                'final_price'  => 'required',
                'age'  => 'required',
                'rooms'  => 'required',
                'parking'  => 'required',
                'remodel'  => 'required',
                'bathroom'  => 'required',
                'size'  => 'required',
                'postal_code'  => 'required',
                'state_id'  => 'required',
                'municipality_id'  => 'required',
                'colony' => 'required',
                'street_name' => 'required',
                'number_building' => 'required',
                'iframe' => 'required',
            ]);

            if($validator->fails()){
                return response()->json($validator->errors()->all(), 400);
            }

            $property = Property::create([
                'name' => $request->input('name'),
    //            'address' => $request->input('address'),
                'description' => $request->input('description'),
                'category_id' => $request->input('category_id'),
                'user_id' => auth()->user()->id,
                'status' => Property::PENDING,
            ]);
            $property->rules()->attach(
                $request->input('rule_id'), [
                'final_price' => $request->input('final_price'),
            ]);
    
            $property->details()->create([
    //            'latitude'=> $request->input('latitude',),
    //            'longitude'=> $request->input('longitude',),
                'age' => $request->input('age',),
                'rooms' => $request->input('rooms',),
                'parking' => $request->input('parking',),
                'remodel' => $request->input('remodel',),
                'bathroom' => $request->input('bathroom',),
                'size' => $request->input('size',),
            ]);
            $property->address()->create([
    //        'person_name'=> $request->input('person_name'),
                'postal_code' => $request->input('postal_code'),
                'state_id' => $request->input('state_id'),
                'municipality_id' => $request->input('municipality_id'),
                'colony' => $request->input('colony'),
                'street_name' => $request->input('street_name'),
                'number_building' => $request->input('number_building'),
                'iframe' => $request ->input('iframe'),
    //        'references'=> $request->input('references'),
            ]);
            return $this->successResponse(['data' => $property], 201);
        

        } catch(e){
            return response()->json(['message' =>e.message], 500);
        }
    }

    public function update(Request $request, $property_id)
    {
        $property = Property::findOrFail($property_id);

        $property->update([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'category_id' => $request->input('category_id'),
//            'user_id' => auth()->user()->id,
            'status' => Property::PENDING
        ]);
        $property->rules()->sync([$request->input('rule_id') => ['final_price' => $request->input('final_price')]]);
        $property->rules()->sync(
            $request->input('rule_id'), [
            'final_price' => $request->input('final_price'),
        ]);
        $property->details()->update([
            'age' => $request->input('age',),
            'rooms' => $request->input('rooms',),
            'parking' => $request->input('parking',),
            'remodel' => $request->input('remodel',),
            'bathroom' => $request->input('bathroom',),
            'size' => $request->input('size',),
        ]);
        $property->address()->update([
            'postal_code' => $request->input('postal_code'),
            'state_id' => $request->input('state_id'),
            'municipality_id' => $request->input('municipality_id'),
            'colony' => $request->input('colony'),
            'street_name' => $request->input('street_name'),
            'number_building' => $request->input('number_building'),
        ]);
    }

    public
    function book(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'message' => 'required',
            'phone' => 'required|string',
            'email' => 'required|email',
            'property_id' => 'required',
        ]);

        $property = Property::findOrFail($request->input('property_id'));

        $book = $property->bookings()->create([
            'name' => $request->input('name'),
            'message' => $request->input('message'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
        ]);

        //!Envio de emails a usuarios
        Mail::to($request->email)->send(new booksend($book));
    }

    public function uploadImage(Request $request, $property_id) {

        try{
            $validate = Validator::make($request->all(),[
                'file' => 'required|image'
            ]);

            if($validate->fails()){
                return response()->json($validate->errors()->all(), 400);
            }
            // $request->validate([
            //     'file' => 'required|image',
            // ]);
    
            // $id=1;
            $property = Property::withCount('images')->findOrFail($property_id);
            // if (!$request->hasFile('image'))
            //     return $this->errorResponse('No se ha seleccionado ninguna imagen', 400);
            if ($request->hasFile('file')) {
    
                $count = $property->images_count != 0 ? $property->images_count + 1 : 1;
                $image = file_get_contents($request->file('file')->path());
                $base64Image = base64_encode($image);
                $url = $this->saveImages($base64Image, "properties", $property->id . '_' . $count);
                $property->images()->create([
                    "url" => $url,
                ]);
                return $this->successResponse(['data' => $property], 201);
    
            } 
            // else
            //     return $this->errorResponse('No se ha seleccionado ninguna imagen', 400);
        } catch(e){
            return response()->json(['message' =>e.message], 500);
        }
    }

    public
    function getPendingProperties()
    {

        $properties = Property::with('owner')->with('address')->where('status', Property::PENDING)->latest()->get();
        return $this->successResponse(['data' => $properties], 201);

    }

    public
    function saveImageProperty(Request $request)
    {
        dd($request->all());


    }

    public
    function show($id)
    {
        $property = Property::with('address', 'details', 'rules', 'owner', 'images')->find($id);

        $count = 1;
        if ($property->images) {
            foreach ($property->images as $image) {
                $image->url = $this->getS3URL('properties', $property->id . '_' . $count);
                $count++;
            }
        }

        return $this->successResponse(['data' => $property], 201);


    }

    public function destroy($id)
    {

        $property = Property::findOrFail($id);

        // if($property->properties()->count() > 0){
        //     return $this->errorResponse('No se puede eliminar esta categoria', 409);
        // }
        $property->delete();
        return $this->successResponse(['message' => 'La categoria se ha eliminado exitosamente'], 200);
//        try {
//
//        }catch (e){
//            return $this->successResponse(['message' => 'No se pudo eliminar la categoria' ], 500);
//
//        }
    }

    // public function update(Request $request, $id){
    //     $request->validate([
    //         'name' => 'required|unique:properties',
    //     ]);
    //     $property = Property::findOrFail($id);
    //     $property->name = $request->input('name');
    //     $property->description = $request->input('description');
    //     $property->category_id = $request->input('category_id');
    //     $property->user_id = $request->input('user_id');
    //     $property->save();
    //     return $this->successResponse(['data' => $property], 200);
    // }
}
