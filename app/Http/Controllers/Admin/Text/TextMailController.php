<?php

namespace App\Http\Controllers\Admin\Text;

use App\Events\TextRequested;
use App\Http\Controllers\Controller;
use App\Jobs\SendTextMailNotification;
use App\Models\Admin;
use App\Models\Freelancer;
use App\Models\TextMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class TextMailController extends Controller
{
    // function index()
    // {
    //     return view('admin.texts.index');
    // }

    // function store(Request $request)
    // {
    //     $request->validate([
    //         'text' => 'required|string|min:5|max:1000',
    //     ]);
    //     $textMail = TextMail::create([
    //         'text' => $request->text,
    //     ]);

    //     TextRequested::dispatch($textMail);

    //     return 'تمت المهمة بنجاح';
    // }



    private function resolveModel(string $type): string
    {
        return match ($type) {
            'admins'      => Admin::class,
            'freelancers' => Freelancer::class,
            'users'       => User::class,
            default       => abort(404, 'Invalid type'),
        };
    }

    public function index(string $type)
    {
        return view('admin.texts.index', compact('type'));
    }

    public function getdata(string $type)
    {
        $model = $this->resolveModel($type);
        $query = $model::query();

        // استثناء المدير الحالي من القائمة
        if ($type === 'admins' && auth('admin')->check()) {
            $query->where('id', '!=', auth('admin')->id());
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request, string $type)
    {

   $request->validate([
            'text' => 'required|string|max:1000',
        ]);

        // خزّن الرسالة فقط
        $textMail = TextMail::create([
            'text' => $request->text,
        ]);

        // جيب الموديل المناسب (Admins/Users/Freelancers)
        $model = $this->resolveModel($type);

        // كل المستلمين
        $recipients = $model::all();

        foreach ($recipients as $recipient) {
            // ابعت Notification بس، ما في داعي تخزن user_id أو type
            $recipient->notify(new \App\Notifications\TextCreatedNotification($textMail));
        }

        return response()->json(['success' => 'تم إرسال الرسالة إلى جميع ' . $type]);
    }




}
