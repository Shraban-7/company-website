@extends('frontend.layouts.app')
@section('title', 'Our Products')
@section('content')

<main>
    <div class="w-full h-[35vh] bg-no-repeat bg-center flex justify-center items-center" style="background: linear-gradient(160deg, rgba(63,93,125,1) 0%, rgba(68,68,68,1) 100%);">
        <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold" style="background: linear-gradient(181deg, #05162a, #000000a1)">Our Products</h1>
    </div>

    <section class="pb-[100px]">
        @foreach ($productCategories as $productCategory)
        @if (count($productCategory->products) > 0)
        <div class="flex justify-center items-center mb-5 mt-10">
            <h4 class="font-semibold text-2xl border-b-2 border-green-500">
                {{ $productCategory->category_name }}
            </h4>
        </div>
        <div class="w-11/12 max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($productCategory->products as $product)
            <div class="py-10 px-8 bgChangeOnHover card_bg rounded wow fadeInUp">
                <div class="relative">
                    <a href="{{ route('products.show', $product->id) }}"><img src="{{ asset('storage/product/banner/' . $product->banner) }}" alt="" class="w-full rounded mb-3"></a>
                    <p class="text-xl font-semibold mb-6">{{ $product->title }}</p>
                    <p class="mb-8">{{ $product->short_description }}.</p>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('products.show', $product->id) }}" class="py-3 px-5 bg-[#15BE94] hover:bg-[#118568] text-white rounded duration-300 ">See More</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        @endforeach
    </section>
</main>

@endsection