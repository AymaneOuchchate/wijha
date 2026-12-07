<?php

namespace App\Http\Controllers;

use App\Models\hotel;
use Illuminate\Http\Request;
use App\Services\HotelsService;

class HotelController extends Controller
{
    public function index(Request $request)
{
    $city = $request->input('city');
    $destination = $request->input('destination');
    
    // Logique pour récupérer les hôtels
    $hotels = hotel::where('city', 'like', "%$city%")->get();
    
    return view('hotels.index', compact('city', 'destination', 'hotels'));
}
public function check(Request $request,HotelsService $hotels)
{
    $validated = $request->validate([
        'ville' => 'required|string|max:50',
    ]);
    $key = config('services.makcorps.api_key');

    $ville =  $hotels->checkhotel($key,$validated['ville']); // Tu récupères bien ici
    return view('hotels.index', compact('ville'));
}
    
}
