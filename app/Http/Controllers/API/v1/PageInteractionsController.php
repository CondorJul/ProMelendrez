<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\page_interaction\AddPageInteraction;
use App\Models\PageInteractions;
use Illuminate\Http\Request;

class PageInteractionsController extends Controller
{
    


        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AddPageInteraction $request)
    {
      
       // \App\Helpers\LogActivity::add('Un usuario mediante el landing page ha solicitado una cotización.', null, json_encode($request->all()));
        $quoteRequest = PageInteractions::create($request->all());
        return response()->json([
            'res' => true,
            'msg' => 'Solicitud de interacción de página enviada correctamente',
            'data' => PageInteractions::where('pagIntId', $quoteRequest->pagIntId)->get()
        ], 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
