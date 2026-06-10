<?php

namespace App\Http\Controllers;

use App\Models\JourneyModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JourneyController extends Controller
{
    public function ManageJourney(Request $request)
    {
        if (Session::has('loginID')) {
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = isset($request['search']) ? str_replace('+', ' ', $request['search']) : "";
            $query = JourneyModel::query();
            if ($ActiveStatus != "") {
                $query->where('ActiveStatus', '=', intval($ActiveStatus));
            }
            if ($search != "") {
                $query->where('JourneyName', 'LIKE', "%$search%")->orWhere('JourneyNameURL', 'LIKE', "%$search%");
            }
            $Journey = $query->orderBy('JourneyID', 'desc')->paginate($PageSize);
            return view('BackEndPanel.ManageJourney', ['Journey' => $Journey]);
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }

    public function UpdateDisplayOrder(Request $request)
    {
        foreach ($request->input('display_order') as $key => $value) {
            JourneyModel::where('JourneyID', $request->input('display_order')[$key])->update(['DisplayOrder' => intval($request->input('txtDisplayOrder')[$key])]);
        }
        return redirect('/mohit-minerals-admin/manage-journey')->with('success', 'Display Order Updated Successfully.');
    }

    public function FillData(Request $request)
    {
        $id = $request['id'] ?? "";
        if ($id  != "") {
            if (Session::has('loginID')) {
                $Journey = JourneyModel::findOrFail($id);
                return view('BackEndPanel.AddUpdJourney', ['Journey' => $Journey]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        } else {
            if (Session::has('loginID')) {
                echo $max_value = JourneyModel::max('DisplayOrder');
                return view('BackEndPanel.AddUpdJourney', ['DisplayOrder' => ($max_value + 1)]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        }
    }

    public function SaveJourney(Request $request)
    {
        if (Session::has('loginID')) {
            $request->validate([
                'JourneyName' => 'required',
                'JourneyImage' => 'required|mimes:jpg,png,jpeg,gif,svg',
            ]);

            $JourneyModel = new JourneyModel();
            $JourneyNameURL = Str::slug($request->input('JourneyName')); // Clean URL format
            // Assign other fields
            $JourneyModel->JourneyName = $request->input('JourneyName');
            $JourneyModel->JourneyNameURL = $JourneyNameURL;
            $JourneyModel->JourneyYear = $request->input('JourneyYear');
            $JourneyModel->SmallDescription = $request->input('SmallDescription');
            $JourneyModel->Description = $request->input('Description');
            $JourneyModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $JourneyModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $JourneyModel->PostedDate = date('Y-m-d H:i:s');
            $JourneyModel->UpdatedBy = "Added By " . Session::get('UserName');
            $JourneyModel->UpdatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = JourneyModel::where('JourneyName', $request->input('JourneyName'))->first();
            if (!$data) {
                if ($request->hasFile('JourneyImage') && $request->file('JourneyImage')->isValid()) {
                    $Imagename = $JourneyNameURL . '.' . $request->file('JourneyImage')->getClientOriginalExtension();
                    $request->file('JourneyImage')->move('BackEndImage/JourneyImage', $Imagename);
                    $JourneyModel->JourneyImage = $Imagename;
                }
                $JourneyModel->save();
                return redirect('/mohit-minerals-admin/manage-journey')->with('success', 'Journey Added Successfully');
            } else {
                return redirect('/mohit-minerals-admin/addupd-journey')->with('fail', 'Title Already Exists in the same Journey');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function updateJourney(Request $request, $id)
    {
        if (Session::has('loginID')) {
            $JourneyModel = JourneyModel::findOrFail($id); // Fetch Journey entry using MySQL `id`

            $request->validate([
                'JourneyName' => 'required'
            ]);

            $JourneyNameURL = Str::slug($request->input('JourneyName'));

            // Update necessary fields
            $JourneyModel->JourneyName = $request->input('JourneyName');
            $JourneyModel->JourneyNameURL = $JourneyNameURL;
            $JourneyModel->JourneyYear = $request->input('JourneyYear');
            $JourneyModel->SmallDescription = $request->input('SmallDescription');
            $JourneyModel->Description = $request->input('Description');
            $JourneyModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $JourneyModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $JourneyModel->UpdatedBy = "Updated By " . Session::get('UserName');
            $JourneyModel->UpdatedOn = date('Y-m-d H:i:s');

            // Check for existing data
            $data = JourneyModel::where('JourneyID', '!=', $id)->where('JourneyName', $request->input('JourneyName'))->first();
            if (!$data) {
                if ($request->hasFile('JourneyImage') && $request->file('JourneyImage')->isValid()) {
                    $Imagename = $JourneyNameURL . '.' . $request->file('JourneyImage')->getClientOriginalExtension();
                    $request->file('JourneyImage')->move('BackEndImage/JourneyImage', $Imagename);
                    $JourneyModel->JourneyImage = $Imagename;
                }
                $JourneyModel->save();
                return redirect('/mohit-minerals-admin/manage-journey')->with('success', 'Journey Update Successfully');
            } else {
                return back()->with('fail', 'Title Already Exists in the same Journey');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function DeleteJourney($id)
    {
        if (Session::has('loginID')) {
            $JourneyModel = JourneyModel::findOrFail($id);
            $JourneyModel->delete();
            return redirect('/mohit-minerals-admin/manage-journey')->with('success', 'Record Successfully Deleted.');
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function SelectAllJourneyForIndexPage()
    {
        $Journey = JourneyModel::where('ActiveStatus', 1)
            ->orderBy('JourneyName', 'asc')
            ->select('JourneyID', 'JourneyName', 'JourneyImage')
            ->get();
        return $Journey;
    }
}