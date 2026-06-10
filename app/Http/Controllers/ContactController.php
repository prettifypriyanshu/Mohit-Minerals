<?php

namespace App\Http\Controllers;

use App\Models\ContactModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function ManageAllEnquiry(Request $request)
    {
        if (Session::has('loginID')) {
            $PageSize = $request['PageSize'] ?? "25";
            $EnquiryType = $request['EnquiryType'] ?? "";
            $EnquiryFor = $request['EnquiryFor'] ?? "";
            $EnquiryTypes = ContactModel::select('EnquiryType')
                ->distinct()
                ->orderBy('EnquiryType', 'asc')
                ->get();
            if ($EnquiryType != "") {
                // When EnquiryType is provided, filter by EnquiryType and get distinct EnquiryFor values
                $EnquiryFors = ContactModel::where('EnquiryType', $EnquiryType)
                    ->select('EnquiryFor')
                    ->distinct()
                    ->orderBy('EnquiryFor', 'asc')
                    ->get();
            } else {
                // When EnquiryType is not provided, get all distinct EnquiryFor values
                $EnquiryFors = ContactModel::where('EnquiryType', $EnquiryType)
                    ->select('EnquiryFor')
                    ->distinct()
                    ->orderBy('EnquiryFor', 'asc')
                    ->get();
            }
            $query = ContactModel::query();
            if ($EnquiryType) {
                $query->where('EnquiryType', $EnquiryType);
            }
            if ($EnquiryFor) {
                $query->where('EnquiryFor', $EnquiryFor);
            }
            $Contact = $query->orderBy('PostedDate', 'desc')->paginate($PageSize);
            ContactModel::where('IsRead', 0)->update(['IsRead' => 1]);
            return view('BackEndPanel.ManageContact', [
                'Contact' => $Contact,
                'EnquiryTypes' => $EnquiryTypes,
                'EnquiryFors' => $EnquiryFors
            ]);
        } else {
            return redirect('/mohit-minerals-admin/home')
                ->with('Permission', 'You have no permission for this action.');
        }
    }
    public function DeleteEnquiry($id)
    {
        $Contact = ContactModel::findOrFail($id);
        $Contact->delete();
        return redirect('/mohit-minerals-admin/manage-contact-us')
            ->with('success', 'Record Successfully Deleted.');
    }
    public function SaveEnquiry(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'subject' => 'required',
            'email' => 'required|email',
            'phone' => 'required|max:14',
            'message' => 'required',
        ]);
        $Contact = new ContactModel();
        $Contact->FullName = $request->input('name');
        $Contact->Subject = $request->input('subject');
        $Contact->EmailID = $request->input('email');
        $Contact->PhoneNo = $request->input('phone');
        $Contact->Message = $request->input('message');
        $Contact->EnquiryType = $request->input('enquiry_type');
        $Contact->EnquiryFor = $request->input('enquiry_for');
        $Contact->PageName = $request->input('page_name');
        $Contact->PostedDate = now();
        $Contact->IsRead = 0;
        $Contact->save();
        return response()->json([
            'success' => true,
            'message' => 'We appreciate you for contacting us. We have taken due note of your query and shall revert back soon.',
        ], 200);
    }
}