<?php

namespace App\Http\Controllers\Admin\Role;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Contracts\Role as ContractsRole;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    function index()
    {
        // تعريف guards
        $guards = [
            'المستخدم'   => 'web',
            'المستقل'    => 'freelancer',
            'المسؤول'    => 'admin',
        ];

        $permissions = Permission::all()->groupBy('guard_name');
        // $guards = config('app.guards');
        return view('admin.roles.index', compact('permissions', 'guards'));
    }


    function getdata(Request $request)
    {

        $users = Role::query();
        return DataTables::of($users)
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
                $data_attr .= 'data-email="' . $qur->email . '" ';

                $action = '';
                $action .= '<div class="d-flex align-items-center gap-3 fs-6">';

                $action .= '<a ' . $data_attr . ' data-bs-toggle="modal" data-bs-target="#edit-modal" class="text-warning update_btn" data-bs-toggle="tooltip" data-bs-placement="bottom" title="" data-bs-original-title="Edit info" aria-label="Edit"><i class="bi bi-pencil-fill "></i></a>';

                $action .= '<a data-id="' . $qur->id . '"  
                    data-url="' . route("admin.role.delete", $qur->id) . '" 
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
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'guard' => 'required|string|in:web,freelancer,admin',
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        // استخدام البيانات بعد التحقق
        $permissions = $validated['permissions'] ?? [];

        $role = Role::firstOrCreate([
            'name' => $validated['name'],
            'guard_name' => $validated['guard'],
        ]);

        foreach ($permissions as $permId) {
            $permission = Permission::find($permId);
            if ($permission) {
                $role->givePermissionTo($permission);
            }
        }
    }



    function update(Request $request)
    {
        $request->validate([
            'id'          => 'required|integer|exists:roles,id',
            'name'        => 'required|string|max:255|unique:roles,name,' . $request->id,
            'guard'       => 'required|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $role = Role::findOrFail($request->id);

        // تحديث بيانات الدور
        $role->update([
            'name'       => $request->name,
            'guard_name' => $request->guard,
        ]);

        // تحديث الصلاحيات (sync)
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        } else {
            $role->syncPermissions([]); // لو ما فيه صلاحيات
        }

        return response()->json(['success' => true]);
    }

    
    public function delete(Request $request)
    {
        $role = Role::findOrFail($request->id);
        $role->delete();

        return response()->json(['success' => true]);
    }
}
