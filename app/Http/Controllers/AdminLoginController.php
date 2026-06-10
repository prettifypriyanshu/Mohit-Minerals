<?php

namespace App\Http\Controllers;

use App\Models\AdminLoginModel;
use App\Models\BlogModel;
use App\Models\ServiceModel;
use App\Models\AdminPagesModel;
use App\Models\PageUserPermission;
use App\Models\ContactModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class AdminLoginController extends Controller
{
    public function index()
    {
        if (Session::has('loginID')) {
            return redirect('/mohit-minerals-admin/home');
        } else {
            return view('BackEndPanel.index');
        }
    }
    public function LoginCheck(Request $request)
    {
        //dd($request);
        $request->validate(
            [
                'username' => 'required',
                'password' => 'required'
            ]
        );
        // try
        // {
        // $AdminLoginModel = new AdminLoginModel();
        // $AdminLoginModel->UserName = $request['username'];
        // $AdminLoginModel->Passwords = $request['password'];
        // $AdminLoginModel->ActiveStatus = 1;
        // $AdminLoginModel->UpdatedBy = $request['username'];
        // $AdminLoginModel->save();
        $user = AdminLoginModel::where('UserName', $request['username'])->where('Passwords', $request['password'])->first();
        if ($user) {
            $loginID = $user->loginID;
            $AdminLoginModel = AdminLoginModel::findOrFail($loginID);
            $AdminLoginModel->LastLoginDate = date('Y-m-d H:i:s');
            $AdminLoginModel->save();

            $firstLetterFirstName = substr($user->FullName, 0, 1);
            // Find the position of the space
            $spacePosition = strpos($user->FullName, ' ');
            // Get the first letter of the last name
            $firstLetterLastName = substr($user->FullName, $spacePosition + 1, 1);
            // Combine the first letters
            $firstLetters = $firstLetterFirstName . $firstLetterLastName;

            $request->session()->put('loginID', $user->loginID);
            $request->session()->put('UserName', $user->UserName);
            $request->session()->put('FullName', $user->FullName);
            $request->session()->put('NameKeywords', $firstLetters);
            $request->session()->put('EmailID', $user->EmailID);
            $request->session()->put('PhoneNo', $user->PhoneNumber);
            $request->session()->put('ProfileImage', $user->ProfileImage);


            $request->session()->put('loginID', $user->loginID);
            $request->session()->put('UserName', $user->UserName);
            return redirect('/mohit-minerals-admin/home');
        } else {
            return back()->with('fail', 'Incorrcet username or password');
        }
        // }
        // catch (Exception $e) {
        //     print_r($e);
        // }
    }
    public function AdminDashboardData()
    {
        if (Session::has('loginID')) {
            $TotalEnquiryRows = ContactModel::count();
            $TotalCareerNotRead = ContactModel::count();
            $TotalBlogRows = BlogModel::count();
            $TotalProjectRows = ServiceModel::count();
            $Contact = ContactModel::orderBy('PostedDate', 'desc')->take(5)->get();
            return view(
                'BackEndPanel.home',
                [
                    'TotalEnquiryRows' => $TotalEnquiryRows,
                    'TotalCareerNotRead' => $TotalCareerNotRead,
                    'Contact' => $Contact,
                    'TotalBlogRows' => $TotalBlogRows,
                    'TotalProjectRows' => $TotalProjectRows

                ]
            );
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function getMenu()
    {
        $roleID = session('loginID');

        if ($roleID > 1) {
            $menus = AdminPagesModel::with(['permissions' => function ($q) use ($roleID) {
                $q->where('ActiveStatus', 1)
                    ->where('ReadOnly', 1)
                    ->where('RoleID', $roleID);
            }])
                ->where('ActiveStatus', 1)
                ->where('ShowOnMenu', 1)
                ->orderBy('DisplayOrder')
                ->get()
                ->filter(function ($item) {
                    return $item->permissions->isNotEmpty();
                });
        } else {
            $menus = DB::table('mst_pagedata')
                ->select(
                    'MenuHeader',
                    'PageName',
                    'PageUrl',
                    'AddPageUrl',
                    'Icone',
                    'DisplayOrder'
                )
                ->where('ActiveStatus', 1)
                ->where('ShowOnMenu', 1)
                ->orderBy('DisplayOrder')
                ->get();
        }

        return $menus->groupBy('MenuHeader'); // 🔥 IMPORTANT
    }
    public function Logout()
    {
        if (Session::has('loginID')) {
            Session::pull('loginID');
            Session::pull('UserName');
            Session::pull('FullName');
            Session::pull('NameKeywords');
            Session::pull('EmailID');
            Session::pull('PhoneNo');
            Session::pull('ProfileImage');
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function ChangePassword()
    {
        if (Session::has('loginID')) {
            return view('BackEndPanel.ChangePassword');
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function UpdatePassword(Request $request)
    {
        if (Session::has('loginID')) {
            $request->validate(
                [
                    'oldPassword' => 'required',
                    'newPassword' => 'required|min:6|confirmed',
                    'newPassword_confirmation' => 'required|min:6'
                ]
            );
            $updatePassword = AdminLoginModel::where('Passwords', $request['oldPassword'])->where('loginID', Session::get('loginID'))->where('ActiveStatus', 1)->first();
            if (!$updatePassword) {
                return back()->with('fail', 'Invalid old password, Please enter corrrect old password.');
            } else {
                $updatePassword = AdminLoginModel::where('Passwords', $request['oldPassword'])->where('loginID', Session::get('loginID'))->where('ActiveStatus', 1)->update(["Passwords" => $request['newPassword']]);
                if (!$updatePassword) {
                    return back()->with('fail', 'Some Error occured, Please try again after some time.');
                } else {
                    return redirect('/mohit-minerals-admin/change-password')->with('success', 'Password changed successfully');
                }
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function ManageUserList(Request $request)
    {
        if (Session::has('loginID')) {

            $roleID = Session::get('loginID');
            if (intval($roleID) > 1) {
                return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
            }
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = $request['search'] ?? "";
            $query = AdminLoginModel::query();
            if ($ActiveStatus != "") {
                $query->where('ActiveStatus', '=', intval($ActiveStatus));
            }
            if ($search != "") {
                $query->where('UserCode', 'LIKE', "%$search%")->orWhere('FullName', 'LIKE', "%$search%")->orWhere('EmailID', 'LIKE', "%$search%")->orWhere('PhoneNumber', 'LIKE', "%$search%");
            }
            $Team = $query->Where("loginID", ">", 1)->orderBy('loginID', 'desc')->paginate($PageSize);
            return view('BackEndPanel.ManageAdminUserData', ['Team' => $Team]);
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    private function generateRandomPassword($length = 6)
    {
        return substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789'), 0, $length);
    }

    public function FillData(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/mohit-minerals-admin/login');
        }
        $roleID = Session::get('RoleID');
        if (intval($roleID) > 1) {
            return redirect('/mohit-minerals-admin/dashboard')
                ->with('fail', 'You have no permission for this action.!!');
        }
        $id = $request['UserID'] ?? "";
        $PagesModel = AdminPagesModel::orderBy('DisplayOrder', 'Asc')->get();
        // ✅ Default values
        $User = null;
        $PageUserPermission = collect(); // 🔥 IMPORTANT
        if ($id != "") {
            $User = AdminLoginModel::findOrFail($id);
            $PageUserPermission = PageUserPermission::where('RoleID', $id)->get()->keyBy('PageID');
        }
        return view('BackEndPanel.AddUpdAdminUserData', [
            'User' => $User,
            'PagesModel' => $PagesModel,
            'PageUserPermission' => $PageUserPermission
        ]);
    }

    public function SaveNewUser(Request $request)
    {
        if (!Session::has('loginID')) {
            return redirect('/mohit-minerals-admin/mohit-minerals-admin/login');
        }
        $roleID = Session::get('loginID');
        if (intval($roleID) > 1) {
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'FullName' => 'required|string',
            'EmailID' => 'required|email',
            'PhoneNumber' => 'required|digits:10',
        ]);
        // Check for duplicate user
        $existingUser = AdminLoginModel::where('UserName', $request->input('FullName'))
            ->orWhere('EmailID', $request->input('EmailID'))
            ->orWhere('PhoneNumber', $request->input('PhoneNumber'))
            ->first();
        if ($existingUser) {
            return redirect('/mohit-minerals-admin/add-upd-user-list')->with('fail', 'User already exists with same details.');
        }
        // Create new admin user
        $AdminLogin = new AdminLoginModel();
        $AdminLogin->FullName = $request->input('FullName');
        $AdminLogin->EmailID = $request->input('EmailID');
        $AdminLogin->PhoneNumber = $request->input('PhoneNumber');
        $AdminLogin->RegisterDate = now();
        $AdminLogin->LastLoginDate = null;
        $AdminLogin->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $AdminLogin->CreatedBy = Session::get('FullName') ?? 'Admin';
        $AdminLogin->CreatedOn = now();
        if ($request->hasFile('ProfileImage') && $request->file('ProfileImage')->isValid()) {
            $ProfileImageName = time() . '.' . $request->file('ProfileImage')->getClientOriginalExtension();
            $request->file('ProfileImage')->move(('BackEndImage/ProfileImage'), $ProfileImageName);
            $AdminLogin->ProfileImage = $ProfileImageName;
        }
        $AdminLogin->save();
        $userID = $AdminLogin->loginID;
        $generatedUsername = strtoupper(str_replace(' ', '.', $request->input('FullName')) . '.MM');
        $generatedPassword = $this->generateRandomPassword(6);
        $AdminLogin->UserName = $generatedUsername;
        $AdminLogin->Passwords = $generatedPassword;
        $AdminLogin->save();
        $permissions = $request->input('permission');
        if ($permissions) {
            foreach ($permissions as $pageID => $perm) {
                PageUserPermission::create([
                    'RoleID' => $userID, // or RoleID if different
                    'PageID' => $pageID,
                    'ReadOnly' => isset($perm['read']) ? 1 : 0,
                    'AddOnly' => isset($perm['add']) ? 1 : 0,
                    'ModifiedOnly' => isset($perm['edit']) ? 1 : 0,
                    'DeleteOnly' => isset($perm['delete']) ? 1 : 0,
                ]);
            }
        }

        return redirect('/mohit-minerals-admin/manage-user-list')->with('success', 'Team member profile added successfully!');
    }

    public function UpdateNewUser(Request $request, $id)
    {
        if (!Session::has('loginID')) {
            return redirect('/login');
        }
        $roleID = Session::get('loginID');
        if (intval($roleID) > 1) {
            return redirect('/dashboard')->with('fail', 'You have no permission for this action.!!');
        }
        $request->validate([
            'FullName' => 'required|string',
            'EmailID' => 'required|email',
            'PhoneNumber' => 'required|digits:10',
        ]);
        $existingUser = AdminLoginModel::where('loginID', '!=', $id)
            ->where(function ($query) use ($request) {
                $query->where('UserName', $request->input('FullName'))
                    ->orWhere('EmailID', $request->input('EmailID'))
                    ->orWhere('PhoneNumber', $request->input('PhoneNumber'));
            })
            ->first();

        if ($existingUser) {
            return redirect('/manage-user-list')->with('fail', 'User already exists with same details.');
        }
        $AdminLogin = AdminLoginModel::findOrFail($id);
        $AdminLogin->FullName = $request->input('FullName');
        $AdminLogin->EmailID = $request->input('EmailID');
        $AdminLogin->PhoneNumber = $request->input('PhoneNumber');
        $AdminLogin->UserName = $request->input('UserName');
        $AdminLogin->Passwords = $request->input('Passwords');
        $AdminLogin->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
        $AdminLogin->UpdatedBy = Session::get('FullName') ?? 'Admin';
        $AdminLogin->UpdatedOn = now();
        if ($request->hasFile('ProfileImage') && $request->file('ProfileImage')->isValid()) {
            $ProfileImageName = time() . '.' . $request->file('ProfileImage')->getClientOriginalExtension();
            $request->file('ProfileImage')->move(('BackEndImage/ProfileImage'), $ProfileImageName);
            $AdminLogin->ProfileImage = $ProfileImageName;
        }
        $AdminLogin->save();
        $permissions = $request->input('permission');

        // Delete old permissions
        PageUserPermission::where('RoleID', $id)->delete();

        // Insert new
        if ($permissions) {
            foreach ($permissions as $pageID => $perm) {
                PageUserPermission::create([
                    'RoleID' => $id,
                    'PageID' => $pageID,
                    'ReadOnly' => isset($perm['read']) ? 1 : 0,
                    'AddOnly' => isset($perm['add']) ? 1 : 0,
                    'ModifiedOnly' => isset($perm['edit']) ? 1 : 0,
                    'DeleteOnly' => isset($perm['delete']) ? 1 : 0,
                ]);
            }
        }
        return redirect('/mohit-minerals-admin/manage-user-list')->with('success', 'Team member profile updated successfully!');
    }
}
