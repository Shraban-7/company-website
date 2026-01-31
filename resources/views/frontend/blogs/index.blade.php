@extends('frontend.layouts.app')
@section('title', 'Blogs')
@section('content')

<?php
$topBlogs = $blogs->where('show_top', 1)->take(3);
$popularBlogs = $blogs->sortByDesc('views')->take(8);
$blogs = $blogs->take(8);
?>

<main class="mb-10">
    <div class=" bg-[#D4F8E3]">
        <div class="max-w-6xl w-11/12 mx-auto">
            <div class="py-16">
                <div class="grid grid-cols-12 gap-5">
                    @foreach ($topBlogs as $topBlog)
                    <div class="col-span-12 md:col-span-4">
                        <img src="{{ $topBlog->thumbnail }}" alt="Banner" class="object-cover duration-700 hover:scale-[1.1]" />
                        <p class="my-2">
                            <span class="uppercase inline-block bg-white border border-[#37A001] text-[#37A001] text-[10px] font-semibold px-3 py-1 rounded">{{ $topBlog->category->name }}</span>
                            <span class="text-gray-400 italic text-sm">
                                {{ $topBlog->created_at->format('d M Y') }}
                            </span>
                        </p>
                        <h2>
                            <a href="{{ route('blogs.show', $topBlog->slug) }}" class="text-xl font-bold mb-2 capitalize">{{ $topBlog->title }}</a>
                        </h2>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- blogs -->
    <div class="max-w-6xl w-11/12 mx-auto grid grid-cols-12 mt-10 gap-5">
        <div class="col-span-12 md:col-span-9">
            @foreach ($blogs as $blog)
            <div class="flex justify-center gap-5 mb-6 wow fadeInRight w-100">
                <div class="max-w-[250px] overflow-hidden">
                    <a href=" {{ route('blogs.show', $blog->slug) }}">
                        <img src="{{ $blog->thumbnail }}" alt="Banner" class="object-cover duration-700 hover:scale-[1.1]" />
                    </a>
                </div>
                <div>
                    <h2>
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="text-xl font-bold mb-2 capitalize">{{ $blog->title }}</a>
                    </h2>

                    <p class="my-2">
                        <span class="uppercase inline-block bg-white border border-[#37A001] text-[#37A001] text-[10px] font-semibold px-3 py-1 rounded">{{ $blog->category->name }}</span>
                        <span class="text-gray-400 italic text-sm">
                            {{ $blog->created_at->format('d M Y') }}
                        </span>
                    </p>
                    <p class="pr-1 mt-5">
                        {{ $blog->short_description }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="col-span-12 md:col-span-3">
            <h2>Most Popular</h2>
            @foreach ($popularBlogs as $popularBlog)
            <div class="flex justify-center gap-5 mb-6 wow fadeInRight">
                <div>
                    <span class="uppercase inline-block bg-white border border-[#37A001] text-[#37A001] text-[10px] font-semibold px-3 py-1 rounded">{{ $popularBlog->category->name }}</span>
                    <h2>
                        <a href="{{ route('blogs.show', $popularBlog->slug) }}" class="text-base font-semibold mb-2 capitalize">{{ $popularBlog->title }}</a>
                    </h2>
                    <p class="text-gray-400 italic text-sm">{{ $popularBlog->created_at->format('d M Y') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</main>

@endsection