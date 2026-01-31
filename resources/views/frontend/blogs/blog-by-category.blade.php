@extends('frontend.layouts.app')
@section('title', 'Blog')
@section('content')
    <main>
        {{-- <div class="w-full h-[35vh] bg-no-repeat bg-center flex justify-center items-center"
            style="
        background-image: url(https://images.pexels.com/photos/1416530/pexels-photo-1416530.jpeg);
      ">
            <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold"
                style="background: linear-gradient(181deg, #05162a, #000000a1)">
                Blog | {{ $title ? $title : 'All' }}
            </h1>
        </div> --}}

        <div class="w-100 flex justify-center mb-7">
            <div
                class="bg-white w-9/12 border rounded-b-md overflow-hidden shadow-[rgba(50,50,93,0.25)_0px_6px_12px_-2px,_rgba(0,0,0,0.3)_0px_3px_7px_-3px]">
                <div class="py-1 px-1">
                    <div class="items-section grid grid-cols-6">
                        <!-- Show initial set of items (5 in this example) -->
                        <div class=" initial-items col-span-5 px-1 py-1">
                            <a href="{{ route('showBlogByCategory', ['id' => 'all']) }}"><span
                                    class="text-center mx-2 uppercase normal-case inline-block bg-white border border-[#37A001] text-[#37A001] text-[10px] font-semibold px-3 py-1 rounded"
                                    style="font-size: .9rem">All</span></a>
                            @foreach ($categories as $category)
                                @if (count($category->blog) > 0 && $loop->index < 7)
                                    <a href="{{ route('showBlogByCategory', ['id' => $category->id]) }}"> <span
                                            class="text-center col-span-1 mx-2 uppercase normal-case inline-block bg-white border border-[#37A001] text-[#37A001] text-[10px] font-semibold px-3 py-1 rounded"
                                            style="font-size: .9rem">{{ $category->title }}</span></a>
                                @endif
                            @endforeach
                        </div>
                        <div class="col-span-1 text-center py-2">
                            <!-- Button to expand or collapse -->
                            <button class="text-blue-600 hover:underline focus:outline-none" onclick="toggleItems()">
                                {{-- <span>Show More</span> --}}
                                <i class="fa-solid fa-chevron-down"></i>
                            </button>
                        </div>
                    </div>
                    <div class="blog_overlay" onclick="toggleItems()"></div>
                    <div class="blog_expanded-content">
                        <!-- Show all items when expanded -->
                        @foreach ($categories as $category)
                            @if (count($category->blog) > 0)
                                <a href="{{ route('showBlogByCategory', ['id' => $category->id]) }}"> <span
                                        class="text-center col-span-1 mx-2 uppercase normal-case inline-block bg-white border border-[#37A001] text-[#37A001] text-[10px] font-semibold px-3 py-1 rounded"
                                        style="font-size: .9rem">{{ $category->title }}</span></a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-6xl w-11/12 mx-auto grid grid-cols-12 mt-16 mb-16 gap-5">
            <div class="col-span-12 md:col-span-9">
                @if ($blogs)
                    @foreach ($blogs as $blog)
                        <div class="flex justify-center gap-5 mb-6 wow fadeInRight">
                            <div class="max-w-[250px] overflow-hidden">
                                <a href=" {{ route('blogs.showDetails', ['id' => $blog->id]) }}">
                                    <img src="{{ asset('storage/blog/banner/' . $blog->banner) }}" alt="Banner"
                                        class="object-cover duration-700 hover:scale-[1.1]" />
                                </a>
                            </div>
                            <div>
                                <a href="{{ route('blogs.showDetails', ['id' => $blog->id]) }}"
                                    class="text-base font-semibold mb-2 capitalize">{{ $blog->title }}</a>
                                <p class="my-2">
                                    <span
                                        class="uppercase normal-case inline-block bg-white border border-[#37A001] text-[#37A001] text-[10px] font-semibold px-3 py-1 rounded">{{ $blog->category->title }}</span>
                                    <span class="text-gray-400 italic text-sm">
                                        {{ $blog->created_at }}
                                    </span>
                                </p>
                                <p class="pr-1 line-clamp-3">
                                    {{ $blog->short_description }}
                                </p>
                            </div>
                        </div>
                        {{-- pagination --}}
                        <div class="flex justify-center">
                            <div class="w-8/12 mb-10">
                                {{ $blogs->links() }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <h1>No Data</h1>
                @endif

            </div>

            <div class="col-span-12 md:col-span-3">
                <h4 class="capitalize text-xl font-semibold mb-3">Most Popular</h4>
                @if ($popular)
                    @foreach ($popular as $key => $blog)
                        <div class="py-2 border-b border-[#c2c2c2]">
                            @if ($key == 0)
                                <a href=" {{ route('blogs.showDetails', ['id' => $blog->id]) }}">
                                    <img src="{{ asset('storage/blog/banner/' . $blog->banner) }}" alt="image"
                                        class="w-[80%] mx-auto" />
                                </a>
                            @endif
                            <span
                                class="uppercase inline-block bg-white border border-[#37A001] text-[#37A001] text-[10px] px-3 py-1 rounded font-semibold mt-2 mb-2">{{ $blog->category->title }}</span>
                            <a href="{{ route('blogs.showDetails', ['id' => $blog->id]) }}"
                                class="pr-2 block font-semibold capitalize my-2">{{ $blog->title }}</a>
                            <span class="text-gray-600 italic text-sm line-clamp-3">{{ $blog->short_description }}</span>
                        </div>
                    @endforeach
                @else
                    <h1>No Data</h1>
                @endif

            </div>
        </div>
    </main>
    <script>
        function toggleItems() {
            const expandedContent = document.querySelector('.blog_expanded-content');
            const blog_overlay = document.querySelector('.blog_overlay');
            const showMoreBtn = document.querySelector('button');

            if (expandedContent.style.display === 'none' || expandedContent.style.display === '') {
                expandedContent.style.display = 'block';
                blog_overlay.style.display = 'block';
                showMoreBtn.querySelector('span').innerText = 'Show Less';
            } else {
                expandedContent.style.display = 'none';
                blog_overlay.style.display = 'none';
                showMoreBtn.querySelector('span').innerText = 'Show More';
            }
        }
    </script>
@endsection
