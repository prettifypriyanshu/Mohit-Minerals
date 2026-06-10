<?php

namespace App\Http\Controllers;

use App\Models\ClientModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function ManageClient(Request $request)
    {
        if (Session::has('loginID')) {
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = isset($request['search']) ? str_replace('+', ' ', $request['search']) : "";
            $query = ClientModel::query();
            if ($ActiveStatus != "") {
                $query->where('ActiveStatus', '=', intval($ActiveStatus));
            }
            if ($search != "") {
                $query->where('ClientName', 'LIKE', "%$search%")->orWhere('ClientNameURL', 'LIKE', "%$search%");
            }
            $Client = $query->orderBy('ClientID', 'desc')->paginate($PageSize);
            return view('BackEndPanel.ManageClient', ['Client' => $Client]);
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }

    public function UpdateDisplayOrder(Request $request)
    {
        foreach ($request->input('display_order') as $key => $value) {
            ClientModel::where('ClientID', $request->input('display_order')[$key])->update(['DisplayOrder' => intval($request->input('txtDisplayOrder')[$key])]);
        }
        return redirect('/mohit-minerals-admin/manage-client')->with('success', 'Display Order Updated Successfully.');
    }

    public function FillData(Request $request)
    {
        $id = $request['id'] ?? "";
        if ($id  != "") {
            if (Session::has('loginID')) {
                $Client = ClientModel::findOrFail($id);
                return view('BackEndPanel.AddUpdClient', ['Client' => $Client]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        } else {
            if (Session::has('loginID')) {
                echo $max_value = ClientModel::max('DisplayOrder');
                return view('BackEndPanel.AddUpdClient', ['DisplayOrder' => ($max_value + 1)]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        }
    }

    public function SaveClient(Request $request)
    {
        if (Session::has('loginID')) {
            $request->validate([
                'ClientName' => 'required',
                'ClientImage' => 'required|mimes:jpg,png,jpeg,gif,svg',
            ]);

            $ClientModel = new ClientModel();
            $ClientNameURL = Str::slug($request->input('ClientName')); // Clean URL format
            // Assign other fields
            $ClientModel->ClientName = $request->input('ClientName');
            $ClientModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $ClientModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $ClientModel->PostedDate = date('Y-m-d H:i:s');
            $ClientModel->UpdatedBy = "Added By " . Session::get('UserName');
            $ClientModel->UpdatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = ClientModel::where('ClientName', $request->input('ClientName'))->first();
            if (!$data) {
                if ($request->hasFile('ClientImage') && $request->file('ClientImage')->isValid()) {
                    $Imagename = $ClientNameURL . '.' . $request->file('ClientImage')->getClientOriginalExtension();
                    $request->file('ClientImage')->move('BackEndImage/ClientImage', $Imagename);
                    $ClientModel->ClientImage = $Imagename;
                }
                $ClientModel->save();
                return redirect('/mohit-minerals-admin/manage-client')->with('success', 'Client Added Successfully');
            } else {
                return redirect('/mohit-minerals-admin/addupd-client')->with('fail', 'Title Already Exists in the same Client');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function updateClient(Request $request, $id)
    {
        if (Session::has('loginID')) {
            $ClientModel = ClientModel::findOrFail($id); // Fetch Client entry using MySQL `id`

            $request->validate([
                'ClientName' => 'required'
            ]);

            $ClientNameURL = Str::slug($request->input('ClientName'));

            // Update necessary fields
            $ClientModel->ClientName = $request->input('ClientName');
            $ClientModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $ClientModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $ClientModel->UpdatedBy = "Updated By " . Session::get('UserName');
            $ClientModel->UpdatedOn = date('Y-m-d H:i:s');

            // Check for existing data
            $data = ClientModel::where('ClientID', '!=', $id)->where('ClientName', $request->input('ClientName'))->first();
            if (!$data) {
                if ($request->hasFile('ClientImage') && $request->file('ClientImage')->isValid()) {
                    $Imagename = $ClientNameURL . '.' . $request->file('ClientImage')->getClientOriginalExtension();
                    $request->file('ClientImage')->move('BackEndImage/ClientImage', $Imagename);
                    $ClientModel->ClientImage = $Imagename;
                }
                $ClientModel->save();
                return redirect('/mohit-minerals-admin/manage-client')->with('success', 'Client Update Successfully');
            } else {
                return back()->with('fail', 'Title Already Exists in the same Client');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function DeleteClient($id)
    {
        if (Session::has('loginID')) {
            $ClientModel = ClientModel::findOrFail($id);
            $ClientModel->delete();
            return redirect('/mohit-minerals-admin/manage-client')->with('success', 'Record Successfully Deleted.');
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function SelectAllClientForIndexPage()
    {
        $Client = ClientModel::where('ActiveStatus', 1)
            ->orderBy('ClientName', 'asc')
            ->select('ClientID', 'ClientName', 'ClientImage')
            ->get();
        return $Client;
    }
}
