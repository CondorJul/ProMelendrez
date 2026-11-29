<?php
namespace App\Services;

use App\Models\AppointmentTemp;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Throwable;

class TicketMigrationService
{
    /**
     * Ejecuta la migración de tickets.
     *
     * @param int  $hqId
     * @param bool $migrateToday
     * @return array
     */
    public function migrate(int $hqId, bool $migrateToday = false): array
    {
     
    
    
        try {
          $day='yesterday';  
                if(filter_var($migrateToday, FILTER_VALIDATE_BOOLEAN)){
                    $day='today';
                }
            

                $a=AppointmentTemp::select()
                ->addSelect(DB::raw("'".$day."'::date as d"))
                ->addSelect(DB::raw("date(created_at)"))
                ->where('hqId',$hqId)
                    ->where('apptmState','>','2')
                    ->where(DB::raw("date(created_at)"),'<=',DB::raw("'".$day."'::date;"))
                    ->delete();


                \App\Helpers\LogActivity::add('Se han migrado '.$a.' registros.',json_encode(['hqId' => $hqId, 'migrateToday' => $migrateToday]), json_encode(['registrosMigrados' => $a]   ) );


                return  [
                    'res'=>true,
                    'msg'=>'Se han migrado '.$a.' registros.',
                    'data'=>[]
                ];

        } catch (Throwable $e) {
            Log::error('Error en migración de tickets', [
                'hqId' => $hqId,
                'migrateToday' => $migrateToday,
                'error' => $e->getMessage(),
            ]);

            return [
                'res'=>false,
                'msg'=>'Error en migración de tickets: '.$e->getMessage(),
                'data'=>[]
            ];
        }   
    }

}
