<?php

namespace App\Http\Controllers;

use App\Models\NewsLetterModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NewsLetterController extends Controller
{
    public function ManageNewsLetter(Request $request)
    {
        if (Session::has('loginID')) {
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = isset($request['search']) ? str_replace('+', ' ', $request['search']) : "";
            $query = NewsLetterModel::query();
            if ($ActiveStatus != "") {
                $query->where('ActiveStatus', '=', intval($ActiveStatus));
            }
            if ($search != "") {
                $query->where('NewsLetterName', 'LIKE', "%$search%")->orWhere('NewsLetterNameURL', 'LIKE', "%$search%")->orWhere('NewsLetterType', 'LIKE', "%$search%");
            }
            $NewsLetter = $query->orderBy('NewsLetterID', 'desc')->paginate($PageSize);
            return view('BackEndPanel.ManageNewsLetter', ['NewsLetter' => $NewsLetter]);
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }
    public function UpdateDisplayOrder(Request $request)
    {
        foreach ($request->input('display_order') as $key => $value) {
            NewsLetterModel::where('NewsLetterID', $request->input('display_order')[$key])->update(['DisplayOrder' => intval($request->input('txtDisplayOrder')[$key])]);
        }
        return redirect('/mohit-minerals-admin/manage-news-letter')->with('success', 'Display Order Updated Successfully.');
    }
    public function FillData(Request $request)
    {
        $id = $request['id'] ?? "";
        if ($id  != "") {
            if (Session::has('loginID')) {
                $NewsLetter = NewsLetterModel::findOrFail($id);
                return view('BackEndPanel.AddUpdNewsLetter', ['NewsLetter' => $NewsLetter]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        } else {
            if (Session::has('loginID')) {
                echo $max_value = NewsLetterModel::max('DisplayOrder');
                return view('BackEndPanel.AddUpdNewsLetter', ['DisplayOrder' => ($max_value + 1)]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        }
    }
    public function SaveNewsLetter(Request $request)
    {
        if (Session::has('loginID')) {
            $request->validate([
                'NewsLetterName' => 'required',
                'NewsLetterImage' => 'required|image|mimes:jpg,png,jpeg,gif,svg',
                // 'NewsLetterBrochure' => 'required|image|mimes:jpg,png,jpeg,gif,svg'
            ]);
            $NewsLetterModel = new NewsLetterModel();
            $NewsLetterNameURL = $request->input('NewsLetterName');
            // Assign other fields
            $NewsLetterModel->NewsLetterName = $request->input('NewsLetterName');
            $NewsLetterModel->NewsLetterNameURL = $NewsLetterNameURL;
            $NewsLetterModel->NewsLetterThirdParty = $request->input('NewsLetterThirdParty');
            $NewsLetterModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $NewsLetterModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $NewsLetterModel->PostedDate = date('Y-m-d H:i:s');
            $NewsLetterModel->UpdatedBy = "Added By " . Session::get('UserName');
            $NewsLetterModel->UpdatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = NewsLetterModel::where('NewsLetterName', $request->input('NewsLetterName'))->first();
            if (!$data) {
                if ($request->hasFile('NewsLetterImage') && $request->file('NewsLetterImage')->isValid()) {
                    $Imagename = $NewsLetterNameURL . '.' . $request->file('NewsLetterImage')->getClientOriginalExtension();
                    $request->file('NewsLetterImage')->move(('BackEndImage/NewsLetterImage'), $Imagename);
                    $NewsLetterModel->NewsLetterImage = $Imagename;
                }
                // if ($request->hasFile('NewsLetterBrochure') && $request->file('NewsLetterBrochure')->isValid()) {
                //     $NewsLetterBrochurename = $NewsLetterNameURL . '-brochure.' . $request->file('NewsLetterBrochure')->getClientOriginalExtension();
                //     $request->file('NewsLetterBrochure')->move(('BackEndImage/NewsLetterImage'), $NewsLetterBrochurename);
                //     $NewsLetterModel->NewsLetterBrochure = $NewsLetterBrochurename;
                // }
                $NewsLetterModel->save();
                return redirect('/mohit-minerals-admin/manage-news-letter')->with('success', 'NewsLetter Added Successfully');
            } else {
                return redirect('/mohit-minerals-admin/addupd-news-letter')->with('fail', 'Title Already Exists in the same NewsLetter');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function updateNewsLetter(Request $request, $id)
    {
        if (Session::has('loginID')) {
            $NewsLetterModel = NewsLetterModel::findOrFail($id); // Fetch NewsLetter entry using MySQL `id`
            $request->validate([
                'NewsLetterName' => 'required'
            ]);
            $NewsLetterNameURL = $request->input('NewsLetterName');
            // Update necessary fields
            $NewsLetterModel->NewsLetterName = $request->input('NewsLetterName');
            $NewsLetterModel->NewsLetterNameURL = $NewsLetterNameURL;
            $NewsLetterModel->NewsLetterThirdParty = $request->input('NewsLetterThirdParty');
            $NewsLetterModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $NewsLetterModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $NewsLetterModel->UpdatedBy = "Updated By " . Session::get('UserName');
            $NewsLetterModel->UpdatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = NewsLetterModel::where('NewsLetterID', '!=', $id)->where('NewsLetterName', $request->input('NewsLetterName'))->first();
            if (!$data) {
                if ($request->hasFile('NewsLetterImage') && $request->file('NewsLetterImage')->isValid()) {
                    $Imagename = $NewsLetterNameURL . '.' . $request->file('NewsLetterImage')->getClientOriginalExtension();
                    $request->file('NewsLetterImage')->move(('BackEndImage/NewsLetterImage'), $Imagename);
                    $NewsLetterModel->NewsLetterImage = $Imagename;
                }
                // if ($request->hasFile('NewsLetterBrochure') && $request->file('NewsLetterBrochure')->isValid()) {
                //     $NewsLetterBrochurename = $NewsLetterNameURL . '-brochure.' . $request->file('NewsLetterBrochure')->getClientOriginalExtension();
                //     $request->file('NewsLetterBrochure')->move(('BackEndImage/NewsLetterImage'), $NewsLetterBrochurename);
                //     $NewsLetterModel->NewsLetterBrochure = $NewsLetterBrochurename;
                // }
                $NewsLetterModel->save();
                return redirect('/mohit-minerals-admin/manage-news-letter')->with('success', 'NewsLetter Update Successfully');
            } else {
                return back()->with('fail', 'Title Already Exists in the same NewsLetter');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function DeleteNewsLetter($id)
    {
        if (Session::has('loginID')) {
            $NewsLetterModel = NewsLetterModel::findOrFail($id);
            $NewsLetterModel->delete();
            return redirect('/mohit-minerals-admin/manage-news-letter')->with('success', 'Record Successfully Deleted.');
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function SelectAllActiveMediaForListingPage()
    {
        $media = NewsLetterModel::where('ActiveStatus', '=', 1)->orderBy('NewsLetterID', 'desc')->get();
        return response()->json([
            'media' => $media
        ], 200);
    }
}