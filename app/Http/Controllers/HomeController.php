<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StorehomeRequest;
use App\Http\Requests\UpdatehomeRequest;
use App\Http\Resources\HomeResource;
use App\Models\home;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $home = home::all();
        if ($home->count() > 0) {
            return ApiResponse::sendResponse(200, 'data Retrived Successfully', HomeResource::collection($home));
        } else {
            return ApiResponse::sendResponse(200, 'No Data Found', []);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorehomeRequest $request)
    {
        // dd('store');
        $validatedData = $request->validated();
        $image = $request->image;

        $NewImageName = time() . '-' . $image->getClientOriginalName();

        $image->storeAs('home', $NewImageName, 'public');

        $validatedData['image'] = $NewImageName;


        $home = home::create($validatedData);

        return ApiResponse::sendResponse(201, 'data stored Successfully', new HomeResource($home));
    }
         // return to_route('admin.home.index')->with('success','saved successfully');

    /**
     * Display the specified resource.
     */
    public function show(home $home)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(home $home)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatehomeRequest $request, home $home)
    {
        // dd('update   ');
        $validatedData = $request->validated();
        $home = home::findOrFail($request->id);

        if ($request->hasFile('image')) {
            Storage::delete("public/home/$home->image");

            $image = $request->image;

            $NewImageName = time() . '-' . $image->getClientOriginalName();

            $image->storeAs('home', $NewImageName, 'public');

            $validatedData['image'] = $NewImageName;
        }
        $home->update($validatedData);
        return ApiResponse::sendResponse(200, 'data update Successfully', new HomeResource($home));

        // return to_route('admin.home.index')->with('success','updated has been successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(home $home)
    {
        $home = home::findOrFail($home->id);

        Storage::delete("public/home/$home->image");

        $home->delete();

        return ApiResponse::sendResponse(
            200,
            'Data deleted Successfully',
            []
        );
    }
}
