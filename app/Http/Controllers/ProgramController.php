<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreProgramRequest;
use App\Http\Requests\UpdateProgramRequest;
use App\Http\Resources\ProgramResource;
use App\Models\Program;
use Illuminate\Support\Facades\Storage;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $program = Program::all();
        if ($program->count() > 0) {
            return ApiResponse::sendResponse(200, 'data Retrived Successfully', ProgramResource::collection($program->load('images')));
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
    public function store(StoreProgramRequest $request)
    {
        // dd('store');
        // dd($request->validated());
        $validatedData = $request->validated();
        $photos = $request->file('photos', []);

        unset($validatedData['photos']);

        $program = Program::create($validatedData);

        foreach ($photos as $photo) {

            $newImageName = time() . '-' . $photo->getClientOriginalName();

            $photo->storeAs('Program', $newImageName, 'public');

            $program->images()->create([
                'image' => $newImageName,
            ]);
        }

        return ApiResponse::sendResponse(
            201,
            'data stored Successfully',
            new ProgramResource($program->load('images'))
        );
        // return to_route('admin.Program.index')->with('success','saved successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Program $program)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Program $program)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProgramRequest $request, Program $program)
    {
        // dd('update   ');
        $validatedData = $request->validated();
        $program = Program::findOrFail($request->id);

        if ($request->hasFile('image')) {
            Storage::delete("public/Program/$program->image");

            $image = $request->image;

            $NewImageName = time() . '-' . $image->getClientOriginalName();

            $image->storeAs('Program', $NewImageName, 'public');

            $validatedData['image'] = $NewImageName;
        }
        $program->update($validatedData);
        return ApiResponse::sendResponse(200, 'data update Successfully', new ProgramResource($program->load('images')));

        // return to_route('admin.Program.index')->with('success','updated has been successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Program $program)
    {
        $program = Program::findOrFail($program->id);

        Storage::delete("public/Program/$program->image");

        $program->delete();

        return ApiResponse::sendResponse(
            200,
            'Data deleted Successfully',
            []
        );
    }
}
