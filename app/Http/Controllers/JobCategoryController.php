<?php

namespace App\Http\Controllers;

use App\Models\JobCategoryModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class JobCategoryController extends Controller
{
    public function ManageJobCategory(Request $request)
    {
        if (Session::has('loginID') && session('loginID') == "1") {
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = $request['search'] ?? "";

            if ($ActiveStatus != "" && $search == "") {
                $JobCategory = JobCategoryModel::where('ActiveStatus', '=', intval($ActiveStatus))
                    ->orderBy('JobCategoryID', 'desc')->paginate($PageSize);
            } elseif ($ActiveStatus == "" && $search != "") {
                $JobCategory = JobCategoryModel::where('JobCategoryName', 'LIKE', "%$search%")
                    ->orderBy('JobCategoryID', 'desc')->paginate($PageSize);
            } elseif ($ActiveStatus != "" && $search != "") {
                $JobCategory = JobCategoryModel::where('ActiveStatus', '=', intval($ActiveStatus))
                    ->where('JobCategoryName', 'LIKE', "%$search%")
                    ->orderBy('JobCategoryID', 'desc')->paginate($PageSize);
            } else {
                $JobCategory = JobCategoryModel::orderBy('JobCategoryID', 'desc')->paginate($PageSize);
            }
            return view('BackEndPanel.ManageJobCategory', ['JobCategory' => $JobCategory]);
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }

    public function FillData(Request $request)
    {
        $id = $request['id'] ?? "";
        if ($id != "") {
            if (Session::has('loginID') && session('loginID') == "1") {
                $JobCategory = JobCategoryModel::findOrFail($id);
                return view('BackEndPanel.AddUpdJobCategory', ['JobCategory' => $JobCategory]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        } else {
            if (Session::has('loginID') && session('loginID') == "1") {
                $max_value = JobCategoryModel::max('DisplayOrder');
                return view('BackEndPanel.AddUpdJobCategory', ['DisplayOrder' => ($max_value + 1)]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        }
    }


     public function UpdateDisplayOrder(Request $request)
    {
        foreach ($request->input('display_order') as $key => $value) {
            JobCategoryModel::where('JobCategoryID', $request->input('display_order')[$key])
                        ->update(['DisplayOrder' => intval($request->input('txtDisplayOrder')[$key])]);
        }
        return redirect('/mohit-minerals-admin/manage-job-category')->with('success', 'Display Order Updated Successfully.');
    }

    public function SaveJobCategory(Request $request)
    {
        if (Session::has('loginID')) {
            $request->validate([
                'JobCategoryName' => 'required'
            ]);
            $JobCategoryModel = new JobCategoryModel();
            $JobCategoryModel->JobCategoryName = $request->input('JobCategoryName');
            $JobCategoryModel->JobCategoryLocation = $request->input('JobCategoryLocation');
            $JobCategoryModel->JobCategoryDescription = $request->input('JobCategoryDescription');
            $JobCategoryModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $JobCategoryModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $JobCategoryModel->PostedDate = date('Y-m-d H:i:s');
            $JobCategoryModel->UpdatedBy = "Added By " . Session::get('UserName');
            $JobCategoryModel->UpdatedOn = date('Y-m-d H:i:s');

            $data = JobCategoryModel::where('JobCategoryName', $request->input('JobCategoryName'))->first();
            if (!$data) {
                $JobCategoryModel->save();
                return redirect('/mohit-minerals-admin/manage-job-category')->with('success', 'Job Category Added Successfully');
            } else {
                return redirect('/mohit-minerals-admin/addupd-job-category')->with('fail', 'Title Already Exists in the same JobCategory');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function updateJobCategory(Request $request, $id)
    {
        if (Session::has('loginID')) {
            $JobCategoryModel = JobCategoryModel::findOrFail($id);

            $request->validate([
                'JobCategoryName' => 'required'
            ]);
            $JobCategoryModel->JobCategoryName = $request->input('JobCategoryName');
            $JobCategoryModel->JobCategoryLocation = $request->input('JobCategoryLocation');
            $JobCategoryModel->JobCategoryDescription = $request->input('JobCategoryDescription');
            $JobCategoryModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $JobCategoryModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $JobCategoryModel->UpdatedBy = "Updated By " . Session::get('UserName');
            $JobCategoryModel->UpdatedOn = date('Y-m-d H:i:s');

            $data = JobCategoryModel::where('JobCategoryID', '!=', $id)
                ->where('JobCategoryName', $request->input('JobCategoryName'))
                ->first();

            if (!$data) {
                $JobCategoryModel->save();
                return redirect('/mohit-minerals-admin/manage-job-category')->with('success', 'Job Category Update Successfully');
            } else {
                return back()->with('fail', 'Title Already Exists in the same JobCategory');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function DeleteJobCategory($id)
    {
        if (Session::has('loginID')) {
            $JobCategoryModel = JobCategoryModel::findOrFail($id);
            $JobCategoryModel->delete();
            return redirect('/mohit-minerals-admin/manage-job-category')->with('success', 'Record Successfully Deleted.');
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function SelectAllJobCategoryForCareer()
    {
        $JobCategory = JobCategoryModel::where('ActiveStatus', '=', 1)
            ->orderBy('DisplayOrder', 'asc')
            ->select('JobCategoryID', 'JobCategoryName', 'JobCategoryLocation', 'JobCategoryDescription')
            ->get();
        return response()->json([
            'job_category' => $JobCategory,
        ], 200);
    }
}