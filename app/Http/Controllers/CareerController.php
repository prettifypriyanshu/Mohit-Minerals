<?php
namespace App\Http\Controllers;
use App\Models\CareerModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class CareerController extends Controller
{
    public function ManageAllEnquiry(Request $request)
    {
        if (Session::has('loginID') && session('loginID') == "1") {
            $PageSize = $request['PageSize'] ?? "25";
            $JobCategoryID = $request['EnquiryType'] ?? "";
            $query = CareerModel::query();
            if ($JobCategoryID) {
                $query->where('JobCategoryID', intval($JobCategoryID));
            }
            CareerModel::where('IsRead', 0)->update(['IsRead' => 1]);
            $Career = $query->orderBy('PostedDate', 'desc')->paginate($PageSize);
            $groupedByCategory = CareerModel::select('JobCategoryID')->distinct()->get();
            return view('BackEndPanel.ManageCareer', ['Career' => $Career, 'groupedByCategory' => $groupedByCategory]);
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }
    public function DeleteEnquiry($id)
    {
        $Career = CareerModel::findOrFail($id);
        $Career->delete();
        return redirect('/mohit-minerals-admin/manage-career')->with('success', 'Record Successfully Deleted.');
    }
    public function SaveCareerEnquiry(Request $request)
    {
        //dd($request);
        $request->validate([
            // 'g-recaptcha-response' => 'required|captcha',
            'JobCategoryName' => 'required',
            'CareerFullName' => 'required',
            'CareerEmailID' => 'required|email',
            'CareerPhoneNo' => 'required|max:14',
            // 'CareerMessage' => 'required',
            'CareerResume' => 'required',
        ]);
        $Career = new CareerModel();
        $Career->JobCategoryID = $request->input('JobCategoryName');
        $Career->FullName = $request->input('CareerFullName');
        $Career->EmailID = $request->input('CareerEmailID');
        $Career->PhoneNo = $request->input('CareerPhoneNo');
        $Career->Message = $request->input('CareerMessage');
        if ($request->hasFile('CareerResume') && $request->file('CareerResume')->isValid()) {
            $timestamp = time(); // Get current timestamp
            $extension = $request->file('CareerResume')->getClientOriginalExtension();
            $Imagename = 'resume' . '-' . $timestamp . '.' . $extension;
            $Career->Resume = $Imagename;
            $request->file('CareerResume')->move(('BackEndImage/Resume'), $Imagename);
            $resumePath = ('BackEndImage/Resume/' . $Imagename);
            $resumeName = $Imagename;
        }
        $Career->PostedDate = now();
        $Career->IsRead = 0;
        $Career->save();
        return response()->json([
            'message' => 'Thank you for reaching out to us! We value your inquiry and want you to know that we’re on it',
        ], 200);

        // $CareerID = $Career->CareerID;
        // $Careerdata = CareerModel::where('CareerID', $CareerID)->first();
        // if ($Careerdata) {
        //     $heading = "User Details of Career Enquiry";
        //     $user['subject'] = 'User Details of Career Enquiry';
        //     $user['to'] = 'developer@hellopci.com';
        //     //$user['to'] = 'info@a4electrical.com';
        //     $data = [
        //         'FullName' => $request->input('CareerFullName').' '.$request->input('CareerLastName'),
        //         'EmailID' => $request->input('CareerEmailID'),
        //         'PhoneNo' => $request->input('CareerPhoneNo'),
        //         'Message' => $request->input('CareerMessage'),
        //         'JobCategoryName' => $request->input('hdnJobCategoryName'),
        //     ];
        //     Mail::send('MailEndPanle.mailSendToAdminForCareer', ['data' => $data, 'heading' => $heading], function ($message) use ($user, $resumePath, $resumeName) {
        //         $message->to($user['to']);
        //         $message->subject($user['subject']);
        //         $message->from('noreply@a4electricals.com', 'A4 Electricals Pvt. Ltd.');
        //         if (!empty($resumePath)) {
        //             $message->attach($resumePath, [
        //                 'as' => $resumeName,  // File name for email attachment
        //                 'mime' => mime_content_type($resumePath), // Get the file MIME type
        //             ]);
        //         }
        //     });
        //     $userSend['subject'] = 'Thank You for Choosing A4 Electricals';
        //     $userSend['to'] = 'developer@hellopci.com';
        //     //$userSend['to'] = $request->input('CareerEmailID');
        //     $dataSend = [
        //         'FullName' => $request->input('CareerFullName'),
        //         'MailBodyMsg' => "Thank you for reaching out to us! We value your inquiry and want you to know that we’re on it",
        //     ];
        //     Mail::send('MailEndPanle.mail', ['data' => $dataSend], function ($message) use ($userSend) {
        //         $message->to($userSend['to']);
        //         $message->subject($userSend['subject']);
        //         $message->from('noreply@a4electricals.com', 'A4 Electricals Pvt. Ltd.');
        //     });
        //     $Frontmsg = "Thank you for reaching out to us! We value your inquiry and want you to know that we’re on it";
        //     return redirect('/thank-you')->with('Frontmsg', $Frontmsg);
        // }
        // else{
        // $Frontmsg = "Thank you for reaching out to us! We value your inquiry and want you to know that we’re on it";
        // return redirect('/thank-you')->with('Frontmsg', $Frontmsg);
        //}
    }
}