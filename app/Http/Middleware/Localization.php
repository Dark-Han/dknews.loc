<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Jenssegers\Date\Date;

class Localization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $existingLocalizations=['ru','kz','en','cn'];

        if(is_null($request->localization)){
            // if(isset($_COOKIE['localization'])){
            //     $localization=$_COOKIE['localization'];
            //     if(in_array($localization,$existingLocalizations)){
            //         App::setLocale($localization);
            //         $this->setDateLocalization($localization);
            //         return $next($request);
            //     }
            // }
            App::setLocale('ru');
            $this->setDateLocalization('ru');
            return $next($request);
        }

        $localization=$request->localization;
        if(in_array($localization,$existingLocalizations)){
            App::setLocale($localization);
            $this->setDateLocalization($localization);
            return $next($request);
        }

        App::setLocale('ru');
        return $next($request);
    }

    private function setDateLocalization($localization){
        if($localization==='kz'){
            Date::setLocale('kk');
        }
        if($localization==='cn'){
            Date::setLocale('cmn');
        }
    }
}
