<?php

namespace App\Http\Controllers\Admin\Permissions;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class PermissionController extends Controller
{
    function index()
    {
        $models = config('app.models');
        $guards = config('app.guards');

        // dd($guards, $models);
        return view('admin.permissions.index', compact('models', 'guards'));
    }

    function getdata(Request $request)
    {

        $users = Permission::query();
        return DataTables::of($users)
            ->filter(function ($qur) use ($request) {
                if ($request->get('name')) {
                    // like %...% , %.. , ..%
                    $qur->where('name', 'like', '%' .  $request->get('name') . '%');
                }

                if ($request->get('description')) {
                    $qur->where('description', 'like', '%' .  $request->get('description') . '%');
                }


                if ($request->get('guard_name')) {
                    $qur->where('guard_name', 'like', '%' . $request->get('guard_name') . '%');
                }
            })
            ->addIndexColumn()
            ->addColumn('desc', function ($qur) {
                return  $qur->description;
            })
            ->addColumn('guard', function ($qur) {
                return __($qur->guard_name);
            })
            ->addColumn('action', function ($qur) {
                $data_attr = ' ';
                $data_attr .= 'data-id="' . $qur->id . '" ';
                $data_attr .= 'data-name="' . $qur->name . '" ';
                $data_attr .= 'data-description="' . $qur->description . '" ';
                $data_attr .= 'data-guard="' . $qur->guard_name . '" ';
                $data_attr .= 'data-model="' . $qur->model . '" ';


                $action = '';
                $action .= '<div class="d-flex align-items-center gap-3 fs-6">';

                $action .= '<a ' . $data_attr . ' data-bs-toggle="modal" data-bs-target="#edit-modal" class="text-warning update_btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Edit info" aria-label="Edit"><i class="bi bi-pencil-fill "></i></a>';

                $action .= '<a data-id="' . $qur->id . '"  
                    data-url="' . route("admin.permission.delete", $qur->id) . '" 
                    class="text-danger delete_btn" 
                    data-bs-toggle="tooltip" 
                    data-bs-placement="bottom" 
                    title="Delete" 
                    aria-label="Delete">
                    <i class="bi bi-trash-fill"></i>
                </a>';

                $action .= '</div>';

                return $action;
            })
            ->rawColumns(['action', 'desc', 'guard'])
            ->make(true);
    }


    function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'regex:/^[\s\w-]*$/', 'alpha_dash', 'min:3', 'max:15'],
            'model' => 'required|string',
            'description' => 'required|string',
            'guard' => 'required|string',
        ]);


        $permName = strtolower(class_basename($request->model) . '.' . $request->name);
        $permission = Permission::firstOrCreate([
            'name' => $permName,
            'description' => $request->description,
            'guard_name' => $request->guard,
        ]);


        return response()->json();
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'   => 'required|integer|exists:permissions,id',
            'name' => 'required|string|max:255|unique:permissions,name,' . $request->id . ',id,guard_name,' . $request->guard,
            'guard' => 'required|string',
            'model' => 'required|string',
            'description' => 'nullable|string|max:255',
        ]);


        $permission = Permission::findOrFail($request->id);

        $permission->update([
            'name'        => $request->name,
            'description' => $request->description,
            'guard_name'  => $request->guard, // اسم العمود في spatie
            'model'       => $request->model,
        ]);

        return response()->json(['success' => true]);
    }



    public function delete(Request $request)
    {
        $permission = Permission::findOrFail($request->id);
        $permission->delete();

        return response()->json(['success' => true]);
    }
}
