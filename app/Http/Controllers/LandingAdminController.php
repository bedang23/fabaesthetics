<?php

namespace App\Http\Controllers;

use App\Support\LandingPages;
use App\Support\SeoPages;
use Illuminate\Http\Request;

/** Admin → Landing pages: switch each pillar landing page on/off (for Google Ads), preview, SEO. */
class LandingAdminController extends Controller
{
    public function index()
    {
        $pages = [];
        foreach (LandingPages::all() as $key => $p) {
            $pages[] = $p + [
                'live'      => LandingPages::isLive($key),
                'indexable' => SeoPages::indexable($key),
                'changed'   => LandingPages::changedAt($key),
                'leads'     => LandingPages::enquiries($p['slug']),
                'url'       => url($p['slug']),
            ];
        }
        return view('admin.landing.list', compact('pages'));
    }

    public function toggle(Request $request, string $key)
    {
        $page = LandingPages::find($key);
        abort_unless($page, 404);
        $live = $request->input('live') === '1';
        LandingPages::setLive($key, $live);
        return redirect('admin/landing-pages')->with('msg', LandingPages::plain($page['name']) . ($live
            ? ' is now LIVE at ' . url($page['slug'])
            : ' is now OFF — visitors get “page not found”.'));
    }
}
