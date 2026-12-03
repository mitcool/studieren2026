<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

use Session;
use App\Models\Text;
use App\Models\MetaText;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function getTexts($page){
		$texts = Text::where('page',$page)->get();
		foreach($texts as $text){
			$text->text = Session::get('locale')=='de' ? $text->text_de : $text->text_en;
		}
		return $texts;
	}

	public function getMeta($page){
		$meta = MetaText::where('page',$page)->first();
		return $meta;
	}
}
