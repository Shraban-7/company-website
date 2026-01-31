<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Models\User;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest('id')->paginate(16);

        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $categories = BlogCategory::get();
        $tags = BlogTag::get();
        $users = User::get();

        return view('admin.blogs.create', compact('categories', 'tags', 'users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:blog_categories,id',
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string',
            'short_description' => 'required|string',
            'body' => 'required|string',
            'tags' => 'nullable',
            'show_top' => 'nullable|boolean',
        ]);

        $data['slug'] = str_slug($data['title']);
        $data['show_top'] = $request->show_top == 1 ? 1 : 0;

        if ($request->hasFile('banner')) {
            $data['banner'] = upload_file($request->file('banner'), 'blogs');
        }

        $blog = Blog::create($data);

        $tag_ids = [];
        $tags = $request->tags ?? [];

        foreach ($tags as $tag) {
            if (is_numeric($tag)) {
                $tag_ids[] = $tag;
            } else {
                $newTag = BlogTag::create(['name' => $tag]);
                $tag_ids[] = $newTag->id;
            }
        }

        if (!empty($tag_ids)) {
            $blog->tags()->attach($tag_ids);
        }

        return redirect()->back()->with('success', 'Blog published successfully');
    }

    public function edit(Blog $blog)
    {
        $blog->load('tags');

        $categories = BlogCategory::get();
        $tags = BlogTag::get();
        $users = User::get();

        return view('admin.blogs.edit', compact('categories', 'tags', 'users', 'blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:blog_categories,id',
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string',
            'short_description' => 'required|string',
            'body' => 'required|string',
            'tags' => 'nullable',
            'show_top' => 'nullable|boolean',
        ]);

        $data['slug'] = str_slug($data['title']);
        $data['show_top'] = $request->show_top == 1 ? 1 : 0;

        if ($request->hasFile('banner')) {
            
            delete_file($blog->banner);

            $data['banner'] = upload_file($request->file('banner'), 'blogs');
        }

        $blog->update($data);

        $tag_ids = [];
        $tags = $request->tags ?? [];

        foreach ($tags as $tag) {
            if (is_numeric($tag)) {
                $tag_ids[] = $tag;
            } else {
                $newTag = BlogTag::create(['name' => $tag]);
                $tag_ids[] = $newTag->id;
            }
        }

        $blog->tags()->sync($tag_ids);

        return redirect()->back()->with('success', 'Blog updated successfully');
    }

    public function delete(Blog $blog)
    {
        $blog->delete();

        return redirect()->back()->with('success', 'Blog deleted successfully');
    }

    public function updatVisibility(Blog $blog)
    {
        $blog->is_active = ! $blog->is_active;
        $blog->save();

        return redirect()->back()->with('success', 'Visibility updated successfully');
    }
}
