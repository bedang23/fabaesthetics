<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Contacts;
use App\Models\Service;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Auth;


class AdminController extends Controller
{

    public function index()
    {
        if(session()->has('user')) {
            return redirect('admin/dashboard');
        } else {
            return view('admin/login');
        }
    }

    public function doLogin(Request $request)
    {
            $username = $request['username'];
            $password =$request['password'];
            $admin = Admin::doLogin($username , $password);
            if(!empty($admin)){
                $session = session()->put('user',$username);
                $sessionuser = session()->put('userdata',$admin);
                $value=session()->get('user');
                if (isset($value)){
                      return redirect('admin/dashboard');
                }
                else{

                    $msg = "Incorrect Credentials!!";
                     return view('admin/login',compact('msg'));
                }
            }
            else{
                $msg = "Incorrect Credentials!!";
                return view('admin/login',compact('msg'));
            }

    }

    public function login()
    {
        if(session()->has('user')) {
            return redirect('admin/dashboard');
        } else {
            return view('admin/login');
        }
    }

    public function dashboard()
    {
        $value=session()->get('user');
       //echo "<pre>";print_r($value);exit;
        if(isset($value))
        {
            return view('admin/dashboard');
        }
        else{
            return view('admin/login');
        }
    }

    public function logout()
    {
        if(session()->has('user')) {
            session()->forget('user');
            return redirect('admin')->with('success', 'You have been logged out successfully.');
        } else {
            return redirect('admin')->with('error', 'You are not logged in.');
        }
    }


    public function enquiryform(){
        if (session::has('user')){
            $enquiries = DB::table('forms')->orderByDesc('id')->get();
            $months = $this->leadMonths($enquiries);
            $source = 'forms';
            return view('admin/enquiry', compact('enquiries', 'months', 'source'));
        } else {
            return view('admin/login');
        }
    }


    public function contact(){
        if (session::has('user')){
            $contacts = DB::table('contacts')->orderByDesc('id')->get();
            $months = $this->leadMonths($contacts);
            $source = 'contacts';
            return view('admin/contact', compact('contacts', 'months', 'source'));
        } else {
            return view('admin/login');
        }
    }

    // Distinct months (newest first) that have leads, as ['2026-10' => 'October 2026']
    private function leadMonths($rows)
    {
        return collect($rows)
            ->filter(fn ($r) => !empty($r->created_at))
            ->map(fn ($r) => \Carbon\Carbon::parse($r->created_at)->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->mapWithKeys(fn ($m) => [$m => \Carbon\Carbon::createFromFormat('Y-m-d', $m . '-01')->format('F Y')])
            ->all();
    }

    // Download contact / landing-page leads as an Excel file, for one month or all time
    public function exportleads(Request $request){
        if (!session::has('user')){
            return view('admin/login');
        }

        $tables = ['contacts' => 'Contact Enquiries', 'forms' => 'Landing Page Enquiries'];
        $source = $request->query('source');
        if (!isset($tables[$source])) {
            abort(404);
        }

        $month = (string) $request->query('month', 'all');
        $query = DB::table($source)->orderBy('id');
        if ($month !== 'all') {
            if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
                abort(404);
            }
            $start = \Carbon\Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfDay();
            $query->whereBetween('created_at', [$start, $start->copy()->endOfMonth()]);
        }

        $rows = [['#', 'Date', 'Name', 'Email', 'Phone', 'Message']];
        foreach ($query->get() as $lead) {
            $rows[] = [
                $lead->id,
                $lead->created_at ? \Carbon\Carbon::parse($lead->created_at)->format('d M Y, g:i A') : '',
                $lead->name,
                $lead->email,
                $lead->phone,
                $lead->message,
            ];
        }

        $label = $month === 'all' ? 'all' : \Carbon\Carbon::createFromFormat('Y-m-d', $month . '-01')->format('M-Y');
        $filename = Str::slug($tables[$source]) . '-' . strtolower($label) . '.xlsx';

        return response(\App\Support\SimpleXlsx::build($rows, [7, 20, 24, 30, 16, 70], $tables[$source]), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store',
        ]);
    }




    //Service
    public function servicelist()
    {
      $value=session()->get('user');
      if(isset($value))
      {
      $record_details = Service::orderByDesc('created_at')->orderByDesc('id')->get();
      return view('admin/service/list', compact('record_details'));
      }
      else{
          return view('admin/login');
      }
    }

    public function servicecreate(Request $request)
    {
      $value=session()->get('user');
      if(isset($value))
      {
      return view('admin/service/create');
      }
      else{
          return view('admin/login');
      }
    }

    public function saveservice(Request $request)
    {
        if ($request->hasFile('featured_image')) {
            $imageName = time().'.'.$request->featured_image->extension();

            $newRecord = new Service;
            $newRecord->title = $request->input('title');
            $newRecord->seo_title = $request->input('seo_title');
            $newRecord->slug = $request->input('slug');
            $newRecord->featured_image = str_replace('\\', '/', $request->featured_image->move('images', $imageName));
            $newRecord->seo_description = $request->input('seo_description');
            $newRecord->category = $request->input('category');
            $newRecord->content = $request->input('content');

            $newRecord->save();

            $mesg = "Data saved successfully";
        } else {
            $mesg = "No file uploaded"; // Provide a message indicating no file was uploaded
            return back()->with('mesg', $mesg);
        }
        return redirect('admin/service/list')->with('mesg', $mesg);
    }


    public function serviceedit($id)
    {
      $value=session()->get('user');
      if(isset($value))
      {
      $edit_article_details = Service::where('id',$id)->first();
      return view('admin/service/edit',compact('edit_article_details'));
      }
      else{
          return view('admin/login');
      }
     }

     public function updateservice(Request $request)
     {
         $mesg = "";

         $newRecord = Service::find($request->id);

         if (!$newRecord) {
             return redirect('admin/service/list')->with('mesg', 'Record not found!');
         }

         $newRecord->title = $request->input('title');
         $newRecord->seo_title = $request->input('seo_title');
         $newRecord->slug = $request->input('slug');
         $newRecord->seo_description = $request->input('seo_description');
         $newRecord->category = $request->input('category');
         $newRecord->content = $request->input('content');

         // Handle featured image upload
         if ($request->hasFile('featured_image')) {
             $imageName = time().'.'.$request->featured_image->extension();
             $imagePath = str_replace('\\', '/', $request->featured_image->move('images', $imageName));
             $newRecord->featured_image = $imagePath;
         }

         $newRecord->save();

         $mesg = "Data saved successfully";

         return redirect('admin/service/list')->with('mesg', $mesg);
     }


     public function deleteservice(Request $request)
    {
        $record=Service::where('id', $request['id'])->delete();
        return redirect('admin/service/list')->with('msg', 'Data deleted successfully!');
     }




    //Blog
    public function bloglist()
    {
      $value=session()->get('user');
      if(isset($value))
      {
      $record_details = Blog::orderByDesc('created_at')->orderByDesc('id')->get();
      return view('admin/blog/list', compact('record_details'));
      }
      else{
          return view('admin/login');
      }
    }

    public function blogcreate(Request $request)
    {
      $value=session()->get('user');
      if(isset($value))
      {
      return view('admin/blog/create');
      }
      else{
          return view('admin/login');
      }
    }

    public function saveblog(Request $request)
    {
        if ($request->hasFile('featured_image')) {
            $imageName = time().'.'.$request->featured_image->extension();

            $newRecord = new Blog;
            $newRecord->title = $request->input('title');
            $newRecord->seo_title = $request->input('seo_title');
            $newRecord->slug = $request->input('slug');
            $newRecord->featured_image = str_replace('\\', '/', $request->featured_image->move('images', $imageName));
            $newRecord->seo_description = $request->input('seo_description');
            $newRecord->category = $request->input('category');
            $newRecord->content = $request->input('content');

            $newRecord->save();

            $mesg = "Data saved successfully";
        } else {
            $mesg = "No file uploaded"; // Provide a message indicating no file was uploaded
            return back()->with('mesg', $mesg);
        }
        return redirect('admin/blog/list')->with('mesg', $mesg);
    }


    public function blogedit($id)
    {
      $value=session()->get('user');
      if(isset($value))
      {
      $edit_blog_details = Blog::where('id',$id)->first();
      return view('admin/blog/edit',compact('edit_blog_details'));
      }
      else{
          return view('admin/login');
      }
     }

     public function updateblog(Request $request)
     {
         $mesg = "";

         $newRecord = Blog::find($request->id);

         if (!$newRecord) {
             return redirect('admin/blog/list')->with('mesg', 'Record not found!');
         }

         $newRecord->title = $request->input('title');
         $newRecord->seo_title = $request->input('seo_title');
         $newRecord->slug = $request->input('slug');
         $newRecord->seo_description = $request->input('seo_description');
         $newRecord->category = $request->input('category');
         $newRecord->content = $request->input('content');

         // Handle featured image upload
         if ($request->hasFile('featured_image')) {
             $imageName = time().'.'.$request->featured_image->extension();
             $imagePath = str_replace('\\', '/', $request->featured_image->move('images', $imageName));
             $newRecord->featured_image = $imagePath;
         }

         $newRecord->save();

         $mesg = "Data saved successfully";

         return redirect('admin/blog/list')->with('mesg', $mesg);
     }


     public function deleteblog(Request $request)
    {
        $record=Blog::where('id', $request['id'])->delete();
        return redirect('admin/blog/list')->with('msg', 'Data deleted successfully!');
     }


}
