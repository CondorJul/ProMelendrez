<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\quote_request\AddQuoteRequest;
use App\Models\QuoteRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuoteRequestController extends Controller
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

    public function all(Request $request)
    {
        //return QuoteRequest::all();
         /*public all(tellId:number, quoteReqState:number,quoteReqRegDateStart:Date, quoteReqRegDateEnd:Date,q:string): Observable<InterfaceParamsResponse<QuoteRequest>> {
    return this.https.get<InterfaceParamsResponse<QuoteRequest>>(`${this.API_QUOTE_REQUEST}` ,{params:{tellId,quoteReqState,quoteReqRegDateStart:quoteReqRegDateStart.toISOString(),quoteReqRegDateEnd:quoteReqRegDateEnd.toISOString(),q}});*/
        $params=[];
        $queryWhere='';

        /*$queryWhere.='and "hqId" = ?';
        array_push($params, (empty($request->hqId))?0:$request->hqId);
        */
        if($request->quoteAssignedToTellId==-1){
            $queryWhere.='and "quoteAssignedToTellId" is null ';
        } 

        if($request->quoteAssignedToTellId>0){
            $queryWhere.='and "quoteAssignedToTellId"=? ';
            array_push($params,$request->quoteAssignedToTellId);
        } 
 
        if($request->quoteReqState>0){
            $queryWhere.=' and "quoteReqState"=? ';
            array_push($params,$request->quoteReqState );
        }

        if($request->quoteReqRegDateStart && $request->quoteReqRegDateEnd){
            $queryWhere.=' and date("quoteReqRegDate") between ? and ? ';
            array_push($params,$request->quoteReqRegDateStart, $request->quoteReqRegDateEnd);
        }else if($request->quoteReqRegDateStart){
            $queryWhere.=' and date("quoteReqRegDate")>? ';
            array_push($params,$request->quoteReqRegDateStart);
        }else if($request->quoteReqRegDateEnd){
            $queryWhere.=' and date("quoteReqRegDate")<? ';
            array_push($params,$request->quoteReqRegDateEnd);
        }

        if(!empty($request->wordLike)){
            $queryWhere.=' and ( "quoteReqFullName" like ? or "quoteReqEmail" like ? or cast( "quoteReqId" as varchar) like ?)';
            $p='%'.$request->wordLike.'%';
            array_push($params,$p,$p,$p);
        }

        $data=QuoteRequest::select()
            ->whereRaw(' 1=1 '.$queryWhere,[$params])
            ->orderBy('quoteReqRegDate', 'DESC')
            ->get();

        return response()->json([
            'res'=>true,
            'msg'=>'Listado correctamente',
            'data'=>$data//$data//DB::select('select *,  EXTRACT(EPOCH FROM current_timestamp-"apptmDateTimePrint") as "elapsedSeconds" from appointment_temp where "apptmState"=1 '.$queryWhere.' order by "elapsedSeconds" DESC',$params)
        ],200);

    }

    public function getCountByState(Request $request){

        $count = QuoteRequest::where('quoteReqState',$request->quoteReqState)->count();
        return response()->json([
            'res'=>true,
            'msg'=>'Conteo realizado correctamente',
            'data'=>$count
        ],200);
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AddQuoteRequest $request)
    {
      
        \App\Helpers\LogActivity::add('Un usuario mediante el landing page ha solicitado una cotización.', null, json_encode($request->all()));
        $quoteRequest = QuoteRequest::create(array_merge($request->all(),['quoteReqRegDate'=>DB::raw('now()')]));
        return response()->json([
            'res' => true,
            'msg' => 'Solicitud de cotización enviada correctamente',
            'data' => QuoteRequest::where('quoteReqId', $quoteRequest->quoteReqId)->get()
        ], 201);
    }

    public function find($id)
    {
        return QuoteRequest::find($id);
    }
    public function update(Request $request, $id)
    {
        $user=User::where('id', $request->user()->id)->with('tellers')->first();
        $quoteRequest = QuoteRequest::find($id);
        if (!$quoteRequest) {
            return response()->json([
                'res' => false,
                'msg' => 'Solicitud de cotización no encontrada',
            ], 404);
        }

        $quoteRequest->update(array_merge($request->all(),['updated_by'=>$user->id, 'updated_at'=>DB::raw('now()')]));
        return response()->json([
            'res' => true,
            'msg' => 'Solicitud de cotización actualizada correctamente',
            'data' => QuoteRequest::where('quoteReqId', $quoteRequest->quoteReqId)->get()
        ], 200);
    }

    public function search($search)
    {
        return QuoteRequest::where('quoteReqFullName', 'like', '%' . $search . '%')
            ->orWhere('quoteReqMobilePhone', 'like', '%' . $search . '%')
            ->orWhere('quoteReqCompanyName', 'like', '%' . $search . '%')
            ->orWhere('quoteReqEmail', 'like', '%' . $search . '%')
            ->orWhere('quoteReqServiceInterest', 'like', '%' . $search . '%')
            ->orWhere('quoteReqMonthlyInvoices', 'like', '%' . $search . '%')
            ->orWhere('quoteReqMessage', 'like', '%' . $search . '%')
            ->get();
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
