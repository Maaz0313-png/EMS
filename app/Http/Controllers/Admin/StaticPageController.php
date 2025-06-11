<?php
namespace App\Http\Controllers\Admin;

use App\Models\StaticPage;
use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    public function show($slug)
    {
        $page = StaticPage::where('slug', $slug)->firstOrFail();
        return view('static_page', compact('page'));
    }

    public function edit($slug)
    {
        $page = StaticPage::where('slug', $slug)->firstOrFail();
        return view('admin.edit_static_page', compact('page'));
    }

    public function update(Request $request, $slug)
    {
        $page = StaticPage::where('slug', $slug)->firstOrFail();
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);
        $page->update($request->only('title', 'content'));
        return redirect()->route('admin.static_pages.edit', $slug)->with('success', 'Page updated successfully.');
    }
}
