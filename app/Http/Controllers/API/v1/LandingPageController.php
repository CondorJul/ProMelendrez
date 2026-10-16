<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\Teller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class LandingPageController extends Controller
{
    
    public function getProfessionals() {
        
        $result=  DB::select('select "perName", "img" from teller left join users on teller."userId"=users."id" left join person on users."perId"=person."perId" where "state"=1  order by "perName" asc');

        //En base 64 obtener las imagenes de los profesionales de storage
            foreach ($result as $value) {
            $file = $value->img ?? 'pi-default.png';
            $mtime = @filemtime(storage_path('app/public/profile-images/' . $file)) ?: 0;

            $value->img = Cache::remember("prof_img_{$file}_{$mtime}", now()->addDay(), function () use ($file) {
                return $this->imageToBase64_moderno($file, 208);
            });
}
        /*foreach($result as $key=>$value){
            if($value->img==null){
                $value->img='pi-default.png';
            }
            $path=storage_path('app/public/profile-images/'.$value->img);
            if(file_exists($path)){
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                $result[$key]->img=$base64;
            }else{
                $result[$key]->img=null;
            }

        }*/
        return response()->json([
            'res' => true,
            'msg' => 'Profesionales obtenidos correctamente',
            'data' => $result
        ], 200);
    }

    private function imageToBase64(string $file, int $max = 200): ?string
    { if($file==null){
                $file='pi-default.png';
            }
                    $path=storage_path('app/public/profile-images/'.$file);

       if(file_exists($path)){
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                return $base64;
            }else{
                return null;
            }
    }

    /*private function imageToBase64(string $file, int $max = 200): ?string
    {
        $path = storage_path('app/public/profile-images/' . $file);
        if (!file_exists($path)) {
            return null;
        }

        try {
            $img = new \Imagick($path);
            $img->thumbnailImage($max, $max, true);   // true = mantiene proporción
            $img->setImageBackgroundColor('white');
            $img = $img->mergeImageLayers(\Imagick::LAYERMETHOD_FLATTEN);
            $img->setImageFormat('jpeg');
            $img->setImageCompressionQuality(70);
            $data = $img->getImageBlob();
            $img->clear();

            return 'data:image/jpeg;base64,' . base64_encode($data);
        } catch (\Throwable $e) {
            return null;
        }
    }*/

    private function imageToBase64_moderno(string $file, int $max = 208): ?string
    {
        $path = storage_path('app/public/profile-images/' . $file);
        if (!file_exists($path)) {
            return null;
        }

        $info = @getimagesize($path);
        if (!$info) {
            return null;
        }
        [$w, $h] = $info;

        $src = match ($info[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => imagecreatefrompng($path),
            IMAGETYPE_WEBP => imagecreatefromwebp($path),
            IMAGETYPE_GIF  => imagecreatefromgif($path),
            default        => null,
        };
        if (!$src) {
            return null;
        }

        $ratio = min($max / $w, $max / $h, 1);
        $nw = max(1, (int) round($w * $ratio));
        $nh = max(1, (int) round($h * $ratio));

        $dst = imagecreatetruecolor($nw, $nh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        ob_start();
        imagejpeg($dst, null, 70); // null = salida a memoria, no a disco
        $data = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return 'data:image/jpeg;base64,' . base64_encode($data);
    }



}
