<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceModel;
use App\Models\JourneyModel;
use App\Models\ClientModel;
use App\Models\ServiceIndustryModel;
use App\Models\IndustryModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function ManageService(Request $request)
    {
        if (Session::has('loginID')) {
            $PageSize = $request['PageSize'] ?? "25";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = isset($request['search']) ? str_replace('+', ' ', $request['search']) : "";
            $query = ServiceModel::query();
            if ($ActiveStatus != "") {
                $query->where('ActiveStatus', '=', intval($ActiveStatus));
            }
            if ($search != "") {
                $query->where('ServiceName', 'LIKE', "%$search%")->orWhere('ServiceNameURL', 'LIKE', "%$search%");
            }
            $Service = $query->orderBy('ServiceID', 'desc')->paginate($PageSize);
            return view('BackEndPanel.ManageService', ['Service' => $Service]);
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }
    public function FillData(Request $request)
    {
        $id = $request['id'] ?? "";
        $Industry = IndustryModel::where('ActiveStatus', '=', '1')->OrderBy('DisplayOrder', 'asc')->get();
        if (Session::has('loginID')) {
            if ($id  != "") {
                $Service = ServiceModel::findOrFail($id);
                $ServiceIndustry = ServiceIndustryModel::where('ServiceID', $id)->pluck('IndustryID')->toArray();
                return view('BackEndPanel.AddUpdService', ['Service' => $Service, 'ServiceIndustry' => $ServiceIndustry, 'Industry' => $Industry]);
            } else {
                $max_value = ServiceModel::max('DisplayOrder');
                return view('BackEndPanel.AddUpdService', ['DisplayOrder' => ($max_value + 1), 'Industry' => $Industry]);
            }
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }

    public function UpdateDisplayOrder(Request $request)
    {
        foreach ($request->input('display_order') as $key => $value) {
            ServiceModel::where('ServiceID', $request->input('display_order')[$key])->update(['DisplayOrder' => intval($request->input('txtDisplayOrder')[$key])]);
        }
        return redirect('/mohit-minerals-admin/manage-service')->with('success', 'Display Order Updated Successfully.');
    }

    public function SaveService(Request $request)
    {
        if (Session::has('loginID')) {
            $request->validate([
                'ServiceName' => 'required',
                'ServiceNameURL' => 'required',
                'ServiceTagline' => 'required',
                'ServiceSmallDescription' => 'required',
                'ServiceImage' => 'required|image|mimes:jpg,png,jpeg,gif,svg',
                // 'ServiceBannerImage' => 'required|image|mimes:jpg,png,jpeg,gif,svg,mp4,webm,ogg'
            ]);
            $ServiceModel = new ServiceModel();
            $ServiceNameURL = Str::slug($request->input('ServiceNameURL')); // Clean URL format
            $ServiceModel->ServiceName = $request->input('ServiceName');
            $ServiceModel->ServiceNameURL = $ServiceNameURL;
            $ServiceModel->ServiceTagline = $request->input('ServiceTagline');
            $ServiceModel->ServiceStorage = $request->input('ServiceStorage');
            $ServiceModel->ServiceHeaderTagline = $request->input('ServiceHeaderTagline');
            $ServiceModel->ServiceHeading = $request->input('ServiceHeading');
            $ServiceModel->ServiceSmallDescription = $request->input('ServiceSmallDescription');
            $ServiceModel->DisplayOnHome = $request->input('DisplayOnHome') == 'on' ? 1 : 0;
            $ServiceModel->ServiceOverview = $request->input('ServiceOverview');
            $ServiceModel->ServiceSpecification = $request->input('ServiceSpecification');
            $ServiceModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $ServiceModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $ServiceModel->MetaTitle = $request->input('MetaTitle');
            $ServiceModel->MetaKeywords = $request->input('MetaKeywords');
            $ServiceModel->MetaDescriptions = $request->input('MetaDescriptions');
            $ServiceModel->MetaSchema = $request->input('MetaSchema');
            $ServiceModel->PostedDate = $request->input('PostedDate') ?? date('Y-m-d H:i:s');
            $ServiceModel->CreatedBy = Session::get('FullName') ?? 'Admin';
            $ServiceModel->CreatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = ServiceModel::where('ServiceName', $request->input('ServiceName'))->first();
            if (!$data) {
                if ($request->hasFile('ServiceImage') && $request->file('ServiceImage')->isValid()) {
                    $Imagename = $ServiceNameURL . '.' . $request->file('ServiceImage')->getClientOriginalExtension();
                    $request->file('ServiceImage')->move(('BackEndImage/ServiceImage'), $Imagename);
                    $ServiceModel->ServiceImage = $Imagename;
                }
                if ($request->hasFile('ServiceIconImage') && $request->file('ServiceIconImage')->isValid()) {
                    $Imagename = $ServiceNameURL . '-icon.' . $request->file('ServiceIconImage')->getClientOriginalExtension();
                    $request->file('ServiceIconImage')->move(('BackEndImage/ServiceImage'), $Imagename);
                    $ServiceModel->ServiceIconImage = $Imagename;
                }
                if ($request->hasFile('ServiceOverviewImage') && $request->file('ServiceOverviewImage')->isValid()) {
                    $Imagename = $ServiceNameURL . '.' . $request->file('ServiceOverviewImage')->getClientOriginalExtension();
                    $request->file('ServiceOverviewImage')->move(('BackEndImage/ServiceImage'), $Imagename);
                    $ServiceModel->ServiceOverviewImage = $Imagename;
                }
                if ($request->hasFile('ServiceBannerImage') && $request->file('ServiceBannerImage')->isValid()) {
                    $ServiceBannername = $ServiceNameURL . '-banner.' . $request->file('ServiceBannerImage')->getClientOriginalExtension();
                    $request->file('ServiceBannerImage')->move(('BackEndImage/ServiceImage'), $ServiceBannername);
                    $ServiceModel->ServiceBannerImage = $ServiceBannername;
                }
                if ($request->hasFile('ServiceBannerImage2') && $request->file('ServiceBannerImage2')->isValid()) {
                    $ServiceBannername2 = $ServiceNameURL . '-banner-2.' . $request->file('ServiceBannerImage2')->getClientOriginalExtension();
                    $request->file('ServiceBannerImage2')->move(('BackEndImage/ServiceImage'), $ServiceBannername2);
                    $ServiceModel->ServiceBannerImage2 = $ServiceBannername2;
                }
                if ($request->hasFile('ServiceBannerImage3') && $request->file('ServiceBannerImage3')->isValid()) {
                    $ServiceBannername3 = $ServiceNameURL . '-banner-3.' . $request->file('ServiceBannerImage3')->getClientOriginalExtension();
                    $request->file('ServiceBannerImage3')->move(('BackEndImage/ServiceImage'), $ServiceBannername3);
                    $ServiceModel->ServiceBannerImage3 = $ServiceBannername3;
                }
                if ($request->hasFile('ServiceBannerImage4') && $request->file('ServiceBannerImage4')->isValid()) {
                    $ServiceBannername4 = $ServiceNameURL . '-banner-4.' . $request->file('ServiceBannerImage4')->getClientOriginalExtension();
                    $request->file('ServiceBannerImage4')->move(('BackEndImage/ServiceImage'), $ServiceBannername4);
                    $ServiceModel->ServiceBannerImage4 = $ServiceBannername4;
                }
                $ServiceModel->save();
                $ServiceIndustrykBox = $request->input('IndustrykBox', []);
                foreach ($ServiceIndustrykBox as $value) {
                    $ServiceIndustry = new ServiceIndustryModel();
                    $ServiceIndustry->IndustryID = intval($value);
                    $ServiceIndustry->ServiceID = intval($ServiceModel->ServiceID);
                    $ServiceIndustry->save();
                }
                return redirect('/mohit-minerals-admin/manage-service')->with('success', 'Service Added Successfully');
            } else {
                return redirect('/mohit-minerals-admin/addupd-service')->with('fail', 'Title Already Exists in the same category');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function updateService(Request $request, $id)
    {
        if (Session::has('loginID')) {
            $ServiceModel = ServiceModel::findOrFail($id); // Fetch Service entry using MySQL `id`
            $request->validate([
                'ServiceName' => 'required',
                'ServiceNameURL' => 'required',
                'ServiceTagline' => 'required',
                'ServiceSmallDescription' => 'required'
            ]);
            $ServiceNameURL = Str::slug($request->input('ServiceNameURL'));
            // Update necessary fields
            $ServiceModel->ServiceName = $request->input('ServiceName');
            $ServiceModel->ServiceNameURL = $ServiceNameURL;
            $ServiceModel->ServiceOverview = $request->input('ServiceOverview');
            $ServiceModel->ServiceTagline = $request->input('ServiceTagline');
            $ServiceModel->ServiceStorage = $request->input('ServiceStorage');
            $ServiceModel->ServiceHeaderTagline = $request->input('ServiceHeaderTagline');
            $ServiceModel->ServiceHeading = $request->input('ServiceHeading');
            $ServiceModel->ServiceSpecification = $request->input('ServiceSpecification');
            $ServiceModel->ServiceSmallDescription = $request->input('ServiceSmallDescription');
            $ServiceModel->DisplayOrder = intval($request->input('DisplayOrder'));
            $ServiceModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $ServiceModel->DisplayOnHome = $request->input('DisplayOnHome') == 'on' ? 1 : 0;
            $ServiceModel->MetaTitle = $request->input('MetaTitle');
            $ServiceModel->MetaKeywords = $request->input('MetaKeywords');
            $ServiceModel->MetaDescriptions = $request->input('MetaDescriptions');
            $ServiceModel->MetaSchema = $request->input('MetaSchema');
            $ServiceModel->PostedDate = $request->input('PostedDate') ?? date('Y-m-d H:i:s');
            $ServiceModel->UpdatedBy = Session::get('FullName') ?? 'Admin';
            $ServiceModel->UpdatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = ServiceModel::where('ServiceID', '!=', $id) // MySQL `id`
                ->where('ServiceName', $request->input('ServiceName'))
                ->first();
            if (!$data) {
                if ($request->hasFile('ServiceImage') && $request->file('ServiceImage')->isValid()) {
                    $Imagename = $ServiceNameURL . '.' . $request->file('ServiceImage')->getClientOriginalExtension();
                    $request->file('ServiceImage')->move(('BackEndImage/ServiceImage'), $Imagename);
                    $ServiceModel->ServiceImage = $Imagename;
                }
                if ($request->hasFile('ServiceIconImage') && $request->file('ServiceIconImage')->isValid()) {
                    $Imagename = $ServiceNameURL . '-icon.' . $request->file('ServiceIconImage')->getClientOriginalExtension();
                    $request->file('ServiceIconImage')->move(('BackEndImage/ServiceImage'), $Imagename);
                    $ServiceModel->ServiceIconImage = $Imagename;
                }
                if ($request->hasFile('ServiceOverviewImage') && $request->file('ServiceOverviewImage')->isValid()) {
                    $Imagename = $ServiceNameURL . '.' . $request->file('ServiceOverviewImage')->getClientOriginalExtension();
                    $request->file('ServiceOverviewImage')->move(('BackEndImage/ServiceImage'), $Imagename);
                    $ServiceModel->ServiceOverviewImage = $Imagename;
                }
                if ($request->hasFile('ServiceBannerImage') && $request->file('ServiceBannerImage')->isValid()) {
                    $ServiceBannername = $ServiceNameURL . '-banner.' . $request->file('ServiceBannerImage')->getClientOriginalExtension();
                    $request->file('ServiceBannerImage')->move(('BackEndImage/ServiceImage'), $ServiceBannername);
                    $ServiceModel->ServiceBannerImage = $ServiceBannername;
                }
                if ($request->hasFile('ServiceBannerImage2') && $request->file('ServiceBannerImage2')->isValid()) {
                    $ServiceBannername2 = $ServiceNameURL . '-banner-2.' . $request->file('ServiceBannerImage2')->getClientOriginalExtension();
                    $request->file('ServiceBannerImage2')->move(('BackEndImage/ServiceImage'), $ServiceBannername2);
                    $ServiceModel->ServiceBannerImage2 = $ServiceBannername2;
                }
                if ($request->hasFile('ServiceBannerImage3') && $request->file('ServiceBannerImage3')->isValid()) {
                    $ServiceBannername3 = $ServiceNameURL . '-banner-3.' . $request->file('ServiceBannerImage3')->getClientOriginalExtension();
                    $request->file('ServiceBannerImage3')->move(('BackEndImage/ServiceImage'), $ServiceBannername3);
                    $ServiceModel->ServiceBannerImage3 = $ServiceBannername3;
                }
                if ($request->hasFile('ServiceBannerImage4') && $request->file('ServiceBannerImage4')->isValid()) {
                    $ServiceBannername4 = $ServiceNameURL . '-banner-4.' . $request->file('ServiceBannerImage4')->getClientOriginalExtension();
                    $request->file('ServiceBannerImage4')->move(('BackEndImage/ServiceImage'), $ServiceBannername4);
                    $ServiceModel->ServiceBannerImage4 = $ServiceBannername4;
                }
                $ServiceModel->save();

                $ServiceIndustryDelete = ServiceIndustryModel::where('ServiceID', $id);
                $ServiceIndustryDelete->delete();
                $ServiceIndustrykBox = $request->input('IndustrykBox', []);
                foreach ($ServiceIndustrykBox as $value) {
                    $ServiceIndustry = new ServiceIndustryModel();
                    $ServiceIndustry->IndustryID = intval($value);
                    $ServiceIndustry->ServiceID = intval($ServiceModel->ServiceID);
                    $ServiceIndustry->save();
                }

                return redirect('/mohit-minerals-admin/manage-service')->with('success', 'Service Update Successfully');
            } else {
                return back()->with('fail', 'Title Already Exists in the same category');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function DeleteService($id)
    {
        if (Session::has('loginID')) {
            $ServiceModel = ServiceModel::findOrFail($id);
            $ServiceModel->delete();
            return redirect('/mohit-minerals-admin/manage-service')->with('success', 'Record Successfully Deleted.');
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }

    public function SelectAllActiveHomeDataFromFrontEnd()
    {
        $services = ServiceModel::where('ActiveStatus', 1)->where('DisplayOnHome', 1)
            ->orderBy('DisplayOrder', 'asc')
            ->get(['ServiceName', 'ServiceNameURL', 'ServiceImage', 'ServiceBannerImage', 'ServiceHeading', 'ServiceSmallDescription', 'ServiceIconImage', 'ServiceTagline', 'ServiceStorage']);
        $journey = JourneyModel::where('ActiveStatus', 1)->orderBy('JourneyID', 'asc')->get(['JourneyName', 'JourneyYear', 'SmallDescription']);
        $client = ClientModel::where('ActiveStatus', 1)->orderBy('DisplayOrder', 'asc')->get(['ClientName', 'ClientImage']);
        return response()->json([
            'homeService' => $services,
            'journey' => $journey,
            'client' => $client,
        ], 200);
    }

    public function SelectAllJourneyDataFromFrontEnd()
    {
        $journey = JourneyModel::where('ActiveStatus', 1)->orderBy('JourneyID', 'asc')->get(['JourneyName', 'JourneyYear', 'JourneyImage', 'SmallDescription', 'Description']);

        return response()->json([
            'journey' => $journey,
        ], 200);
    }

    public function SelectAllActiveServiceForListingPage()
    {
        $Service = ServiceModel::where('ActiveStatus', '=', 1)->orderBy('ServiceID', 'desc')->select('ServiceName', 'ServiceNameURL', 'ServiceImage', 'SmallDescription')->get();
        return view('FrontEndPanel.ServiceListing', ['Service' => $Service]);
    }
    public function BindServiceDataForFrontEnd($ServiceNameURL)
    {
        $service = ServiceModel::where('ServiceNameURL', $ServiceNameURL)->first();

        if ($service) {
            $ServiceID = $service->ServiceID;

            $MoreService = ServiceModel::where('ActiveStatus', 1)
                ->where('ServiceID', '<>', $ServiceID)
                ->orderBy('ServiceID', 'asc')
                ->take(7)
                ->select('ServiceName', 'ServiceNameURL', 'ServiceImage', 'PostedDate', 'ServiceTagline', 'ServiceStorage')
                ->get();

            $industry = ServiceIndustryModel::where('ServiceID', $ServiceID)
                ->whereHas('industry', function ($query) {
                    $query->where('ActiveStatus', 1); // Assuming amenities have an ActiveStatus column
                })
                ->with('industry')
                ->get();

            return response()->json([
                'service' => $service,
                'more_service' => $MoreService,
                'industry' => $industry
            ], 200);
        }

        // Handle not found case
        return response()->json([
            'message' => 'Service not found'
        ], 404);
    }
}
