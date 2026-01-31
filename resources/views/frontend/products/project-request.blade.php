@extends('frontend.layouts.app')
@section('title', 'Request for a Project')
@section('content')

<?php
$formInputClass = 'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5';

$formSelectClass = 'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5';

$formTooltipClass = 'absolute z-10 invisible inline-block px-3 py-2 text-[11px] font-thin text-gray-200 bg-slate-800 border border-gray-200 rounded-lg shadow-sm opacity-0 tooltip capitalize';
?>

<div class="flex justify-center">
    <!-- Main modal -->
    <div id="defaultModal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full mx-auto max-w-2xl max-h-full">
            <!-- Modal content -->
            <div class="relative bg-gray-100 rounded-lg shadow-xl">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 border-b rounded-t ">
                    <h3 class="text-xl font-semibold text-gray-900 ">
                        Your project request submitted successfully
                    </h3>
                    <button type="button" class="btn-hide ext-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center " data-modal-hide="defaultModal">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="p-6 space-y-6">
                    <p class="text-base leading-relaxed text-gray-500 ">
                        We will get back to you soon.
                    </p>
                </div>
                <!-- Modal footer -->
                <div class="flex items-center p-6 space-x-2 border-t border-gray-200 rounded-b ">
                    <button data-modal-hide="defaultModal" type="button" class=" btn-hide text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">Ok</button>

                </div>
            </div>
        </div>
    </div>
</div>

<div class="w-11/12 max-w-6xl mx-auto">
    <div class="text-center mb-5 mt-10">
        <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
            Project <span class="animated_text">Request Form</span>
            <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
        </h2>
    </div>

    <form action="{{ route('saveProjectRequest') }}" method="POST" class="border border-gray-500 rounded-md p-6 max-w-4xl mx-auto mt-16 mb-24" enctype="multipart/form-data">

        <x-flash-message />

        @CSRF
        <div class="grid grid-cols-1 sm:grid-cols-2 items-center gap-5 mb-2 border-b border-b-gray-300 pb-8">
            <div class="relative" data-tooltip-target="name-tooltip" data-tooltip-style="dark">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fa-solid fa-user text-gray-500"></i>
                </div>
                <input type="text" name="full_name" class="{{ $formInputClass }}" placeholder="Your Full Name" required />
                <div id="name-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                    Needed to enter the website
                    <div class="tooltip-arrow" data-popper-arrow></div>
                </div>
            </div>
            <div class="relative" data-tooltip-target="email-tooltip" data-tooltip-style="dark">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fa-solid fa-envelope text-gray-500"></i>
                </div>
                <input type="email" name="email" class="{{ $formInputClass }}" placeholder="Email Address" required />
                <div id="email-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                    Needed to verify your email
                    <div class="tooltip-arrow" data-popper-arrow></div>
                </div>
            </div>
            <div class="relative" data-tooltip-target="phone-tooltip" data-tooltip-style="dark">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fa-solid fa-phone text-gray-500"></i>
                </div>
                <input type="text" name="phone" class="{{ $formInputClass }}" placeholder="Phone" required />
                <div id="phone-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                    Needed to verify your phone
                    <div class="tooltip-arrow" data-popper-arrow></div>
                </div>
            </div>
            <div class="relative" data-tooltip-target="companyName-tooltip" data-tooltip-style="dark">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fa-solid fa-building text-gray-500"></i>
                </div>
                <input type="text" name="company_name" class="{{ $formInputClass }}" placeholder="Company Name" required />
                <div id="companyName-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                    Please enter your company name
                    <div class="tooltip-arrow" data-popper-arrow></div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 items-center gap-5 mb-2 border-b border-b-gray-300 pb-8 pt-4">
            <div class="relative" data-tooltip-target="webAddress-tooltip" data-tooltip-style="dark">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fa-solid fa-link text-gray-500"></i>
                </div>
                <input type="text" name="web_address" class="{{ $formInputClass }}" placeholder="Web site (optional)" required />
                <div id="webAddress-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                    Please enter your web address
                    <div class="tooltip-arrow" data-popper-arrow></div>
                </div>
            </div>
            <div class="relative" data-tooltip-target="address-tooltip" data-tooltip-style="dark">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <i class="fa-solid fa-address-card text-gray-500"></i>
                </div>
                <input type="text" name="address" class="{{ $formInputClass }}" placeholder="Your address" required />
                <div id="address-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                    Please enter your address
                    <div class="tooltip-arrow" data-popper-arrow></div>
                </div>
            </div>
        </div>
        <p class="font-semibold text-center text-xl mb-3">Project details</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 items-center gap-5 mb-2 border-b border-b-gray-300 pb-8 pt-4">
            <input type="text" placeholder="Add Project Topic" required class="{{ $formInputClass }}">
            <select name="budget_range" class="{{ $formSelectClass }}" required>
                <option selected disabled>Project Budget?</option>
                @foreach ($budgets as $budget)
                <option value="{{$budget->from}}-{{$budget->to}}">TK {{$budget->from}} - TK-{{$budget->to}}</option>
                @endforeach
            </select>
            <select name="start_within" class="{{ $formSelectClass }}" required>
                <option selected disabled>Date you want to start?</option>
                <option value="ASAP">ASAP</option>
                <option value="1 week">Within 1 Week</option>
                <option value="2 week">Within 2 Week</option>
                <option value="3 week">Within 3 Week</option>
                <option value="4 week">Within 4 Week</option>
            </select>
            <select name="project_type" class="{{ $formSelectClass }}" required>
                <option selected disabled>Project Type?</option>
                @foreach ($project_type as $type)
                <option value="{{$type->type}}">{{$type->type}}</option>
                @endforeach
            </select>
            <div class="relative" data-tooltip-target="name-tooltip" data-tooltip-style="dark">
                <input type="text" name="country" class="{{ $formInputClass }}" placeholder="Country" required />
                <div id="name-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                    Needed to enter the website
                    <div class="tooltip-arrow" data-popper-arrow></div>
                </div>
            </div>
            <select name="needed_within" class="{{ $formSelectClass }}" required>
                <option selected disabled>How soon you want the project completed</option>
                <option value="1 week">Within 1 Week</option>
                <option value="2 week">Within 2 Week</option>
                <option value="3 week">Within 3 Week</option>
                <option value="1 month">Within 1 Month</option>
                <option value="2 month">Within 2 Month</option>
                <option value="3 month">Within 3 Month</option>
            </select>
            {{-- <select name="pages" class="{{ $formSelectClass }}" required>
            <option selected disabled>No of Pages?</option>
            <option value="1-10">1-10</option>
            <option value="10-20">10-20</option>
            <option value="20-30">20-30</option>
            <option value="50+">50 +</option>
            </select> --}}
            {{-- <div class="mb-6">
                <label for="exampletags" class="inline-block mb-2">Tags</label>
                <input type="text" name="tags" value="Tags1, Tags2" class="tagify w-full leading-5 relative text-sm py-2 px-4 rounded text-gray-800 bg-white border border-gray-300 overflow-x-auto focus:outline-none focus:border-gray-400 focus:ring-0 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-700 dark:focus:border-gray-600" id="exampletags" minlength="2">
              </div> --}}
            <input type="text" name="tags" required class="tagify {{ $formInputClass }}" placeholder="List the sites similar to your needs" />
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 items-center gap-5 mb-2 border-b border-b-gray-300 pb-8 pt-4">
            <select onclick="checkIfNoHosting()" name="has_hosting" class="{{ $formSelectClass }}" required id="has_hosting">
                <option selected disabled>Will you need hosting?</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
            <select onclick="checkIfNoDomain()" name="has_domain" class="{{ $formSelectClass }} " required id="has_domain">
                <option selected disabled>Do you already have a domain?</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
            {{-- <select name="take_hosting" class="{{ $formSelectClass }}" style="display:none" id="take_hosting">
            <option selected disabled>Will you purchase hosting from us</option>
            <option value="1">Yes</option>
            <option value="0">No</option>
            </select> --}}
            {{-- <select name="take_domain" class="{{ $formSelectClass }} duration-500" style="display:none" id="take_domain">
            <option selected disabled>Will you purchase domain from us</option>
            <option value="1">Yes</option>
            <option value="0">No</option>
            </select> --}}
            {{-- <textarea class="border border-black" cols="30" rows="10" ></textarea> --}}
            {{-- <div class="col-span-2">

                <textarea rows="4" name="take_domain" id="take_domain" style="display: none"
                    class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 "
                    placeholder="Project details...">
                </textarea>
            </div> --}}
            <select name="has_content" class="{{ $formSelectClass }}" required>
                <option selected disabled>Will you provide the contents?</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>

            <select name="has_logo" class="{{ $formSelectClass }}" required>
                <option selected disabled>Do you have a company logo?</option>
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
            <div class="col-span-2">
                <p class="text-sm mb-2">Please list the details of your project</p>
                <textarea name="details" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 " placeholder="Project details...">
                </textarea>
            </div>
            <div>
                <label class="block mb-2 text-sm font-medium text-gray-900" for="file_upload">Upload Project Requirements File (pdf/word)</label>
                <input class="bg-gray-50 border border-gray-300 border border-gray-300 text-md rounded-lg block w-full cursor-pointer focus:outline-none" name="project_file" type="file">
            </div>
            <div class="col-span-2 border-t border-t-gray-300 py-2 text-center">
                <button type="submit" class="group relative inline-block w-40 py-2 overflow-hidden text-[13px] font-semibold rounded-lg bg-gradient-to-r from-[#0c386f] to-[#0f54a8] text-lg text-center shadow">
                    <div class="absolute inset-0 w-0 bg-gradient-to-r to-[#1c9ad7] from-[#0a6ea0] transition-all duration-[250ms] ease-out group-hover:w-full">
                    </div>
                    <span class="relative text-white text-base">Submit</span>
                </button>
            </div>
        </div>
    </form>

    <!-- Modal toggle -->
    {{-- <button data-modal-target="defaultModal" data-modal-toggle="defaultModal" class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" type="button">
    Toggle modal
  </button> --}}



</div>


{{-- <script>
    function checkIfNoDomain(){
    if(document.getElementById('has_domain').value ==0){
        document.getElementById('take_domain').style.display = '';
        document.getElementById('take_domain').style.animationDuration = '3s';
    }
    if(document.getElementById('has_domain').value ==1){
        document.getElementById('take_domain').style.display = 'none';
    }
    }
    function checkIfNoHosting(){
    if(document.getElementById('has_hosting').value ==0){
        document.getElementById('take_hosting').style.display = '';
    }
    if(document.getElementById('has_hosting').value ==1){
        document.getElementById('take_hosting').style.display = 'none';
    }
}
</script> --}}


@if (session('success-model'))
<script type='text/javascript'>
    $('#defaultModal').show();
    $('.btn-hide').on('click', function() {
        $('#defaultModal').hide();
    });
</script>
<script src="https://unpkg.com/@yaireo/tagify"></script>
<script src="https://unpkg.com/@yaireo/tagify/dist/tagify.polyfills.min.js"></script>
<script>
    // The DOM element you wish to replace with Tagify
    var input = document.querySelector('input[name=tags]');
    // initialize Tagify on the above input node reference
    new Tagify(input);
</script>
@endif

@endsection