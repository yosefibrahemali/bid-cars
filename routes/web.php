<?php

use App\Models\Car;
use Illuminate\Http\Request; // ✅ الصح
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;


Route::get('/', function () {
    $cars = Car::with('images')->get();
    return view('pages.index', compact('cars'));
});

Route::get('/car/{bin_num}', function ($bin_num) {
    $car = Car::with('images')->where('bin_num', $bin_num)->first();
    if (!$car) {
        abort(404, 'Car not found');
    }
    return view('pages.car-details', compact('car'));
})->name('car-details');




Route::get('/68973c24-fe60-8323-b231-4bf003125e32/admin/add-car', function () {
    return view('pages.admin.add-car');
})->name('admin.add-car');
Route::post('/68973c24-fe60-8323-b231-4bf003125e32/admin/add-car/send', function (Request $request) {
   
    // Validate the request data
  $validated =  $request->validate([
        'car_name' => 'required|string|max:255',
        'bin_num' => 'required|string|max:255',
        'damage' => 'required|string',
        'mileage' => 'required|integer',
        'images' => 'required|array',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif'
    ]);

    $car = Car::create([
        'name' => $validated['car_name'],
        'bin_num' => $validated['bin_num'],
        'damage' => $validated['damage'],
        'mileage' => $validated['mileage'],
    ]);
    $images = $request->file('images');
    foreach ($images as $image) {
        $path = $image->store('cars', 'public');
        $car->images()->create(['image_path' => $path]);
    }
    return redirect()->route('admin.add-car')->with('success', 'Car added successfully!');
})->name('admin.add-car.send');

Route::get('/68973c24-fe60-8323-b231-4bf003125e32/admin/cars', function () {
    $cars = Car::with('images')->get();
    return view('pages.admin.cars', compact('cars'));
   
})-> name('admin.cars');

Route::get('/68973c24-fe60-8323-b231-4bf003125e32/admin/cars/delete/{id}', function ($id) {
    $car = Car::with('images')->findOrFail($id);

    // حذف ملفات الصور من التخزين
    foreach ($car->images as $image) {
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
    }
    // حذف السيارة مع الصور من قاعدة البيانات (لأن في علاقة with الصور مرتبطين)
    $car->delete();

    return redirect()->route('admin.cars')->with('success', 'تم حذف السيارة مع جميع صورها بنجاح.');
})->name('car-delete');


