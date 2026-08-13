<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreCoacheRequest;
use App\Http\Requests\UpdateCoacheRequest;
use App\Http\Resources\CoacheResource;
use App\Models\Coache;
use Illuminate\Support\Facades\Storage;

class CoacheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coache = Coache::all();
        if ($coache->count() > 0) {
            return ApiResponse::sendResponse(200, 'data Retrived Successfully', CoacheResource::collection($coache));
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
    public function store(StoreCoacheRequest $request)
    {
        // dd('store');
        $validatedData = $request->validated();
        $image = $request->image;

        $NewImageName = time() . '-' . $image->getClientOriginalName();

        $image->storeAs('Coache', $NewImageName, 'public');

        $validatedData['image'] = $NewImageName;


        $coache = Coache::create($validatedData);

        return ApiResponse::sendResponse(201, 'data stored Successfully', new CoacheResource($coache));
    }
         // return to_route('admin.Coache.index')->with('success','saved successfully');

    /**
     * Display the specified resource.
     */
    public function show(Coache $coache)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Coache $coache)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCoacheRequest $request, Coache $coache)
    {
        // dd('update   ');
        $validatedData = $request->validated();
        $coache = Coache::findOrFail($request->id);

        if ($request->hasFile('image')) {
            Storage::delete("public/Coache/$coache->image");

            $image = $request->image;

            $NewImageName = time() . '-' . $image->getClientOriginalName();

            $image->storeAs('Coache', $NewImageName, 'public');

            $validatedData['image'] = $NewImageName;
        }
        $coache->update($validatedData);
        return ApiResponse::sendResponse(200, 'data update Successfully', new CoacheResource($coache));

        // return to_route('admin.Coache.index')->with('success','updated has been successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Coache $coache)
    {
        $coache = Coache::findOrFail($coache->id);

        Storage::delete("public/Coache/$coache->image");

        $coache->delete();

        return ApiResponse::sendResponse(
            200,
            'Data deleted Successfully',
            []
        );
    }
}
