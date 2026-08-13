<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreaboutRequest;
use App\Http\Requests\UpdateaboutRequest;
use App\Http\Resources\AboutResource;
use App\Models\About;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $about = About::all();
        if ($about->count() > 0) {
            return ApiResponse::sendResponse(200, 'data Retrived Successfully', AboutResource::collection($about));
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
    public function store(StoreaboutRequest $request)
    {
        // dd('store');
        $validatedData = $request->validated();
        $image = $request->image;

        $NewImageName = time() . '-' . $image->getClientOriginalName();

        $image->storeAs('about', $NewImageName, 'public');

        $validatedData['image'] = $NewImageName;


        $about = About::create($validatedData);

        return ApiResponse::sendResponse(201, 'data stored Successfully', new AboutResource($about));
    }
         // return to_route('admin.about.index')->with('success','saved successfully');

    /**
     * Display the specified resource.
     */
    public function show(about $about)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(about $about)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateaboutRequest $request, about $about)
    {
        // dd('update   ');
        $validatedData = $request->validated();
        $about = About::findOrFail($request->id);

        if ($request->hasFile('image')) {
            Storage::delete("public/about/$about->image");

            $image = $request->image;

            $NewImageName = time() . '-' . $image->getClientOriginalName();

            $image->storeAs('about', $NewImageName, 'public');

            $validatedData['image'] = $NewImageName;
        }
        $about->update($validatedData);
        return ApiResponse::sendResponse(200, 'data update Successfully', new AboutResource($about));

        // return to_route('admin.about.index')->with('success','updated has been successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(about $about)
    {
        $about = About::findOrFail($about->id);

        Storage::delete("public/about/$about->image");

        $about->delete();

        return ApiResponse::sendResponse(
            200,
            'Data deleted Successfully',
            []
        );
    }
}
