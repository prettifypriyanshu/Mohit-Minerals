<?php

namespace App\Http\Controllers;

use App\Models\ServiceModel;
use Illuminate\Http\Request;
use App\Models\StaticPageModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class StaticPageController extends Controller
{
    public function ManageStaticPage(Request $request)
    {
        if (Session::has('loginID')) {
            $PageSize = $request['PageSize'] ?? "30";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = isset($request['search']) ? str_replace('+', ' ', $request['search']) : "";
            $query = StaticPageModel::query();
            if ($ActiveStatus != "") {
                $query->where('ActiveStatus', '=', intval($ActiveStatus));
            }
            if ($search != "") {
                $query->where('StaticPageName', 'LIKE', "%$search%")->orWhere('StaticPageNameURL', 'LIKE', "%$search%");
            }
            $StaticPage = $query->orderBy('StaticPageID', 'asc')->paginate($PageSize);
            return view('BackEndPanel.ManageStaticPage', ['StaticPage' => $StaticPage]);
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }
    public function FillData(Request $request)
    {
        $id = $request['id'] ?? "";
        if ($id  != "") {
            if (Session::has('loginID')) {
                $StaticPage = StaticPageModel::findOrFail($id);
                return view('BackEndPanel.AddUpdStaticPage', ['StaticPage' => $StaticPage]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        } else {
            // return redirect('/mohit-minerals-admin/manage-static-page')->with('success', 'You have no permission for this action.');
            if (Session::has('loginID')) {
                return view('BackEndPanel.AddUpdStaticPage');
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        }
    }
    public function SaveStaticPage(Request $request)
    {
        if (Session::has('loginID')) {
            $request->validate([
                'StaticPageName' => 'required',
                // 'StaticPageImage' => 'required|mimes:jpg,png,jpeg,gif,svg,mp4,webm,ogg', // 50MB max file size
                // 'SmallDescription' => 'required'
            ]);
            $StaticPageModel = new StaticPageModel();
            $StaticPageNameURL = Str::slug($request->input('StaticPageNameURL')); // Clean URL format
            $StaticPageModel->StaticPageName = $request->input('StaticPageName');
            $StaticPageModel->StaticPageNameURL = $StaticPageNameURL;
            $StaticPageModel->SmallDescription = $request->input('SmallDescription');
            $StaticPageModel->Description = $request->input('Description');
            $StaticPageModel->ActiveStatus = 1; //$request->input('ActiveStatus') == 'on' ? 1 : 0;
            $StaticPageModel->MetaTitle = $request->input('MetaTitle');
            $StaticPageModel->MetaKeywords = $request->input('MetaKeywords');
            $StaticPageModel->MetaDescriptions = $request->input('MetaDescriptions');
            $StaticPageModel->MetaSchema = $request->input('MetaSchema');
            $StaticPageModel->PostedDate = date('Y-m-d H:i:s');
            $StaticPageModel->UpdatedBy = "Added By " . Session::get('UserName');
            $StaticPageModel->UpdatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = StaticPageModel::where('StaticPageName', $request->input('StaticPageName'))->first();
            if (!$data) {
                if ($request->hasFile('StaticPageImage') && $request->file('StaticPageImage')->isValid()) {
                    $Imagename = $StaticPageNameURL . '.' . $request->file('StaticPageImage')->getClientOriginalExtension();
                    $request->file('StaticPageImage')->move(('BackEndImage/StaticPageImage'), $Imagename);
                    $StaticPageModel->StaticPageImage = $Imagename;
                }
                $StaticPageModel->save();
                return redirect('/mohit-minerals-admin/manage-static-page')->with('success', 'StaticPage Added Successfully');
            } else {
                return redirect('/mohit-minerals-admin/addupd-static-page')->with('fail', 'Title Already Exists in the same category');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function updateStaticPage(Request $request, $id)
    {
        if (Session::has('loginID')) {
            $StaticPageModel = StaticPageModel::findOrFail($id); // Fetch StaticPage entry using MySQL `id`
            $request->validate([
                'StaticPageName' => 'required',
                // 'SmallDescription' => 'required'
            ]);
            $StaticPageNameURL = Str::slug($request->input('StaticPageNameURL'));
            // Update necessary fields
            $StaticPageModel->StaticPageName = $request->input('StaticPageName');
            $StaticPageModel->StaticPageNameURL = $StaticPageNameURL;
            $StaticPageModel->SmallDescription = $request->input('SmallDescription');
            $StaticPageModel->Description = $request->input('Description');
            $StaticPageModel->ActiveStatus = 1;
            $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $StaticPageModel->MetaTitle = $request->input('MetaTitle');
            $StaticPageModel->MetaKeywords = $request->input('MetaKeywords');
            $StaticPageModel->MetaDescriptions = $request->input('MetaDescriptions');
            $StaticPageModel->MetaSchema = $request->input('MetaSchema');
            $StaticPageModel->UpdatedBy = "Updated By " . Session::get('UserName');
            $StaticPageModel->UpdatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = StaticPageModel::where('StaticPageID', '!=', $id) // MySQL `id`
                ->where('StaticPageName', $request->input('StaticPageName'))
                ->first();
            if (!$data) {
                if ($request->hasFile('StaticPageImage') && $request->file('StaticPageImage')->isValid()) {
                    $Imagename = $StaticPageNameURL . '.' . $request->file('StaticPageImage')->getClientOriginalExtension();
                    $request->file('StaticPageImage')->move(('BackEndImage/StaticPageImage'), $Imagename);
                    $StaticPageModel->StaticPageImage = $Imagename;
                }
                $StaticPageModel->save();
                return redirect('/mohit-minerals-admin/manage-static-page')->with('success', 'StaticPage Update Successfully');
            } else {
                return back()->with('fail', 'Title Already Exists in the same category');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function DeleteStaticPage($id)
    {
        if (Session::has('loginID')) {
            $StaticPageModel = StaticPageModel::findOrFail($id);
            $StaticPageModel->delete();
            return redirect('/mohit-minerals-admin/manage-static-page')->with('success', 'Record Successfully Deleted.');
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function SelectMetaDataFromFrontEnd($id)
    {
        $StaticPage = StaticPageModel::where('StaticPageID', '=', intval($id))->first();
        return response()->json([
            'result' => $StaticPage,
        ], 200);
    }

    public function SelectHeaderFooterServiceFromFrontEnd()
    {
        $service = ServiceModel::where('ActiveStatus', 1)
            ->orderBy('DisplayOrder', 'asc')
            ->get(['ServiceName', 'ServiceNameURL', 'ServiceIconImage', 'ServiceHeaderTagline']);

        return response()->json([
            'HeaderService' => $service,
            'FooterService' => $service->take(6)
        ], 200);
    }
}
