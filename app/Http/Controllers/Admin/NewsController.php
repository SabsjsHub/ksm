<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends Controller
{
   public function create()
{
    $allNews = \App\Models\News::latest()->paginate(3); 
    return view('admin.news.create', compact('allNews'));
}
public function toggle($id)
{
    $news = \App\Models\News::findOrFail($id);
    $news->is_active = !$news->is_active;
    $news->save();

    return redirect()->back()->with('success', 'स्थिति को सफलतापूर्वक बदला गया!');
}


    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    $data = $request->only(['title', 'content']);
    $data['is_active'] = $request->has('is_active');

    if ($request->hasFile('image')) {
        // Upload image to public/uploads/news
        $filename = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/news'), $filename);
        $data['image'] = 'uploads/news/' . $filename; // store relative public path
    }

    News::create($data);

    return redirect()->route('admin.news.create')->with('success', 'समाचार सफलतापूर्वक जोड़ा गया!');
}

}

