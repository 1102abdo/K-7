<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
// use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contact = Contact::all();
        if ($contact->count() > 0) {
            return ApiResponse::sendResponse(200, 'data Retrived Successfully', ContactResource::collection($contact));
        } else {
            return ApiResponse::sendResponse(200, 'No Data Found', []);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
                // dd('store');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContactRequest $request)
    {
        // dd('store');
        $validatedData = $request->validated();

        $contact = Contact::create($validatedData);

        return ApiResponse::sendResponse(201, 'data stored Successfully', new ContactResource($contact));
    }
         // return to_route('admin.Contact.index')->with('success','saved successfully');

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        // dd('update   ');
        $validatedData = $request->validated();
        $contact = Contact::findOrFail($request->id);
        $contact->update($validatedData);
        return ApiResponse::sendResponse(200, 'data update Successfully', new ContactResource($contact));

        // return to_route('admin.Contact.index')->with('success','updated has been successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact = Contact::findOrFail($contact->id);

        $contact->delete();

        return ApiResponse::sendResponse(
            200,
            'Data deleted Successfully',
            []
        );
    }
}
