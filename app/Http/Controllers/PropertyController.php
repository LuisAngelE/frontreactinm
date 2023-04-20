<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Service;
use App\Models\Image;
use App\Traits\S3ImageManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\booksend;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class PropertyController extends BaseController
{
    use S3ImageManager;

    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show', 'book', 'uploadImage', 'deleteImage']);

    }

    public function index()
    {
        $properties = Property::with('address', 'details', 'rules', 'owner', 'images')
        ->where('status', 3)
        ->latest()->take(5)->get();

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
                'size_total'  => 'required',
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
                'size_total' => $request->input('size_total',),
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

    public function update(Request $request){
        try{
            $vali = Validator::make($request->all(),[
                'name'  => 'required',           
                'description'  => 'required',
                'category_id'  => 'required',
                'property_id'  => 'required',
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
                'size_total'  => 'required',
                'postal_code'  => 'required',
                'state_id'  => 'required',
                'municipality_id'  => 'required',
                'colony' => 'required',
                'street_name' => 'required',
                'number_building' => 'required',
                'iframe' => 'required',
            ]);
    
            if ($vali->fails()) {
                return response()->json($vali->errors()->all(), 400);
            }
    
            $property = Property::findOrFail($id);
    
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
                'size_total' => $request->input('size_total',),
            ]);
            $property->address()->update([
                'postal_code' => $request->input('postal_code'),
                'state_id' => $request->input('state_id'),
                'municipality_id' => $request->input('municipality_id'),
                'colony' => $request->input('colony'),
                'street_name' => $request->input('street_name'),
                'number_building' => $request->input('number_building'),
                'iframe' => $request ->input('iframe'),
            ]);
            return $this->successResponse(['data' => $property], 201);
        }catch(e){
            return response()->json(['message' =>e.message], 500);
        }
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
        } catch(e){
            return response()->json(['message' =>e.message], 500);
        }
    }

    public function getPendingProperties()
    {
        $properties = Property::with('owner')
        ->with('address')
        ->where('status', Property::PENDING)->latest()->get();
        return $this->successResponse(['data' => $properties], 201);
    } 

    public function publishProperty(int $propertyId){
        $property = Property::where('id', $propertyId)->where('status', Property::PENDING)->first();
        if($property){
            $property->status = Property::PUBLISHED;
            $property->save();
            
            return "La propiedad con ID $propertyId ha sido publicada.";
        }
        else{
            return "No se encontró ninguna propiedad pendiente con el ID $propertyId.";
        }
    }
    
    public function Approve()
    {
        $properties = Property::with('owner')->with('address')->where('status', Property::PUBLISHED)->latest()->get();
        return $this->successResponse(['data' => $properties], 201);
    }
    
    public function BackPublishProperty(int $propertyId){
        $property = Property::where('id', $propertyId)->where('status', Property::PUBLISHED)->first();
        if($property){
            $property->status = Property::PENDING;
            $property->save();
            
            return "La propiedad con ID $propertyId ha sido pendiente.";
        }
        else{
            return "No se encontró ninguna propiedad pendiente con el ID $propertyId.";
        }
    }

    public function saveImageProperty(Request $request)
    {
        dd($request->all());
    }

    public function show($id)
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
        $property->delete();
        return $this->successResponse(['message' => 'La categoria se ha eliminado exitosamente'], 200);
    }

    public function countProperty(){
        $count = Property::count();
        return $this->successResponse(['count' => $count]);
    }

    // public function diffrent(){ 
    //?     Saber precio de la propiedad por numero de la misma
    //     $property = Property::find(3);
    //     if (!$property) {
    //         return response()->json(['message' => 'La propiedad no existe'], 404);
    //     }
        
    //     $rent_price = null;
    //     $sale_price = null;
        
    //     foreach ($property->rules as $rule) {
    //         if ($rule->name == 'Renta') {
    //             $rent_price = $rule->detail->final_price;
    //             echo "Precio de renta: " . $rent_price . "\n";
    //         } else if ($rule->name == 'Venta') {
    //             $sale_price = $rule->detail->final_price;
    //             echo "Precio de venta: " . $sale_price . "\n";
    //         }
    //     }
        
    //     if ($rent_price) {
    //         return response()->json(['rent_price' => $rent_price]);
    //     } else if ($sale_price) {
    //         return response()->json(['sale_price' => $sale_price]);
    //     } else {
    //         return response()->json(['message' => 'La propiedad no tiene un precio de renta o venta'], 404);
    //     }
        
    //?     Saber cuales son de renta y venta
    //     $property = Property::find(3); asumiendo que estamos buscando la propiedad con id 3
        
    //     $is_for_rent = false;
    //     $is_for_sale = false;
        
    //     foreach ($property->rules as $rule) {
    //         if ($rule->name == 'Renta') {
    //             $is_for_rent = true;
    //         } else if ($rule->name == 'Venta') {
    //             $is_for_sale = true;
    //         }
    //     }
        
    //     if ($is_for_rent) {
    //         echo "La propiedad está disponible para renta.";
    //     } else if ($is_for_sale) {
    //         echo "La propiedad está disponible para venta.";
    //     } else {
    //         echo "La propiedad no está disponible para renta ni para venta.";
    //     }
        
        
    //?     Propiedades en renta y venta
    //     $num_rent_properties = 0;
    //     $num_sale_properties = 0;
        
    //     foreach (Property::all() as $property) {
    //         $has_rent = false;
    //         $has_sale = false;

    //         foreach ($property->rules as $rule) {
    //             if ($rule->name == 'Renta') {
    //                 $has_rent = true;
    //             } else if ($rule->name == 'Venta') {
    //                 $has_sale = true;
    //             }
    //         }

    //         if ($has_rent) {
    //             $num_rent_properties++;
    //         }

    //         if ($has_sale) {
    //             $num_sale_properties++;
    //         }
    //     }

    //     echo "Número de propiedades en renta: " . $num_rent_properties . "\n";
    //     echo "Número de propiedades en venta: " . $num_sale_properties . "\n";

    //         }
        
    public function countRent(){
        $propertiesForRent = Property::whereHas('rules', function ($query) {
            $query->where('name', '=', 'Renta');
        })->count();
        
        return response()->json(['propertiesForRent' => $propertiesForRent]);
    }

    public function countVent(){
        $propertiesForSale = Property::whereHas('rules', function ($query) {
            $query->where('name', '=', 'Venta');
        })->count();
        
        return response()->json(['propertiesForSale' => $propertiesForSale]);        
    }

    public function CountTotal(){
        // Obtener el total de inmuebles
        $totalInmuebles = DB::table('properties')->count();

        // Obtener el total de usuarios
        $totalUsuarios = DB::table('users')->count();

        // Obtener la cantidad de inmuebles en renta y venta
        $inmueblesRenta =   Property::whereHas('rules', function ($query) {
            $query->where('name', '=', 'Renta');
        })->count();

        $inmueblesVenta = Property::whereHas('rules', function ($query) {
            $query->where('name', '=', 'Venta');
        })->count();    

        // Crear un array con los resultados
        $resultados = [
            'inmuebles' => [
                'total' => $totalInmuebles,
                'renta' => $inmueblesRenta,
                'venta' => $inmueblesVenta
            ],
            'usuarios' => $totalUsuarios
        ];

        // Retornar los resultados en formato JSON
        return response()->json($resultados);
    }

    public function allProperty(){
        $properties = Property::with('address', 'details', 'rules', 'owner', 'images')->latest()->get();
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

    public function deleteImage(Request $request){
    $this->validate(
        $request,
        [
            'image_id' => 'required',
            'path' => 'required'
        ]
    );
    $this->deleteImageByUrl($request->path);
    //$this->deleteImageByUrl('/properties/78');
    $image = Image::where('imageable_id', $request->image_id)
    ->where('url', $request->path)
    ->delete();
    if(!$image){
        return response()->json(['message' => 'No se encontro imagen'], 404);
    }
    return response()->json(['message' => 'Image deleted successfully'], 200);
    }
    
}
