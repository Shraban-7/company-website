@extends('frontend.layouts.app')
@section('title', 'Blog')
@section('content')

<main class="bg-white">
    <div class="grid grid-cols-4 gap-4 mt-5 mb-10 sm:mx-20 mx-10">

        <div class="lg:pr-14 md:col-span-3 col-span-4">
            <h1 class="text-black mt-10 mb-7 mx-3 text-4xl font-bold">{{ $blog->title }}</h1>
            <div class="flex my-2 mx-3">
                <p>By <span class="text-green-500">{{ $blog->user->name }}</span> <span class="text-gray-500">({{ $blog->user->title }})</span> Last Updated: {{ $blog->updated_at->format('d M Y') }}</p>
                <p class="ms-8 font-bold text-black">Share Now :</p>
                <div class="flex items-center ms-4 gap-3 text-l md:mb-0">
                    <div class="rounded bg-[#3294f7] border border-[rgba(255,255,255,.5)] w-7 h-7 text-white flex justify-center items-center cursor-pointer">
                        <i class="fa-brands fa-facebook-f"></i>
                    </div>
                    <div class="rounded bg-[#fd4258] border border-[rgba(255,255,255,.5)] w-7 h-7 text-white flex justify-center items-center cursor-pointer">
                        <i class="fa-brands fa-youtube"></i>
                    </div>
                    <div class="rounded bg-[#188bff] border border-[rgba(255,255,255,.5)] w-7 h-7 text-white flex justify-center items-center cursor-pointer">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </div>
                    <div class="rounded bg-[#ff5d8f] border border-[rgba(255,255,255,.5)] w-7 h-7 text-white flex justify-center items-center cursor-pointer">
                        <i class="fa-brands fa-instagram"></i>
                    </div>
                    <div class="rounded bg-[#00a5cf] border border-[rgba(255,255,255,.5)] w-7 h-7 text-white flex justify-center items-center cursor-pointer">
                        <i class="fa-brands fa-twitter"></i>
                    </div>
                </div>
            </div>

            <img class="w-full mb-5" src="{{ $blog->thumbnail }}" alt="banner">
            <div class="text-justify">{!! $blog->body !!}</div>
        </div>

        <div class="md:col-span-3 col-span-4 mb-10 mt-5">
            @foreach ($blog->tags as $tag)
            <a href="{{ route('showBlogByTag', ['tag' => $tag->name]) }}" class="mx-2 px-3 py-1 rounded-full border border-gray-200 text-green-600">{{ $tag->name }}</a>
            @endforeach
        </div>
    </div>

</main>

<script>
    // Select the div with class "my-5"
    const targetDiv = document.querySelector('.my-5');

    // Select all elements whose ID starts with 'q-'
    const elements = document.querySelectorAll('[id^="q-"]');

    // Iterate through the selected elements and set their text content in the specified <a> elements
    elements.forEach((element, index) => {
        // console.log(elements);
        const anchor = document.createElement('a');
        anchor.setAttribute('href', `#${element.id}`);

        const paragraph = document.createElement('p');
        paragraph.classList.add('my-2', 'hover:text-black', 'text-slate-600');
        paragraph.textContent = `${index + 1}. ${element.textContent.trim()}`;

        anchor.appendChild(paragraph);
        targetDiv.appendChild(anchor);
    });
</script>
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