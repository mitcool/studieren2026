<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Session;
use App\Models\News;
use App\Models\Program;
use App\Models\CustomRoute;

class TranslateUrlSlugable
{

    public function handle($request, Closure $next)
    {
        $lang = Session::get('locale');
        $prefix = $request->segment(1);
        $slug = $request->segment(3); 

        if($request->route()->getName()=="program" || $request->route()->getName()=='program-de'){
            $program = Program::where('slug',$slug)->orWhere('slug_de',$slug)->first();
            $requested_name = $request->route()->getName();
            $route = CustomRoute::where('name_en',$requested_name)->orWhere('name_de',$requested_name)->first();

            if($lang !== $prefix && $lang=='de'){
                return redirect()->route($route->name_de,$program->slug_de);
            }
            elseif($lang !== $prefix && $lang=='en'){

                return redirect()->route($route->name_en,$program->slug);
            }
            else{
                 return $next($request);
            }
        }

        elseif($request->route()->getName()=='single-news' || $request->route()->getName()=='single-news-de'){
            $news = News::where('slug',$slug)->orWhere('slug_de',$slug)->first();
            abort_if(!$news, 404);
            $requested_name = $request->route()->getName();
            $route = CustomRoute::where('name_en',$requested_name)->orWhere('name_de',$requested_name)->first();

            if($lang !== $prefix && $lang=='de'){
                return redirect()->route($route->name_de,$news->slug_de);
            }
            elseif($lang !== $prefix && $lang=='en'){

                return redirect()->route($route->name_en,$news->slug);
            }
            else{
                 return $next($request);
            }
        }
        else{
           return $next($request); 
        }
    }
}
