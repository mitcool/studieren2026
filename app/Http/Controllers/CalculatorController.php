<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Message;
use App\Models\Program;
use App\Models\Degree;

class CalculatorController extends Controller
{
    public function showCalculator(){
    	$degrees = Degree::get();
        $programs = Program::get();
        $texts = $this->getTexts('calculator');
        $meta = $this->getMeta('calculator');
        $marks = ['1.0 - 1.4', '1.5 - 1.9', '2.0 - 2.4', '2.5 - 2.9', '3.0 - 3.4', '3.5 - 3.9', '4.0 - 4.4', '> 4.5'];
    	return view('calculator')
    		->with('degrees', $degrees)
            ->with('texts',$texts)
            ->with('meta',$meta)
    		->with('marks', $marks)
    		->with('programs', $programs);
    }

    public function checkChance(Request $request, $lang=null) {
        $input = $request->all();
        $result_heading = '';
        $result_message1 = Message::$qualified_text_one;
        $result_message2 = Message::$qualified_text_two;
        $flag = 0;
        $points = 0;
        if(count($input['degrees']) < 2 && $input['degrees'][0] == '1' || count($input['degrees']) < 2 && $input['degrees'][0] == '2') {
            $result_heading =  Message::$not_qualified_heading_one_selected;
            $data = compact('result_heading', 'result_message1', 'result_message2', 'flag');
            return redirect()->route('calculator-result')
                ->with('data', $data);

        }
        else if(count($input['degrees']) == 2 && $input['degrees'][0] == '1' && $input['degrees'][1] == '2') {
            $result_heading =  Message::$not_qualified_heading_both_selected;
            $data = compact('result_heading', 'result_message1', 'result_message2', 'flag');
            return redirect()->route('calculator-result')
                 ->with('data', $data);
        }
        else if((count($input['degrees']) < 2 && $input['degrees'][0] != '1' || $input['degrees'][0] != '2') || (count($input['degrees']) == 2 && $input['degrees'][1] != '1' && $input['degrees'][1] != '2') || (count($input['degrees']) > 2)) {
            if(count($input['language']) == 1 && $input['language'][0] == '3'){
                $result_heading = Message::$not_qualified_heading_lacking_language;
                $data = compact('result_heading', 'result_message1', 'result_message2', 'flag');
                return redirect()->route('calculator-result')
                    ->with('data', $data);
            }
            else if((count($input['language']) == 1 && $input['language'][0] != '3') || (count($input['language']) > 1)){
                if($input['lang_level'][0] == 'A1' || $input['lang_level'][0] == 'A2') {
                    $result_heading = Message::$not_qualified_heading_need_improvement;
                    $flag = 1;
                    $data = compact('result_heading', 'result_message1', 'result_message2', 'flag');
                    return redirect()->route('calculator-result')
                        ->with('data', $data);
                }
                if(isset($input['lang_level'][1])) {
                    if($input['lang_level'][1] == 'A1' || $input['lang_level'][1] == 'A2') {
                        $result_heading = Message::$not_qualified_heading_need_improvement;
                        $flag = 1;
                        $data = compact('result_heading', 'result_message1', 'result_message2', 'flag');
                        return redirect()->route('calculator-result')
                            ->with('data', $data);
                    }
                }
            }
        }
        if($input['experience'][0] != 'No') {
            $higher_edu_years = (int)$input['experience_years'][0];
            if($higher_edu_years >= 3) {
                $points = 2;
            }
            else if($higher_edu_years > 0 && $higher_edu_years < 3) {
                $points = 1;
            }
            if(isset($input['experience'][1])) {
                $further_edu_years = (int)$input['experience_years'][1];
                if($further_edu_years >= 3) {
                    $points += 2;
                }
                else if($further_edu_years > 0 && $further_edu_years < 3) {
                    $points += 1;
                }
            }  
        }
        if($input['references'] != 'No') {
            $references_count = (int)$input['references_count'];
            if($references_count >= 2) {
                $points += 2;
            }
            else if($references_count > 0 && $references_count < 2) {
                $points += 1;
            }
        }
        if($input['publications'] != 'No') {
            $publication_counts_1 = (int)$input['publication_counts'][0];
            if($publication_counts_1 >= 2) {
                $points += 2;
            }
            else if($publication_counts_1 > 0 && $publication_counts_1 < 2) {
                $points += 1;
            }
            if(isset($input['publication_names'][1])) {
                $publication_counts_2 = (int)$input['publication_counts'][1];
                if($publication_counts_2 >= 2) {
                    $points += 2;
                }
                else if($publication_counts_2 > 0 && $publication_counts_2 < 2) {
                    $points += 1;
                }
            }
            if(isset($input['publication_names'][2])) {
                $publication_counts_3 = (int)$input['publication_counts'][2];
                if($publication_counts_3 >= 2) {
                    $points += 2;
                }
                else if($publication_counts_3 > 0 && $publication_counts_3 < 2) {
                    $points += 1;
                }
            }
        }
        if($input['workshops'] != 'No') {
            $workshops_count = (int)$input['workshops_count'];
            if($workshops_count >= 2) {
                $points += 2;
            }
            else if($workshops_count > 0 && $workshops_count <2) {
                $points += 1;
            }
        }       
        if($points >= 8) {
            $result_heading = Message::$qualified_heading_very_strong;
            $flag = 1;
            $data = compact('result_heading', 'result_message1', 'result_message2', 'flag');
        }
        else if($points > 0 && $points <= 7) {
            $result_heading = Message::$qualified_heading_strong;
            $flag = 1;
            $data = compact('result_heading', 'result_message1', 'result_message2', 'flag');
        }
        else if($points == 0) {
            $result_heading =  Message::$qualified_heading_average;
            $flag = 1;
            $data = compact('result_heading', 'result_message1', 'result_message2', 'flag');
        }
        // Post/redirect/get, like the early-exit branches above: the result page reads 'data' from the session.
        return redirect()->route('calculator-result')
            ->with('data', $data);
        }

    public function showCalculatorResult(){
        // The result only exists as flashed session data from checkChance(); without it there is nothing to show.
        if (! session()->has('data')) {
            return redirect()->route('calculator');
        }
        $texts = $this->getTexts('calculator-result');
        return view('calculator-result')
            ->with('texts', $texts);
    }
}
