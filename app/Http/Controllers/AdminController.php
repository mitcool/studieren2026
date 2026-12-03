<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginPinEmail;

use Auth;
use Session;
use Carbon\Carbon;

use App\Models\User;
use App\Models\Program;
use App\Models\Text;
use App\Models\Faq;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\FactCategory;
use App\Models\PressReleaseCategory;
use App\Models\Testimonial;
use App\Models\MetaText;

use App\Http\Requests\TestimonialRequest;
use App\Http\Requests\ProgramRequest;
use App\Http\Requests\LoginRequest;

class AdminController extends Controller
{
    
    public function adminLogin(){
        if(Auth::user()){
            return redirect()->route('dashboard');
        }
    	return view('admin.login');
    }

    // Two-step login: a correct password only sends a 6-digit PIN by email.
    // The user is logged in after the PIN is confirmed (see verifyLoginPin).
    const LOGIN_PIN_MINUTES = 10;
    const LOGIN_PIN_MAX_ATTEMPTS = 5;

    public function postLogin(LoginRequest $request){
        $credentials = $request->only('email', 'password');
        if (Auth::validate($credentials)) {
            $user = User::where('email', $request->input('email'))->first();
            $this->sendLoginPin($user, $request->boolean('remember'));
            return redirect()->route('login-pin')->with('success_message','A 6-digit code has been sent to your email.');
        }
        return redirect("login")->withInput($request->only('email', 'remember'))->with('error_message','Login details are not valid');
    }

    public function loginPinForm(){
        if(Auth::user()){
            return redirect()->route('dashboard');
        }
        if(!session()->has('login_pin.user_id')){
            return redirect()->route('login');
        }
        return view('admin.login-pin', ['email' => $this->maskEmail(User::find(session('login_pin.user_id'))?->email)]);
    }

    public function verifyLoginPin(Request $request){
        $request->validate(['pin' => 'required|digits:6']);

        $pending = session('login_pin');
        if(!$pending || empty($pending['user_id'])){
            return redirect()->route('login')->with('error_message','Your login session has expired. Please log in again.');
        }

        if(now()->timestamp > $pending['expires_at']){
            session()->forget('login_pin');
            return redirect()->route('login')->with('error_message','The code has expired. Please log in again.');
        }

        if(!password_verify($request->input('pin'), $pending['pin_hash'])){
            $attempts = $pending['attempts'] + 1;
            if($attempts >= self::LOGIN_PIN_MAX_ATTEMPTS){
                session()->forget('login_pin');
                return redirect()->route('login')->with('error_message','Too many wrong codes. Please log in again.');
            }
            session()->put('login_pin.attempts', $attempts);
            return redirect()->route('login-pin')->with('error_message','The code is not valid.');
        }

        session()->forget('login_pin');
        Auth::loginUsingId($pending['user_id'], $pending['remember']);
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function resendLoginPin(){
        $pending = session('login_pin');
        $user = $pending ? User::find($pending['user_id']) : null;
        if(!$user){
            return redirect()->route('login')->with('error_message','Your login session has expired. Please log in again.');
        }
        $this->sendLoginPin($user, $pending['remember']);
        return redirect()->route('login-pin')->with('success_message','A new code has been sent to your email.');
    }

    private function sendLoginPin(User $user, bool $remember){
        $pin = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        session()->put('login_pin', [
            'user_id' => $user->id,
            'pin_hash' => password_hash($pin, PASSWORD_BCRYPT),
            'expires_at' => now()->addMinutes(self::LOGIN_PIN_MINUTES)->timestamp,
            'attempts' => 0,
            'remember' => $remember,
        ]);
        Mail::to($user->email)->send(new LoginPinEmail($pin, self::LOGIN_PIN_MINUTES));
    }

    private function maskEmail(?string $email){
        if(!$email || !str_contains($email, '@')){
            return null;
        }
        [$name, $domain] = explode('@', $email, 2);
        return substr($name, 0, 1).str_repeat('*', max(strlen($name) - 1, 2)).'@'.$domain;
    }

    public function forgotPassword(){
        if(Auth::user()){
            return redirect()->route('dashboard');
        }
        return view('admin.forgot-password');
    }

    public function sendResetLink(Request $request){
        $request->validate(['email' => 'required|email']);

        Password::sendResetLink($request->only('email'));

        // Same message whether or not the email exists, so accounts can't be enumerated
        return redirect()->back()->with('success_message','If this email is registered, a password reset link has been sent.');
    }

    public function resetPasswordForm(Request $request, $token){
        return view('admin.reset-password',['token' => $token,'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request){
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email','password','password_confirmation','token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => password_hash($password,PASSWORD_BCRYPT),
                    'remember_token' => Str::random(60),
                ])->save();
                event(new PasswordReset($user));
            }
        );

        if($status === Password::PASSWORD_RESET){
            return redirect()->route('login')->with('success_message','Your password has been reset. You can now log in.');
        }
        return redirect()->back()->withInput($request->only('email'))->with('error_message',__($status));
    }

    public function logout(){
    	Auth::logout();
    	return redirect()->route('welcome');
    }

    public function adminDashboard(){
    	return view('admin.dashboard');
    }

    public function adminPrograms(){
    	$programs = Program::all();
        $testimonials = Testimonial::all();
    	return view('admin.programs',compact('programs','testimonials'));
	}

	public function addProgram(ProgramRequest $request){
 		$picture = time().'.'.$request->file('picture')->getClientOriginalExtension();
        $request->file('picture')->move(public_path('images/programs'),$picture);
		Program::insert([
			'name_en'=>$request->name_en,	
			'name_de' =>$request->name_de,	
			'short_description_en' =>$request->short_description_en,
			'short_description_de' =>	$request->short_description_de,
			'long_description_en' =>$request->long_description_en,	
			'long_description_de' =>	$request->long_description_de,
			'slug' =>Str::slug($request->name_en,'-'),
			'picture' => $picture,
            'text_position' => $request->text_position
		]);

        return redirect()->back()->with('success_message','Program added successfully');
	}

	public function adminEditProgram($program_id){
		$program = Program::find($program_id);
		return view('admin.edit-program',compact('program'));
	}

	public function editProgram(ProgramRequest $request,$program_id){
        if($request->hasFile('picture')){
            $old_picture = Program::find($program_id)->picture;
            try {
              unlink(public_path("images/programs").'/'.$old_picture);
            } catch (\Exception $e) {
                info($e->getMessage());
            }
            $picture = time().'.'.$request->file('picture')->getClientOriginalExtension();
            $request->file('picture')->move(public_path('images/programs'),$picture);
            Program::where('id',$program_id)->update(['picture' => $picture]);
        }
 		
		Program::where('id',$program_id)->update([
			'name_en'=>$request->name_en,	
			'name_de' =>$request->name_de,	
			'short_description_en' => $request->short_description_en,
			'short_description_de' => $request->short_description_de,
			'long_description_en' =>$request->long_description_en,	
			'long_description_de' =>	$request->long_description_de,
			'slug' =>Str::slug($request->name_en,'-'),
            'text_position' => $request->text_position
		]);
		return redirect()->back()->with('success_message','Program updated successfully');
	}

	public function deleteProgram($program_id){
        $old_picture = Program::find($program_id)->picture;
        try {
          unlink(public_path("images/programs").'/'.$old_picture);
        } catch (\Exception $e) {
            info($e->getMessage());
        }
		Program::find($program_id)->delete();
		return redirect()->route('admin-programs')->with('success_message','Program deleted successfully');
	}

    public function createTestimonial(TestimonialRequest $request){
        $picture = time().'.'.$request->file('picture')->getClientOriginalExtension();
        $input = $request->validated();
        Testimonial::insert([
            "name" => $input['name'],
            "position" => $input['position'],
            "content" => $input['content'],
            "picture" =>  $picture
        ]);
        $request->file('picture')->move(public_path('images/testimonials'),$picture);
        return redirect()->back()->with('success_message','Testimonial Added Successfully');
    }

    public function deleteTestimonial($testimonial_id){
        $old_picture = Testimonial::find($testimonial_id)->picture;
         try {
          unlink(public_path("images/testimonials").'/'.$old_picture);
        } catch (\Exception $e) {
            info($e->getMessage());
        }
        Testimonial::find($testimonial_id)->delete();
        return redirect()->back()->with('success_message','Testimonial deleted successfully');
    }

    public function adminCalculator(){
        $texts = Text::where('page','calculator')->orWhere('page','calculator-result')->get();
        return view('admin.calculator',compact('texts'));
    }

	public function adminProfessorship(){
		$texts = $this->getTexts('professorship');
		return view('admin.professorship',compact('texts'));
	}

	public function adminLegal(){
        $texts = $this->getTexts('legal');
		return view('admin.legal',compact('texts'));
	}

    public function adminLegalTexts(){
        $texts = Text::where('page','imprint')->orWhere('page','terms')->orWhere('page','privacy')->orWhere('page','accessibility')->get();
        return view('admin.legal-texts',compact('texts'));
    }

    public function showMetaTexts(){
        $pages = MetaText::all();
        return view('admin.meta-texts',compact('pages'));
    }

    public function saveMetaTexts(Request $request){

        MetaText::where('page',$request->page)->update([
            'title'   =>  $request->title,  
            'title_de'  =>  $request->title_de,  
            'keywords'  =>  $request->keywords, 
            'keywords_de'  =>  $request->keywords_de,   
            'description'  =>  $request->description,
            'description_de' =>  $request->description_de
        ]);

        return redirect()->back()->with('success_message','Meta texts saved successfully');
    }

    public function adminNewsCategories(){
        $news_categories = NewsCategory::all();
        return view('admin.news-categories')
            ->with('news_categories',$news_categories);
    }

    public function createNewsCategory(Request $request){
        NewsCategory::insert(['name_en'=>$request->name_en,'name_de'=>$request->name_de]);   
        return redirect()->back()->with('success_message','News Category added successfully');
    }

    public function editNewsCategory(Request $request,$news_category_id){
        NewsCategory::where('id',$news_category_id)->update([
            'name_en'=>$request->name_en,
            'name_de'=>$request->name_de
        ]); 
        return redirect()->back()->with('success_message','News Category updated successfully');
    }

    public function deleteNewsCategory($news_category_id){
        NewsCategory::find($news_category_id)->delete();
        return redirect()->back()->with('success_message','News Category deleted successfully');
    }

    public function adminFactCategories(){
        $fact_categories = FactCategory::all();
        return view('admin.fact-categories')
            ->with('fact_categories',$fact_categories);
    }

    public function createFactCategory(Request $request){
        FactCategory::insert(['name_en'=>$request->name_en,'name_de'=>$request->name_de]);
        return redirect()->back()->with('success_message','Fact Category added successfully');
    }

    public function editFactCategory(Request $request,$fact_category_id){
        FactCategory::where('id',$fact_category_id)->update([
            'name_en'=>$request->name_en,
            'name_de'=>$request->name_de
        ]);
        return redirect()->back()->with('success_message','Fact Category updated successfully');
    }

    public function deleteFactCategory($fact_category_id){
        FactCategory::find($fact_category_id)->delete();
        return redirect()->back()->with('success_message','Fact Category deleted successfully');
    }

    public function adminPressReleaseCategories(){
        $press_release_categories = PressReleaseCategory::all();
        return view('admin.press-release-categories')
            ->with('press_release_categories',$press_release_categories);
    }

    public function createPressReleaseCategory(Request $request){
        PressReleaseCategory::insert(['name_en'=>$request->name_en,'name_de'=>$request->name_de]);
        return redirect()->back()->with('success_message','Press Release Category added successfully');
    }

    public function editPressReleaseCategory(Request $request,$press_release_category_id){
        PressReleaseCategory::where('id',$press_release_category_id)->update([
            'name_en'=>$request->name_en,
            'name_de'=>$request->name_de
        ]);
        return redirect()->back()->with('success_message','Press Release Category updated successfully');
    }

    public function deletePressReleaseCategory($press_release_category_id){
        PressReleaseCategory::find($press_release_category_id)->delete();
        return redirect()->back()->with('success_message','Press Release Category deleted successfully');
    }

	public function adminFaq(){
		$faqs = Faq::all();
		return view('admin.faq')
			->with('faqs', $faqs);
	}

	public function addFaq(Request $request){
		$validatedData = $request->validate([
	        "question" => "required",
			"answer" => "required"
        ]);
        Faq::insert([
        	"question" => $request->question,
			"answer" => $request->answer
        ]);
        return redirect()->back()->with('success_message','FAQ added successfully');
	}

	public function editFaq(Request $request, $faq_id){
		$request->validate([
			"question" => "required",
			"answer" => "required"
		]);
		Faq::findOrFail($faq_id)->update([
			"question" => $request->question,
			"answer" => $request->answer
		]);
		return redirect()->back()->with('success_message','FAQ updated successfully');
	}

	public function deleteFaq(Request $request){
		$request->validate([
			"faq_id" => "required|integer|exists:faqs,id"
		]);
		Faq::where('id', $request->faq_id)->delete();
		return redirect()->back()->with('success_message','FAQ deleted successfully');
	}

	public function changeText(Request $request){
		$ids = $request->ids;
		$texts_en = $request->texts_en;
		$texts_de = $request->texts_de;

		for ($i=0; $i < count($ids); $i++) { 
			Text::where('id',$ids[$i])->update([
				'text_en' => $texts_en[$i],
				'text_de' => $texts_de[$i],

			]);
		}
		return redirect()->back()->with('success_message','Text updated successfully');;
	}

    public function changePassword(){
        return view('admin.change-password');
    }

    public function changePasswordPost(Request $request){
        if(password_verify($request->old_password,Auth::user()->password)){
            if($request->new_password == $request->confirm_password){
                User::where('id',Auth::user()->id)->update(['password' => password_hash($request->new_password,PASSWORD_BCRYPT)]);
                return redirect()->back()->with('success_message','Password updated successfully');
            }
            else{
                return redirect()->back()->with('error_message','Passwords don\'t match');
            }
        }
        else{
           return redirect()->back()->with('error_message','Old password incorrect');
        }
    }
}
