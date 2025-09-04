<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\VerfiyEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    function indexLogin(Request $request)
    {
        $guard = $request->route('guard');
        return view("auth.login", ['guard' => $guard]);
    }

    function login(Request $request)
    {
        $guard = $request->route('guard') ?? 'web';
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8']
        ]);
        // قائمة الغاردات بالترتيب (اختَر الترتيب المناسب لك)
            if (Auth::guard($guard)->attempt($data, $request->filled('remember'))) {
                // وجّه المستخدم لداشبورد الغارد اللي دخل من خلاله
                return redirect()->route("{$guard}.dashboard");
            }
        
        $request->session()->regenerate();


        return redirect()->back();
    }
    // function confirm(Request $request)
    // {
    // $guard = $request->route('guard') ?? null; // إذا ما في guard يوقف عند null
    // return view('auth.confirm', compact('guard'));
    // }

    // public function logout(Request $request)
    // {
    //     // قراءة اسم الـ guard من الرابط أو من الطلب
    //     $guard = $request->route('guard');

    //     // تسجيل الخروج من الـ guard المحدد
    //     Auth::guard($guard)->logout();

    //     // حذف الجلسة
    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     // إعادة التوجيه لصفحة تسجيل الدخول الخاصة بالـ guard
    //     return redirect()->route($guard . '.login');
    // }
    // public function logout(Request $request)
    // {
    //     $guard = $request->route('guard'); // مُعرّف من {guard} في الروت

    //     // تحقّق أمان بسيط
    //     if (! in_array($guard, ['admin', 'freelancer', 'user'])) {
    //         abort(404);
    //     }

    //     // تسجيل الخروج من الـ guard المطلوب
    //     Auth::guard($guard)->logout();

    //     // تنظيف الجلسة
    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     // إعادة التوجيه لصفحة تسجيل الدخول الخاصة بنفس الـ guard
    //     return redirect()
    //         ->route('guard.login', ['guard' => $guard]);
    // }



    function indexRegister(Request $request)
    {
        $guard = $request->route('guard');
        return view('auth.register', compact('guard'));
    }

    function register(Request $request)
    {
        $guard = $request->route('guard');
        $provider = config("auth.guards.$guard.provider");
        $modelClass = config("auth.providers.$provider.model");
        $token = Str::random();
        $user = $modelClass::create([
            'name' => $request->fullname,
            'email' => $request->email,
            'password' => $request->password,
            'verification_token' => $token,
            'verification_token_sent_at' => now(),
        ]);

        $user->notify(new VerfiyEmailNotification($token, $guard));
        // كانت auth
        return redirect()->route('' . $guard . '.login')->with('status', 'تم إنشاء الحساب بنجاح. يرجى التحقق من بريدك الإلكتروني لتفعيل الحساب.');
    }





    function dashboard(Request $request)
    {
        $guard = $request->route('guard');
        return view($guard . '.dashboard', compact('guard'));
        // return view('dashboard', compact('guard'));

    }



    public function indexForgetPassword(Request $request)
    {
        $guard = $request->route('guard');
        return view('auth.forget-password', compact('guard'));
    }

    public function forgetPassword(Request $request)
    {
        $guard = $request->route('guard');
        $request->validate(['email' => 'required|email']);

        // تعيين broker حسب الguard
        $broker = $this->getPasswordBroker($guard);

        $status = Password::broker($broker)->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }


    public function showResetForm(Request $request, $token = null)
    {
        $guard = $request->route('guard');
        $email = $request->query('email');

        return view('auth.reset-password', compact('guard', 'token', 'email'));
    }



    public function resetPassword(Request $request)
    {

        // dd($request->all());
        $guard = $request->route('guard');


        $broker = $this->getPasswordBroker($guard);

        $status = Password::broker($broker)->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route("$guard.login")->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    // Helper method لتحديد broker حسب guard
    protected function getPasswordBroker($guard)
    {
        return match ($guard) {
            'admin' => 'admins',
            'freelancer' => 'freelancers',
            default => 'users',
        };
    }
    function logout(Request $request)
    {
        $guard = $request->route('guard');
        Auth::guard($guard)->logout();
        // 3) إبطال الجلسة وتجديد التوكن
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("$guard.login");
    }
}
