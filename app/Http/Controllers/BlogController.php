<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function ManageBlog(Request $request)
    {
        if (Session::has('loginID')) {
            $PageSize = $request['PageSize'] ?? "25";
            $BlogTypeFilter = $request['BlogType'] ?? "";
            $ActiveStatus = $request['ActiveStatus'] ?? "";
            $search = isset($request['search']) ? str_replace('+', ' ', $request['search']) : "";
            $BlogType = BlogModel::select('BlogType')
                ->distinct()
                ->orderBy('BlogType', 'asc')
                ->get();

            $query = BlogModel::query();
            if ($ActiveStatus != "") {
                $query->where('ActiveStatus', '=', intval($ActiveStatus));
            }
            if ($BlogTypeFilter) {
                $query->where('BlogType', $BlogTypeFilter);
            }
            if ($search != "") {
                $query->where('BlogName', 'LIKE', "%$search%")->orWhere('BlogNameURL', 'LIKE', "%$search%");
            }
            $Blog = $query->orderBy('BlogID', 'desc')->paginate($PageSize);
            return view('BackEndPanel.ManageBlog', ['Blog' => $Blog, 'BlogType' => $BlogType]);
        } else {
            return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
        }
    }
    public function FillData(Request $request)
    {
        $id = $request['id'] ?? "";
        if ($id  != "") {
            if (Session::has('loginID')) {
                $Blog = BlogModel::findOrFail($id);
                return view('BackEndPanel.AddUpdBlog', ['Blog' => $Blog]);
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        } else {
            if (Session::has('loginID')) {
                return view('BackEndPanel.AddUpdBlog');
            } else {
                return redirect('/mohit-minerals-admin/home')->with('Permission', 'You have no permission for this action.');
            }
        }
    }
    public function SaveBlog(Request $request)
    {
        if (Session::has('loginID')) {
            $request->validate([
                'BlogName' => 'required',
                'BlogNameURL' => 'required',
                'BlogImage' => 'required|image|mimes:jpg,png,jpeg,gif,svg',
                'BlogBannerImage' => 'required|image|mimes:jpg,png,jpeg,gif,svg'
            ]);
            $BlogModel = new BlogModel();
            $BlogNameURL = Str::slug($request->input('BlogNameURL')); // Clean URL format
            $BlogModel->BlogType = $request->input('BlogType');
            $BlogModel->BlogName = $request->input('BlogName');
            $BlogModel->BlogNameURL = $BlogNameURL;
            $BlogModel->Description = $request->input('Description');
            $BlogModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $BlogModel->MetaTitle = $request->input('MetaTitle');
            $BlogModel->MetaKeywords = $request->input('MetaKeywords');
            $BlogModel->MetaDescriptions = $request->input('MetaDescriptions');
            $BlogModel->MetaSchema = $request->input('MetaSchema');
            $BlogModel->PostedDate = $request->input('PostedDate') ?? date('Y-m-d H:i:s');
            $BlogModel->CreatedBy = Session::get('FullName') ?? 'Admin';
            $BlogModel->CreatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = BlogModel::where('BlogName', $request->input('BlogName'))->where('BlogType', $request->input('BlogType'))->first();
            if (!$data) {
                if ($request->hasFile('BlogImage') && $request->file('BlogImage')->isValid()) {
                    $Imagename = $BlogNameURL . '.' . $request->file('BlogImage')->getClientOriginalExtension();
                    $request->file('BlogImage')->move(('BackEndImage/BlogImage'), $Imagename);
                    $BlogModel->BlogImage = $Imagename;
                }
                if ($request->hasFile('BlogBannerImage') && $request->file('BlogBannerImage')->isValid()) {
                    $BlogBannerImagename = $BlogNameURL . '-banner.' . $request->file('BlogBannerImage')->getClientOriginalExtension();
                    $request->file('BlogBannerImage')->move(('BackEndImage/BlogImage'), $BlogBannerImagename);
                    $BlogModel->BlogBannerImage = $BlogBannerImagename;
                }
                $BlogModel->save();
                return redirect('/mohit-minerals-admin/manage-blog')->with('success', 'Blog Added Successfully');
            } else {
                return redirect('/mohit-minerals-admin/addupd-blog')->with('fail', 'Title Already Exists in the same category');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function updateBlog(Request $request, $id)
    {
        if (Session::has('loginID')) {
            $BlogModel = BlogModel::findOrFail($id); // Fetch blog entry using MySQL `id`
            $request->validate([
                'BlogName' => 'required',
                'BlogNameURL' => 'required'
            ]);
            $BlogNameURL = Str::slug($request->input('BlogNameURL'));
            $BlogModel->BlogType = $request->input('BlogType');
            // Update necessary fields
            $BlogModel->BlogName = $request->input('BlogName');
            $BlogModel->BlogNameURL = $BlogNameURL;
            $BlogModel->Description = $request->input('Description');
            $BlogModel->ActiveStatus = $request->input('ActiveStatus') == 'on' ? 1 : 0;
            $BlogModel->MetaTitle = $request->input('MetaTitle');
            $BlogModel->MetaKeywords = $request->input('MetaKeywords');
            $BlogModel->MetaDescriptions = $request->input('MetaDescriptions');
            $BlogModel->MetaSchema = $request->input('MetaSchema');
            $BlogModel->PostedDate = $request->input('PostedDate') ?? date('Y-m-d H:i:s');
            $BlogModel->UpdatedBy = Session::get('FullName') ?? 'Admin';
            $BlogModel->UpdatedOn = date('Y-m-d H:i:s');
            // Check for existing data
            $data = BlogModel::where('BlogID', '!=', $id) // MySQL `id`
                ->where('BlogName', $request->input('BlogName'))->where('BlogType', $request->input('BlogType'))
                ->first();
            if (!$data) {
                if ($request->hasFile('BlogImage') && $request->file('BlogImage')->isValid()) {
                    $Imagename = $BlogNameURL . '.' . $request->file('BlogImage')->getClientOriginalExtension();
                    $request->file('BlogImage')->move(('BackEndImage/BlogImage'), $Imagename);
                    $BlogModel->BlogImage = $Imagename;
                }
                if ($request->hasFile('BlogBannerImage') && $request->file('BlogBannerImage')->isValid()) {
                    $BlogBannerImagename = $BlogNameURL . '-banner.' . $request->file('BlogBannerImage')->getClientOriginalExtension();
                    $request->file('BlogBannerImage')->move(('BackEndImage/BlogImage'), $BlogBannerImagename);
                    $BlogModel->BlogBannerImage = $BlogBannerImagename;
                }
                $BlogModel->save();
                return redirect('/mohit-minerals-admin/manage-blog')->with('success', 'Blog Update Successfully');
            } else {
                return back()->with('fail', 'Title Already Exists in the same category');
            }
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function DeleteBlog($id)
    {
        if (Session::has('loginID')) {
            $BlogModel = BlogModel::findOrFail($id);
            $BlogModel->delete();
            return redirect('/mohit-minerals-admin/manage-blog')->with('success', 'Record Successfully Deleted.');
        } else {
            return redirect('/mohit-minerals-admin/login');
        }
    }
    public function SelectAllActiveBlogForListingPage()
    {
        $Blog = BlogModel::where('ActiveStatus', '=', 1)->orderBy('BlogID', 'desc')->select('BlogName', 'BlogNameURL', 'BlogImage','PostedDate')->get();
        return response()->json([
            'message' => 'Blog Fetched Succcesfully',
            'result' => $Blog
        ], 200);
    }
    public function BindBlogDataForFrontEnd($BlogNameURL)
    {
        $Blog = BlogModel::where('BlogNameURL', $BlogNameURL)->first();

        if (!$Blog) {
            return response()->json(['error' => 'Blog Not Found'], 404);
        }
        $MoreBlog = BlogModel::where('ActiveStatus', 1)
            ->where('BlogID', '<>', $Blog->BlogID)
            ->take(7)
            ->select('BlogName', 'BlogNameURL', 'BlogImage', 'PostedDate','Description')
            ->get();

        return response()->json([
            'result' => $Blog,
            'MoreBlog' => $MoreBlog,
        ], 200);
    }
}