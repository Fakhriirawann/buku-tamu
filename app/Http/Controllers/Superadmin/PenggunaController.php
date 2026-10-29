<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Menu;
use App\Models\Permission;
use App\Models\UserPermission;
use App\Models\MenuPermission;
use Illuminate\Support\Facades\Auth;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = User::where('role', 'admin')
            ->with([
                'permissions.menuPermission.menu',
                'permissions.menuPermission.permission'
            ])
            ->get();

        $menus = Menu::all();
        $permissions = Permission::all();

        return view('superadmin.pengguna', [
            'title' => 'Pengguna',
            'active' => 'Index',
            'pengguna' => $pengguna,
            'user' => Auth::user(),
            'menus' => $menus,
            'permissions' => $permissions,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        // Buat user baru
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'admin',
        ]);

        // Assign permission (kalau ada)
        if ($request->has('permissions')) {
            foreach ($request->permissions as $menuId => $permIds) {
                foreach ($permIds as $permId) {
                    $menuPermission = MenuPermission::where('menu_id', $menuId)
                        ->where('permission_id', $permId)
                        ->first();

                    if ($menuPermission) {
                        UserPermission::create([
                            'user_id' => $user->id,
                            'menu_permission_id' => $menuPermission->id,
                        ]);
                    }
                }
            }
        }

        return redirect()->back()->with('success', 'Pengguna berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update($request->only(['name', 'username', 'email']));

        UserPermission::where('user_id', $user->id)->delete();

        if ($request->has('permissions')) {
            foreach ($request->permissions as $menuId => $permIds) {
                foreach ($permIds as $permId) {
                    $menuPermission = MenuPermission::where('menu_id', $menuId)
                        ->where('permission_id', $permId)
                        ->first();

                    if ($menuPermission) {
                        UserPermission::create([
                            'user_id' => $user->id,
                            'menu_permission_id' => $menuPermission->id,
                        ]);
                    }
                }
            }
        }

        return redirect()->back()->with('success', 'Pengguna berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $pengguna = User::findOrFail($id);

        $pengguna->delete();

        return redirect()->back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
