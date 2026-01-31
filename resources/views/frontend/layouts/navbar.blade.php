<?php
$setting = settings();

if ($setting) {
    if ($setting->company_color == 'text-green-500') {
        $gradient = 'bg-gradient-to-r from-cyan-500 to-green-500';
        $color = 'text-green-500';
    } else {
        $gradient = 'bg-cyan-500';
        $color = 'text-cyan-500';
    }
} else {
    $gradient = 'bg-gradient-to-r from-cyan-500 to-green-500';
    $color = 'text-green-500';
}

$productCategories = App\Models\ProductCategory::withCount('products')->get();
$courseType = App\Models\CourseType::all();
?>

<header class="sticky top-0 z-50">
    <div class="{{ $gradient }} header-top">
        <div class="max-w-2xl md:px-0 px-4 mx-auto py-2 flex justify-between items-center gap-x-2 text-white md:text-sm text-xs">
            <h2>Save Extra Cost and Increase Your Business</h2>
            <a href="{{ route('projectRequest') }}" class="bg-yellow-400 hover:bg-yellow-500 text-gray-800 py-2 px-2 rounded-md flex items-center justify-center gap-2 text-xs w-48">
                <i class="fa-solid fa-link"></i>
                Request free quote
            </a>
            <a href="#" class="bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-md text-xs w-32 flex items-center justify-center gap-2">
                <i class="fa-solid fa-download"></i>
                Our Profile
            </a>
        </div>
    </div>
    <!-- nav main menu -->
    <div class="shadow-md sticky top-0 z-50 bg-[rgba(255,255,255,1)] header-top">
        <div class="max-w-7xl w-11/12 mx-auto px-4 md:px-0 h-20 flex justify-between items-center relative">
            <a href="/">
                <img src="{{ storage_url($setting->company_logo) }}" alt="" width="190" height="20" class="object-cover" />
            </a>
            <div class="md:block hidden">
                <ul class="text-[15px] flex items-center gap-8 text-gray-600 h100P">
                    <li class="dropdown_parent cursor-pointer py-[29px] font-medium hover:text-[#0093dd] megaMenu_parent">
                        <span class="relative megaMenu_indecator py-[29px]">
                            All Products
                        </span>
                        <!-- mega munu for all products -->
                        <div class="mega_menu  w-full left-0 xl:left-[2.5%] xl:w-[95%] ">
                            <div class="w-full h-5"></div>
                            <div class="mega_menu_contents gap-3">
                                <div class="col-span-3 border-r border-gray-300 pr-2">
                                    <ul>
                                        @foreach ($productCategories as $category)
                                        @if ($category->products->count() > 0)
                                        <li>
                                            <button class="category-btn change-content py-3 w-full text-start hover:bg-[#DBF5CD] hover:text-[#40A40B] hover:pl-4 duration-300" data-category-id="{{ $category->id }}">
                                                {{ $category->name }}
                                            </button>
                                        </li>
                                        @endif
                                        @endforeach
                                    </ul>
                                </div>

                                <div class="product-list col-span-9 pl-6">
                                    <div class="grid grid-cols-2 xl:grid-cols-3 gap-4">
                                        @foreach ($productCategories as $category)
                                        @foreach($category->products as $product)
                                        <x-nav-menu-item href="{{ route('products.show', $product->id) }}" :title="$product->title" />
                                        @endforeach
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class=" font-medium hover:text-[#0093dd]">
                        <a href="{{ route('products.index') }}" class="py-[29px]">Products</a>
                    </li>
                    <li class="dropdown_parent cursor-pointer py-[29px] font-medium hover:text-[#0093dd]  megaMenu_parent">
                        <span class="relative megaMenu_indecator py-[29px]">Course</span>
                        <div class="mega_menu w-[460px] right-[25vw]">
                            <div class="w-full h-5"></div>
                            <div class="mega_menu_contents gap-3">
                                @foreach ($courseType as $type)
                                <a href="{{ route('coursesShow', ['id' => $type->id]) }}" class="col-span-6 flex card_bg items-center gap-4 text-sm p-4 rounded font-normal">
                                    <p class="megaMenuProd_firstLetter">C</p>
                                    <h4 class="mb-1 font-semibold capitalize">{{ $type->title }}</h4>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </li>
                    <li class=" font-medium hover:text-[#0093dd]">
                        <a href="{{ route('services.index') }}" class="py-[29px]">Services</a>
                    </li>
                    <li class=" font-medium hover:text-[#0093dd]">
                        <a href="{{ route('blogs') }}
                            " class="py-[29px]">Blog</a>
                    </li>

                    {{-- About Us --}}
                    <li class="dropdown_parent cursor-pointer py-[29px] font-medium hover:text-[#0093dd]  megaMenu_parent">
                        <span class="relative megaMenu_indecator py-[29px]">About Us</span>
                        <div class="mega_menu w-[460px] right-[5vw]">
                            <div class="w-full h-5"></div>
                            <div class="mega_menu_contents gap-3">
                                <a href="about-us.html" class="col-span-6 flex card_bg items-center gap-4 text-sm p-4 rounded font-normal">
                                    <p class="megaMenuProd_firstLetter">C</p>
                                    <h4 class="mb-1 font-semibold capitalize">About our company</h4>
                                </a>

                                <a href="{{ route('aboutTeam') }}" class="col-span-6 flex card_bg items-center gap-4 text-sm p-4 rounded font-normal">
                                    <p class="megaMenuProd_firstLetter">T</p>
                                    <h4 class="mb-1 font-semibold capitalize">About our team</h4>
                                </a>
                                <a href="{{ route('ourDevelopment') }}" class="col-span-6 flex card_bg items-center gap-4 text-sm p-4 rounded font-normal">
                                    <p class="megaMenuProd_firstLetter">D</p>
                                    <h4 class="mb-1 font-semibold capitalize">Our Development Process</h4>
                                </a>
                                <a href="{{ route('ourEvent') }}" class="col-span-6 flex card_bg items-center gap-4 text-sm p-4 rounded font-normal">
                                    <p class="megaMenuProd_firstLetter">E</p>
                                    <h4 class="mb-1 font-semibold capitalize">Our events</h4>
                                </a>
                                <a href="{{ route('ourPaymentProcess') }}" class="col-span-6 flex card_bg items-center gap-4 text-sm p-4 rounded font-normal">
                                    <p class="megaMenuProd_firstLetter">P</p>
                                    <h4 class="mb-1 font-semibold capitalize">Our payment Process</h4>
                                </a>
                            </div>
                        </div>
                    </li>

                    {{-- How We WOrk Start --}}
                    <li class="dropdown_parent cursor-pointer py-[29px] font-medium hover:text-[#0093dd]  megaMenu_parent">
                        <span class="relative megaMenu_indecator py-[29px] flex items-center">How We Work
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                            </svg>
                        </span>

                        <div class="mega_menu w-[460px] right-[1vw]">
                            <div class="w-full h-5"></div>
                            <div class="mega_menu_contents gap-3">
                                <a href="{{ route('ventureTechPartner') }}" class="col-span-6 flex card_bg items-center gap-4 text-sm p-4 rounded font-normal">
                                    <p class="megaMenuProd_firstLetter">C</p>
                                    <h4 class="mb-1 font-semibold capitalize">Venture Tech Partner</h4>
                                </a>

                                <a href="{{ route('dedicatedTeam') }}" class="col-span-6 flex card_bg items-center gap-4 text-sm p-4 rounded font-normal">
                                    <p class="megaMenuProd_firstLetter">T</p>
                                    <h4 class="mb-1 font-semibold capitalize">Dedicated Team</h4>
                                </a>
                            </div>
                        </div>
                    </li>

                    <li class=" font-medium hover:text-[#0093dd]">
                        <a href="{{ route('careers.index') }}" class="py-[29px]">Career</a>
                    </li>

                    <a href="{{ route('contact') }}">
                        <li class="py-[29px] hover:text-[#0093dd] font-medium">
                            Contact Us
                        </li>
                    </a>
                </ul>
            </div>
            <i class="fa-solid fa-bars block md:hidden" type="button" data-drawer-target="drawer-navigation" data-drawer-show="drawer-navigation" aria-controls="drawer-navigation"></i>
        </div>
    </div>
    <!-- drawer component -->
    <div id="drawer-navigation" class="fixed top-0 left-0 z-40 h-screen p-4 overflow-y-auto transition-transform -translate-x-full bg-white w-80   z-[1111] duration-700" tabindex="-1" aria-labelledby="drawer-navigation-label">
        <a href="/">
            <img src="{{ asset('frontend/assets/images/slash-soft.png') }}" alt="" width="130" height="20" />
        </a>
        <button type="button" data-drawer-hide="drawer-navigation" aria-controls="drawer-navigation" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 absolute top-2.5 right-2.5 inline-flex items-center  ">
            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
            <span class="sr-only">Close menu</span>
        </button>
        <div class="py-4 overflow-y-auto">
            <div class="mt-8">
                <ul class="text-[15px] text-gray-600 h100P">
                    <li class="dropdown_parent cursor-pointer relative mb-2 font-medium hover:text-[#0093dd] z-40">
                        <div id="accordion-open" data-accordion="open">
                            <h2 id="accordion-open-heading-1" class="flex justify-between items-center w-full font-medium text-left rounded-t-xl !bg-transparent" data-accordion-target="#accordion-open-body-1" aria-expanded="true" aria-controls="accordion-open-body-1">
                                <span class="flex items-center text-[#4b5563]  hover:text-[#0093dd]">All
                                    Products</span>
                                <svg data-accordion-icon class="w-6 h-6 rotate-180 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </h2>
                            <div id="accordion-open-body-1" class="hidden py-2" aria-labelledby="accordion-open-heading-1">
                                <ul class="dropdown_menu">
                                    <li>
                                        <a href="javascript:void(0)"> Business Solution </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)">Blockchain</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)">Ecommerce</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)"> Hospital Managemet </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)"> Hotel & Resturant </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)">Education</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)">News Portal</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)">Online Reservation</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('products.index') }}">See All Products</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li class="mb-2 font-medium hover:text-[#0093dd]" onClick="{toggleDrawer}">
                        <a href="{{ route('products.index') }}">Products</a>
                    </li>
                    <li class="mb-2 font-medium hover:text-[#0093dd]" onClick="{toggleDrawer}">
                        <a href="{{ route('services.index') }}">Services</a>
                    </li>
                    <li class="mb-2 font-medium hover:text-[#0093dd]" onClick="{toggleDrawer}">
                        <a href="blog.html">Blog</a>
                    </li>
                    <li class="dropdown_parent cursor-pointer relative mb-2 font-medium hover:text-[#0093dd]">
                        <div id="accordion-open" data-accordion="open">
                            <h2 id="accordion-open-heading-1" class="flex justify-between items-center w-full font-medium text-left rounded-t-xl !bg-transparent" data-accordion-target="#about-open-body-1" aria-expanded="true" aria-controls="about-open-body-1">
                                <span class="flex items-center text-[#4b5563]  hover:text-[#0093dd]">About Us</span>
                                <svg data-accordion-icon class="w-6 h-6 rotate-180 shrink-0" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </h2>
                            <div id="about-open-body-1" class="hidden py-2" aria-labelledby="accordion-open-heading-1">
                                <ul class="dropdown_menu">
                                    <li>
                                        <a href="about-us.html">About Our company </a>
                                    </li>
                                    <li>
                                        <a href="about-team.html">About Our Team </a>
                                    </li>
                                    <li>
                                        <a href="designphase.html">Our Development Process </a>
                                    </li>
                                    <li>
                                        <a href="#">Our Events </a>
                                    </li>
                                    <li>
                                        <a href="#">Our Payment Process </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <a href="career.html">
                        <li class="mb-2 hover:text-[#0093dd] font-medium" onClick="{toggleDrawer}">
                            Career
                        </li>
                    </a>
                    <a href="contact.html">
                        <li class="mb-2 hover:text-[#0093dd] font-medium" onClick="{toggleDrawer}">
                            Contact Us
                        </li>
                    </a>
                </ul>
            </div>
        </div>
    </div>
</header>

<script>
    $(document).ready(function() {
        function loadProducts(categoryId) {
            $.ajax({
                url: '/products/category/' + categoryId,
                method: 'GET',
                success: function(response) {
                    $('.product-list .grid').empty();
                    response.forEach(function(product) {
                        var firstLetter = product.title.charAt(0);
                        var productHTML = `<a href="#" class="flex card_bg items-center gap-4 text-sm p-4 rounded font-normal">
                            <p class="megaMenuProd_firstLetter">${firstLetter}</p>
                            <div>
                                <h4 class="mb-1 font-semibold">${product.title}</h4>
                            </div>
                        </a>`;
                        $('.product-list .grid').append(productHTML);
                    });
                },
                error: function(error) {
                    console.error('Error:', error);
                }
            });
        }

        $('.category-btn').on('click', function() {
            var categoryId = $(this).data('category-id');
            loadProducts(categoryId);
        });

        var firstCategory = $('.category-btn:first');
        if (firstCategory.length > 0) {
            var firstCategoryId = firstCategory.data('category-id');
            loadProducts(firstCategoryId);
        }
    });
</script>