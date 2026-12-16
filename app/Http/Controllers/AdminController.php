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
use Illuminate\Support\Facades\Schema;
use App\Support\Img;
use App\Support\Compliance;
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
                $request->session()->regenerate(); // new session id after login (prevents session fixation)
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
            $monthStart = now()->startOfMonth();
            $count = fn ($table, $from = null) => DB::table($table)->when($from, fn ($q) => $q->where('created_at', '>=', $from))->count();
            $stats = [
                ['label' => 'Contact enquiries this month', 'value' => $count('contacts', $monthStart), 'sub' => number_format($count('contacts')) . ' in total', 'icon' => 'fa-address-card', 'url' => url('admin/contact')],
                ['label' => 'Landing page enquiries this month', 'value' => $count('forms', $monthStart), 'sub' => number_format($count('forms')) . ' in total', 'icon' => 'fa-bullhorn', 'url' => url('admin/enquiryform')],
                ['label' => 'Treatments', 'value' => $count('services'), 'sub' => 'Services pages', 'icon' => 'fa-th-list', 'url' => url('admin/service/list')],
                ['label' => 'Blog posts', 'value' => $count('blogs'), 'sub' => 'Published articles', 'icon' => 'fa-newspaper', 'url' => url('admin/blog/list')],
            ];
            // Latest enquiries from both forms, newest first
            $pick = fn ($table, $kind) => DB::table($table)->orderByDesc('id')->limit(8)->get()->map(fn ($r) => (object) [
                'kind' => $kind, 'name' => $r->name, 'phone' => $r->phone, 'email' => $r->email, 'message' => $r->message,
                'treatment' => $r->treatment ?? null, 'created_at' => $r->created_at, 'id' => $r->id,
                'utm_source' => $r->utm_source ?? null, 'utm_medium' => $r->utm_medium ?? null, 'utm_campaign' => $r->utm_campaign ?? null, 'page_url' => $r->page_url ?? null,
            ]);
            $latest = $pick('contacts', 'Contact')->concat($pick('forms', 'Landing page'))
                ->sortByDesc(fn ($r) => $r->created_at ? strtotime($r->created_at) : 0)->take(8)->values();
            return view('admin/dashboard', compact('stats', 'latest'));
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

        $rows = [['#', 'Date', 'Name', 'Email', 'Phone', 'Treatment', 'Message', 'Page', 'UTM Source', 'UTM Medium', 'UTM Campaign']];
        foreach ($query->get() as $lead) {
            $rows[] = [
                $lead->id,
                $lead->created_at ? \Carbon\Carbon::parse($lead->created_at)->format('d M Y, g:i A') : 'Not recorded',
                $lead->name,
                $lead->email,
                $lead->phone,
                $lead->treatment ?? '',
                $lead->message,
                $lead->page_url ?? '',
                $lead->utm_source ?? '',
                $lead->utm_medium ?? '',
                $lead->utm_campaign ?? '',
            ];
        }

        $label = $month === 'all' ? 'all' : \Carbon\Carbon::createFromFormat('Y-m-d', $month . '-01')->format('M-Y');
        $filename = Str::slug($tables[$source]) . '-' . strtolower($label) . '.xlsx';

        return response(\App\Support\SimpleXlsx::build($rows, [7, 20, 24, 30, 16, 24, 60, 40, 14, 14, 20], $tables[$source]), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store',
        ]);
    }





    /** Drug brand names are not allowed anywhere on the site (config/compliance.php). */
    private function complianceError(Request $request): ?string
    {
        return Compliance::error([
            'title' => $request->input('title'),
            'URL' => $request->input('slug'),
            'content' => $request->input('content'),
            'SEO title' => $request->input('seo_title'),
            'meta description' => $request->input('seo_description'),
            'summary' => $request->input('excerpt'),
            'focus keyword' => $request->input('focus_keyword'),
            'image alt text' => $request->input('image_alt'),
            'FAQs' => array_merge((array) $request->input('faq_q', []), (array) $request->input('faq_a', [])),
            'image file name' => $request->hasFile('featured_image') ? $request->file('featured_image')->getClientOriginalName() : null,
        ]);
    }

    /**
     * Shared field mapping for services and blogs, including the SEO fields.
     * Slugs are normalised so URLs are always clean (lowercase-hyphenated).
     */
    private function fillContent($record, Request $request, string $type): void
    {
        $record->title = $request->input('title');
        $record->slug = Str::slug($request->input('slug') ?: $request->input('title'));
        $record->category = $request->input('category');
        $record->content = $request->input('content');
        // Empty = use the built-in default; stored as '' because the live MySQL columns are NOT NULL
        $record->seo_title = (string) $request->input('seo_title', '');
        $record->seo_description = (string) $request->input('seo_description', '');

        if ($request->hasFile('featured_image')) {
            $imageName = time() . '.' . $request->featured_image->extension();
            $record->featured_image = str_replace('\\', '/', $request->featured_image->move('images', $imageName));
        }

        if (!Schema::hasColumn($record->getTable(), 'faqs')) return; // migration not run yet

        $record->excerpt = $request->input('excerpt');
        $record->focus_keyword = $request->input('focus_keyword');
        $record->image_alt = $request->input('image_alt');
        $record->canonical_url = $request->input('canonical_url') ?: null;
        $record->noindex = !$request->boolean('indexed'); // switch reads "Show in Google"

        if (Schema::hasColumn($record->getTable(), 'og_image')) {
            if ($request->hasFile('og_image')) {
                $file = $request->file('og_image');
                $record->og_image = str_replace('\\', '/', $file->move('images', 'og-' . $type . '-' . time() . '.' . $file->extension()));
                \App\Support\Img::warm($record->og_image);
            } elseif ($request->boolean('og_image_remove')) {
                $record->og_image = null;
            }
            // "SEO done": keep the original date while it stays ticked
            $record->seo_reviewed_at = $request->boolean('seo_done') ? ($record->seo_reviewed_at ?: now()) : null;
        }

        $faqs = [];
        foreach ((array) $request->input('faq_q', []) as $i => $q) {
            $a = $request->input('faq_a.' . $i);
            if (trim((string) $q) !== '' && trim((string) $a) !== '') {
                $faqs[] = ['q' => trim($q), 'a' => trim($a)];
            }
        }
        $record->faqs = $faqs ? json_encode($faqs, JSON_UNESCAPED_UNICODE) : null;

        if ($type === 'service') {
            foreach (['price_from', 'duration', 'sessions', 'downtime'] as $f) {
                $record->{$f} = $request->input($f);
            }
        } else {
            $record->author_name = $request->input('author_name');
            $record->reviewed_by = $request->input('reviewed_by');
        }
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
        if (!session()->has('user')) return view('admin/login');
        if ($e = $this->complianceError($request)) return back()->withInput()->withErrors(['compliance' => $e]);
        if (!$request->hasFile('featured_image')) {
            return back()->withInput()->with('mesg', 'No file uploaded');
        }
        $record = new Service;
        $this->fillContent($record, $request, 'service');
        $record->save();
        Img::warm($record->featured_image);
        return redirect('admin/service/list')->with('mesg', 'Data saved successfully');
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
         if (!session()->has('user')) return view('admin/login');
        if ($e = $this->complianceError($request)) return back()->withInput()->withErrors(['compliance' => $e]);
         $record = Service::find($request->id);
         if (!$record) {
             return redirect('admin/service/list')->with('mesg', 'Record not found!');
         }
         $this->fillContent($record, $request, 'service');
         $record->save();
         Img::warm($record->featured_image);
         return redirect('admin/service/list')->with('mesg', 'Data saved successfully');
     }


     public function deleteservice(Request $request)
    {
        if (!session()->has('user')) return view('admin/login');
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
        if (!session()->has('user')) return view('admin/login');
        if ($e = $this->complianceError($request)) return back()->withInput()->withErrors(['compliance' => $e]);
        if (!$request->hasFile('featured_image')) {
            return back()->withInput()->with('mesg', 'No file uploaded');
        }
        $record = new Blog;
        $this->fillContent($record, $request, 'blog');
        $record->save();
        Img::warm($record->featured_image);
        return redirect('admin/blog/list')->with('mesg', 'Data saved successfully');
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
         if (!session()->has('user')) return view('admin/login');
        if ($e = $this->complianceError($request)) return back()->withInput()->withErrors(['compliance' => $e]);
         $record = Blog::find($request->id);
         if (!$record) {
             return redirect('admin/blog/list')->with('mesg', 'Record not found!');
         }
         $this->fillContent($record, $request, 'blog');
         $record->save();
         Img::warm($record->featured_image);
         return redirect('admin/blog/list')->with('mesg', 'Data saved successfully');
     }


     public function deleteblog(Request $request)
    {
        if (!session()->has('user')) return view('admin/login');
        $record=Blog::where('id', $request['id'])->delete();
        return redirect('admin/blog/list')->with('msg', 'Data deleted successfully!');
     }


}
