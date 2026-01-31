<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use DOMDocument;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::get();

        $blogs = Blog::with('category', 'tags')->get();

        return view('frontend.blogs.index', compact('blogs', 'categories'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->first();

        if(!$blog) {
            return redirect('/');
        }

        $blog->load('category', 'tags');
        
        $blog->increment('views');

        $categories = BlogCategory::take(4)->get();

        return view('frontend.blogs.show', compact('blog', 'categories'));
        // try {
        //     $blog = Blog::findOrFail($id);

        //     $dom = new DOMDocument();
        //     $dom->loadHtml($blog->article, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        //     $headings = $dom->getElementsByTagName('h2');
        //     $pTags = $dom->getElementsByTagName('p');
        //     $ulTags = $dom->getElementsByTagName('ul');
        //     $olTags = $dom->getElementsByTagName('ol');
        //     $liTags = $dom->getElementsByTagName('li');
        //     $i = 1;

        //     foreach ($pTags as $pTag) {
        //         $classValue = 'text-lg';
        //         $pTag->setAttribute('class', $classValue);
        //     }

        //     foreach ($ulTags as $ulTag) {
        //         $classValue = 'list-disc';
        //         $ulTag->setAttribute('class', $classValue);
        //     }

        //     foreach ($liTags as $liTag) {
        //         $classValue = 'ml-6';
        //         $liTag->setAttribute('class', $classValue);
        //     }

        //     foreach ($olTags as $olTag) {
        //         $classValue = 'list-decimal';
        //         $olTag->setAttribute('class', $classValue);
        //     }

        //     foreach ($headings as $heading) {
        //         $classValue = 'text-2xl';
        //         $idValue = 'q-' . $i;

        //         // Add class and id attributes to each h1 element
        //         $heading->setAttribute('class', $classValue);
        //         $heading->setAttribute('id', $idValue);

        //         $i++;
        //     }
        //     // $blog->merge(['article' => $dom->saveHTML()]);
        //     $article = $dom->saveHTML();

        //     $blog->update([
        //         'is_popular' => $blog->is_popular + 1
        //     ]);

        //     $categories = BlogCategory::take(4)->get();
        //     return view('frontend.blogs.blog-details', compact('blog','article','categories'));
        // } catch (\Throwable $th) {
        //     return redirect()->back();
        // }
    }

    public function showBlogbyCategory($id = null)
    {
        if ($id === 'all') {
            $title = '';
            $blogs = Blog::paginate(20);
        } else {
            $blogs = Blog::where('category_id', $id)->paginate(20);
            if(count($blogs)>0){$title = $blogs[0]->category->title;}
            else{return redirect()->back();}
        }

        $popular = Blog::orderBy('is_popular', 'desc')
        ->take(5)
        ->get();

        $categories = BlogCategory::take(4)->get();
        return view('frontend.blogs.blog-by-category', compact('blogs','title','popular','categories'));
    }

    public function showBlogByTag($tag)
    {
        // Fetch blogs based on the tag
        $blogs = Blog::where('tags', 'like', '%' . $tag . '%')->paginate(20);
        $popular = Blog::orderBy('is_popular', 'desc')
        ->take(5)
        ->get();
        $tagName=$tag;

        $categories = BlogCategory::take(4)->get();
        return view('frontend.blogs.blog-by-tag', compact('blogs','tagName','popular','categories'));
    }
}
