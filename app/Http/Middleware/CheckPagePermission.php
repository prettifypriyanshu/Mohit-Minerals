<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckPagePermission
{
    public function handle(Request $request, Closure $next, $pageId, $permission)
    {
        if (!Session::has('loginID')) {
            return redirect('/mohit-minerals-admin/login');
        }
        // Super admin: loginID 1 has all permissions
        if ((int) Session::get('loginID') === 1) {
            return $next($request);
        }
        $allowed = DB::table('mst_pageuserpermission')
            ->where('PageID', (int) $pageId)
            ->where('RoleID', (int) Session::get('loginID'))
            ->where('ActiveStatus', 1)
            ->where($permission, 1)
            ->exists();

        if (!$allowed) {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
        return $next($request);
    }
}
