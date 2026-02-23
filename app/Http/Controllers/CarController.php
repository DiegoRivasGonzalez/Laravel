<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with('user')->get();
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        return view('cars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required',
            'color' => 'required',
            'province' => 'required',
        ]);

        Car::create([
            'brand' => $request->brand,
            'color' => $request->color,
            'province' => $request->province,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('my-cars.index');
    }

    public function edit(Car $car)
    {
        abort_if($car->user_id !== auth()->id(), 403);
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        abort_if($car->user_id !== auth()->id(), 403);

        $request->validate([
            'brand' => 'required',
            'color' => 'required',
            'province' => 'required',
        ]);

        $car->update($request->only('brand', 'color', 'province'));

        return redirect()->route('my-cars.index');
    }

    public function destroy(Car $car)
    {
        abort_if($car->user_id !== auth()->id(), 403);
        $car->delete();

        return redirect()->route('my-cars.index');
    }
    public function myCars()
    {
        $cars = auth()->user()->cars;
        return view('cars.my-cars', compact('cars'));
    }
    
}

