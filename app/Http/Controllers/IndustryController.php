<?php

namespace App\Http\Controllers;

use App\Models\IndustryModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IndustryController extends Controller
{
    public function ManageIndustry(Request $request)
    {
        if (Session::has('loginID')) {
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = isset($request['search']) ? str_replace('+', ' ', $request['search']) : "";
            $query = IndustryModel::query();
            if ($ActiveStatus != "") {
                $query->where('ActiveStatus', '=', intval($ActiveStatus));
            }
            if ($search != "") {
                $query->where('IndustryName', 'LIKE', "%$search%")->orWhere('IndustryNameURL', 'LIKE', "%$search%");
            }
            $Industry = $query->orderBy('IndustryID', 'desc')->paginate($PageSize);
            return view('BackEndPanel.ManageIndustry', ['Industry' => $Industry]);
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }

    public function UpdateDisplayOrder(Request $request)
    {
        foreach ($request->input('display_order') as $key => $value) {
            IndustryModel::where('IndustryID', $request->input('display_order')[$key])->update(['DisplayOrder' => intval($request->input('txtDisplayOrder')[$key])]);
        }
        return redirect('/mohit-minerals-admin/manage-industry')->with('success', 'Display Order Updated Successfully.');
    }

    public function FillData(Request $request)
    {
        $id = $request['id'] ?? "";
        if ($id  != "") {
            if (Session::has('loginID')) {
                $Industry = IndustryModel::findOrFail($id);
                return view('BackEndPanel.AddUpdIndustry', ['Industry' => $Industry]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        } else {
            if (Session::has('loginID')) {
                echo $max_value = IndustryModel::max('DisplayOrder');
                return view('BackEndPanel.AddUpdIndustry', ['DisplayOrder' => ($max_value + 1)]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        }
    }

    public function SaveIndustry(Request $request)
    {
        if (Session::has('loginID')) {
            $request->validate([
                'IndustryName' => 'required',
                'IndustryImage' => 'required|mimes:jpg,png,jpeg,gif,svg',
            ]);

            $IndustryModel = new IndustryModel();
            $IndustryNameURL = Str::slug($request->input('IndustryName')); // Clean URL format
            // Assign other fields
            $IndustryModel->IndustryName = $request->input('IndustryName');
            $IndustryModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $IndustryModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $IndustryModel->PostedDate = date('Y-m-d H:i:s');
            $IndustryModel->UpdatedBy = "Added By " . Session::get('UserName');
            $IndustryModel->UpdatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = IndustryModel::where('IndustryName', $request->input('IndustryName'))->first();
            if (!$data) {
                if ($request->hasFile('IndustryImage') && $request->file('IndustryImage')->isValid()) {
                    $Imagename = $IndustryNameURL . '.' . $request->file('IndustryImage')->getClientOriginalExtension();
                    $request->file('IndustryImage')->move('BackEndImage/IndustryImage', $Imagename);
                    $IndustryModel->IndustryImage = $Imagename;
                }
                $IndustryModel->save();
                return redirect('/mohit-minerals-admin/manage-industry')->with('success', 'Industry Added Successfully');
            } else {
                return redirect('/mohit-minerals-admin/addupd-industry')->with('fail', 'Title Already Exists in the same Industry');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function updateIndustry(Request $request, $id)
    {
        if (Session::has('loginID')) {
            $IndustryModel = IndustryModel::findOrFail($id); // Fetch Industry entry using MySQL `id`

            $request->validate([
                'IndustryName' => 'required'
            ]);

            $IndustryNameURL = Str::slug($request->input('IndustryName'));

            // Update necessary fields
            $IndustryModel->IndustryName = $request->input('IndustryName');
            $IndustryModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $IndustryModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $IndustryModel->UpdatedBy = "Updated By " . Session::get('UserName');
            $IndustryModel->UpdatedOn = date('Y-m-d H:i:s');

            // Check for existing data
            $data = IndustryModel::where('IndustryID', '!=', $id)->where('IndustryName', $request->input('IndustryName'))->first();
            if (!$data) {
                if ($request->hasFile('IndustryImage') && $request->file('IndustryImage')->isValid()) {
                    $Imagename = $IndustryNameURL . '.' . $request->file('IndustryImage')->getClientOriginalExtension();
                    $request->file('IndustryImage')->move('BackEndImage/IndustryImage', $Imagename);
                    $IndustryModel->IndustryImage = $Imagename;
                }
                $IndustryModel->save();
                return redirect('/mohit-minerals-admin/manage-industry')->with('success', 'Industry Update Successfully');
            } else {
                return back()->with('fail', 'Title Already Exists in the same Industry');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function DeleteIndustry($id)
    {
        if (Session::has('loginID')) {
            $IndustryModel = IndustryModel::findOrFail($id);
            $IndustryModel->delete();
            return redirect('/mohit-minerals-admin/manage-industry')->with('success', 'Record Successfully Deleted.');
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function SelectAllIndustryForIndexPage()
    {
        $Industry = IndustryModel::where('ActiveStatus', 1)
            ->orderBy('IndustryName', 'asc')
            ->select('IndustryID', 'IndustryName', 'IndustryImage')
            ->get();
        return $Industry;
    }
}
