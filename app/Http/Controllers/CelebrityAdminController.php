<?php

namespace App\Http\Controllers;

use App\Models\Celebrity;
use App\Support\Compliance;
use App\Support\Img;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

/** Admin → Celebrities: the "Trusted by celebrities" photos on the home page. */
class CelebrityAdminController extends Controller
{
    public function index()
    {
        $rows = Celebrity::orderBy('sort_order')->orderBy('id')->get();
        return view('admin.celebrities.list', compact('rows'));
    }

    public function create()
    {
        $next = (int) Celebrity::max('sort_order') + 10;
        return view('admin.celebrities.form', ['row' => new Celebrity(['sort_order' => $next, 'is_visible' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $row = new Celebrity($data);
        $row->image = ImageUpload::store($request->file('image'), 'images/celebs', $data['name']);
        $row->save();
        Img::warm($row->image);
        return redirect('admin/celebrities')->with('msg', $row->name . ' added to the home page' . ($row->is_visible ? '.' : ' (hidden for now).'));
    }

    public function edit(int $id)
    {
        return view('admin.celebrities.form', ['row' => Celebrity::findOrFail($id)]);
    }

    public function update(Request $request, int $id)
    {
        $row = Celebrity::findOrFail($id);
        $data = $this->validated($request, false);
        $row->fill($data);
        if ($request->hasFile('image')) {
            $row->image = ImageUpload::store($request->file('image'), 'images/celebs', $data['name']);
        }
        $row->save();
        Img::warm($row->image);
        return redirect('admin/celebrities')->with('msg', $row->name . ' saved.');
    }

    public function toggle(int $id)
    {
        $row = Celebrity::findOrFail($id);
        $row->is_visible = !$row->is_visible;
        $row->save();
        return redirect('admin/celebrities')->with('msg', $row->name . ($row->is_visible ? ' is now shown on the home page.' : ' is now hidden from the home page.'));
    }

    public function destroy(int $id)
    {
        $row = Celebrity::findOrFail($id);
        $row->delete();
        return redirect('admin/celebrities')->with('msg', $row->name . ' removed from the home page.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:120'],
            'image'      => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ], [
            'image.required' => 'Please choose a photo.',
            'image.max'      => 'The photo must be under 10 MB.',
            'image.uploaded' => 'The photo could not be uploaded (it may be too large). Please try a smaller photo, under 10 MB.',
            'image.mimes'    => 'Please upload a JPG, PNG or WebP photo (iPhone HEIC photos: share or export them as JPG first).',
        ]);
        if ($err = Compliance::error(['name' => $data['name']])) {
            abort(back()->withInput()->withErrors(['name' => $err]));
        }
        return [
            'name'       => trim($data['name']),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_visible' => $request->boolean('is_visible'),
        ];
    }
}
