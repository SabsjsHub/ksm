<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('sort_order')->orderBy('id')->get();
        $nextOrder = ((int) Post::max('sort_order')) + 1;

        return view('admin.posts.index', compact('posts', 'nextOrder'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'value' => 'nullable|string|max:255|unique:posts,value',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $rawValue = trim((string) ($validated['value'] ?? ''));
        if ($rawValue === '') {
            $ascii = Str::upper(Str::ascii($validated['name']));
            $ascii = trim(preg_replace('/\s+/', ' ', $ascii));
            $rawValue = $ascii !== '' ? $ascii : trim($validated['name']);
        }

        // Ensure uniqueness if auto-generated value collides
        $candidate = $rawValue;
        $suffix = 2;
        while (Post::where('value', $candidate)->exists()) {
            $candidate = $rawValue . ' ' . $suffix;
            $suffix++;
        }

        Post::create([
            'name' => trim($validated['name']),
            'value' => $candidate,
            'sort_order' => $validated['sort_order'] ?? (((int) Post::max('sort_order')) + 1),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
        ]);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post "' . $validated['name'] . '" added successfully!');
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'value' => ['required', 'string', 'max:255', Rule::unique('posts', 'value')->ignore($post->id)],
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $post->update([
            'name' => trim($validated['name']),
            'value' => trim($validated['value']),
            'sort_order' => $validated['sort_order'] ?? $post->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post "' . $post->name . '" updated successfully!');
    }

    public function toggle($id)
    {
        $post = Post::findOrFail($id);
        $post->is_active = !$post->is_active;
        $post->save();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post "' . $post->name . '" is now ' . ($post->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $name = $post->name;
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Post "' . $name . '" deleted successfully.');
    }
}
