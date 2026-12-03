<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Text;
use Session;

class Footer extends Component
{
    public $texts;
   
    public function __construct()
    {
        $this->texts = Text::where('page','footer')->get();

        foreach($this->texts as $text){
        	$text->text = Session::get('locale')=='de' ? $text->text_de : $text->text_en;
        }
    }

    public function render()
    {
        return view('components.footer')->with('texts',$this->texts);
    }
}
