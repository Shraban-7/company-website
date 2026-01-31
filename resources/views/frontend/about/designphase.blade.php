
<?php

use App\Models\AboutOurDevelopmentProcess;

$ourdevelopmentprocess = AboutOurDevelopmentProcess ::orderBy('id', 'ASC')->get();
foreach ($ourdevelopmentprocess as $ourdevelopment) {
    $dom = new DOMDocument();
    // $dom->loadHTML($request->description);
    $dom->loadHtml($ourdevelopment->description, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

    // Find all 'li' elements and add a class to each
    $liElements = $dom->getElementsByTagName('li');
    foreach ($liElements as $li) {
        // Add your desired class to each 'li' element
        $existingText = $li->textContent;

        // Create a new <i> element with a class
        $iconElement = $dom->createElement('i');
        $iconElement->setAttribute('class', 'fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0'); // Replace 'your-class-name' with your desired class

        // Append the <i> element before the existing text in the <li>
        $li->insertBefore($iconElement, $li->firstChild);

        $li->setAttribute('class', 'flex items-center mb-1 gap-3'); // Replace 'your-class-name' with your desired class
    }

    // Get the modified HTML content and update $blog->content
    $ourdevelopment->description = $dom->saveHTML();
}
?>


@extends('frontend.layouts.app')
@section('title', 'About Us')
@section('content')
    <main>
        <!-- hero banner -->
        <div class="w-full h-[35vh] bg-no-repeat bg-center flex justify-center items-center" style="
   background-image: url(https://images.pexels.com/photos/1416530/pexels-photo-1416530.jpeg);
 ">
            <h1 class="text-center h-full w-full text-white flex justify-center items-center text-3xl font-semibold"
                style="background: linear-gradient(181deg, #05162a, #000000a1)">
                Our Development Process
            </h1>
        </div>

        <section class="pb-16">
            <!-- title -->
            <div class="text-center mb-5 mt-10">
                <h1 class="text-2xl font-bold relative inline-block text-[20px] sm:text-4xl">
                    Web Site <span class="animated_text">Development
                        Process</span>
                    <span
                        class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
                </h1>
                <p class="max-w-2xl mx-auto mt-4 mb-14">There are numerous steps in the web site design and development
                    process.
                    From gathering initial information, to the creation of your web site, and finally to maintenance to
                    keep your web site up to date and current</p>
            </div>


            <div class="w-11/12 max-w-4xl mx-auto">
                <h2 class="mb-2 text-lg text-xl font-medium">Ten Phases of the Web Site Design and Development
                    Process.</h2>
                <p class="mb-4">Spinner Tech is a full service internet marketing firm, offering php my-sql driven web
                    design and
                    development, and premade ready-to-go web application Service Company. We deliver the best dynamic,
                    advanced, rich web application development is exactly what you are looking for.
                </p>


                <div class="pb-3 border-b border-b-gray-300 mt-2" id="listItem">
                    @foreach($ourdevelopmentprocess as $ourdevelopmentprocess)
                    <h2 class="font-semibold text-lg mb-2">{{$ourdevelopmentprocess->title}}</h2>
                    {{-- <ul>
                        
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            {!!$ourdevelopmentprocess->description!!}
                        </li>                    <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Register domain
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Deploy client extranet
                        </li>
                    </ul> --}}
                    {!!$ourdevelopmentprocess->description!!}
                    @endforeach
                </div>

                {{-- <div class="pb-3 border-b border-b-gray-300 mt-2">
                    <h2 class="font-semibold text-lg mb-2">Step 2 : Planning Phase</h2>

                    <ul>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Write project plan
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Create site blueprint
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Establish project timeline
                        </li>
                    </ul>
                </div>

                <div class="pb-3 border-b border-b-gray-300 mt-2">
                    <h2 class="font-semibold text-lg mb-2">Step 3 : Graphic Design Phase</h2>

                    <ul>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Find stock images
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Create site design mockup
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Post mockup on extranet for client review
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Revise mockup based on client’s input
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Obtain final approval on design
                        </li>
                    </ul>
                </div>

                <div class="pb-3 border-b border-b-gray-300 mt-2">
                    <h2 class="font-semibold text-lg mb-2">Step 4 : Build Phase</h2>

                    <ul>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Review client content
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Slice mockup into images
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Create master HTML template page
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Create CSS stylesheet
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Test and tweak page in supported browsers
                        </li>
                    </ul>
                </div>

                <div class="pb-3 border-b border-b-gray-300 mt-2">
                    <h2 class="font-semibold text-lg mb-2">Step 5 : Review Phase</h2>

                    <ul>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Submit site for client review
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Revise as needed
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Obtain final client approval

                        </li>
                    </ul>
                </div>

                <div class="pb-3 border-b border-b-gray-300 mt-2">
                    <h2 class="font-semibold text-lg mb-2">Step 6 : Pre-Production</h2>

                    <ul>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Register domain
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Create (physical) job fulder
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Enter job into Production spreadsheet

                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Place fulder in queue to await production

                        </li>
                    </ul>
                </div>

                <div class="pb-3 border-b border-b-gray-300 mt-2">
                    <h2 class="font-semibold text-lg mb-2">Step 7 : Preparation</h2>

                    <ul>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Choose a template
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Set-up local fulder and project files
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Find stock images, if necessary; or download client files from CD
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Create hosting and FTP account
                        </li>
                    </ul>
                </div>
                <div class="pb-3 border-b border-b-gray-300 mt-2">
                    <h2 class="font-semibold text-lg mb-2">Step 8 : Production</h2>

                    <ul>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Production
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Obtain website copy from copywriting department
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Create pages from template and add client content to each
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Embed map, if appropriate, and customer video
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Set up and test contact form
                        </li>
                    </ul>
                </div>
                <div class="pb-3 border-b border-b-gray-300 mt-2">
                    <h2 class="font-semibold text-lg mb-2">Step 9 : Production</h2>

                    <ul>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Production
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Obtain website copy from copywriting department
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Create pages from template and add client content to each
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Embed map, if appropriate, and customer video
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Set up and test contact form
                        </li>
                    </ul>
                </div>
                <div class="pb-3 border-b border-b-gray-300 mt-2">
                    <h2 class="font-semibold text-lg mb-2">Step 10 : Production</h2>

                    <ul>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Production
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Obtain website copy from copywriting department
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Create pages from template and add client content to each
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Embed map, if appropriate, and customer video
                        </li>
                        <li class="flex items-center mb-1 gap-3">
                            <i class="fa-solid fa-hand-point-right text-[20px]  text-[#0c386f] flex-shrink-0"></i>
                            Set up and test contact form
                        </li>
                    </ul>
                </div> --}}
            </div>

            <div class="flex justify-center">
                <a href="project-request.html"
                    class="py-3 text-sm rounded-lg bg-gradient-to-tr from-green-700 to-green-500 hover:from-green-700 hover:to-green-700 text-center shadow mt-10 w-64 text-white"><i
                        class="fa-solid fa-link"></i> Request for a free quote
                </a>
            </div>
        </section>


        <!-- floating buttons -->
        <div class="flex flex-col fixed top-1/2 right-5 -translate-y-1/2 gap-5 z-50">


            <a href="https://api.whatsapp.com/send?phone=+8801328212606&amp;text=Hello%21%20Would%20you%20like%20to%20help%20me?"
                class="scl_link whatsapp_link" target="_blank">
                <img src="./assets/images/whatsapp.png" alt="" class="w-[45px]" />
            </a>
            <a href="tg://resolve?domain=spinnertechbd" target="_blank">
                <img src="./assets/images/telegram.png" alt="" class="w-[45px]" />
            </a>
            <a href="https://m.me/spinnertechlimited" target="_blank">
                <img src="./assets/images/messenger.png" alt="" class="w-[45px]" />
            </a>
        </div>

    </main>
@endsection
