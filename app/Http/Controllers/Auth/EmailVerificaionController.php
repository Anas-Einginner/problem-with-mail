<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Notifications\ResendEmailNotification;
use App\Notifications\VerifyEmailNotification;        // ← واستيراد الـ Notification
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailVerificaionController extends Controller
{
    function verify(Request $request, $guard)
    {
        $token = $request->query('token');
        $guard = request()->route('guard');
        $provider = config("auth.guards.$guard.provider");
        $modalClass = config("auth.providers.$provider.model");
        $user = $modalClass::where('verification_token', $token)->first();
        $sendAt = Carbon::parse($user->verification_token_send_at);
        if (Carbon::now()->diffInHours($sendAt) > 24) {
            return 'انتهت صلاحية رابط التحقق من البريد الإلكتروني';
        }


        $user->update([
            'verification_token' => null,
            'verification_token_send_at' => null,
            'email_verified_at' => now(),
        ]);
        return 'تمت التحقق من البريد بنجاح';
    }

        // دالة الإرسال الأولي موجودة من قبل في Fortify أو غيره،
    // هذه دالة الإعادة:
//   function resend(Request $request)
// {
//     $guard = $request->route('guard');
//     $user  = Auth::guard($guard)->user();

//     // إن كان مفعَّلًا أصلاً، عدّ إلى داشبورد
//     if ($user->email_verified_at) {
//         return redirect()->route($guard . '.dashboard');
//     }

//     // 1. أنشئ توكين جديد
//     $token = bin2hex(random_bytes(32));

//     $user->update([
//         'verification_token'=> $token,
//         'verification_token_send_at' => now(),
//     ]);

//     // 2. أرسل Notification مخصصة
//     $user->notify(new ResendEmailNotification ($token, $guard));

//     // 3. عدّ إلى الصفحة مع فلاش ميسيج
//     return back()->with('status', 'verification-link-sent');
// }


}
