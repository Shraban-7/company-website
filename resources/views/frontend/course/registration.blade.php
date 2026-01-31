@extends('frontend.layouts.app')
@section('title', 'Request for a Project')
@section('content')

    <?php
    $formInputClass = 'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full pl-5 p-2.5';
    $formSelectClass = 'bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5';
    $formTooltipClass = 'absolute z-10 invisible inline-block px-3 py-2 text-[11px] font-thin text-gray-200 bg-slate-800 border border-gray-200 rounded-lg shadow-sm opacity-0 tooltip capitalize';
    $formRadioClass = 'w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600';
    ?>

    <div class="w-11/12 max-w-6xl mx-auto">
        <div class="text-center mb-5 mt-10">
            <h2 class="text-2xl font-bold relative inline-block text-2xl sm:text-4xl text-[#212529]">
                Course <span class="animated_text">Registration Form</span>
                <span class="w-11/12 h-[2px] bg-[#0c386f] mx-auto absolute left-1/2 -translate-x-1/2 -bottom-2"></span>
            </h2>
        </div>
        <h4 class="text-center text-2xl font-bold rounded">{{ $course->title }}</h4>

        @include('frontend.flash-msg')

        <form id="userForm" action="{{ route('course.registration') }}" method="POST"
            class="border border-gray-500 rounded-md p-6 max-w-4xl mx-auto mt-16 mb-24" enctype="multipart/form-data">
            @CSRF
            <div class="grid grid-cols-1 sm:grid-cols-2 items-center gap-5 mb-2 border-b border-b-gray-300 pb-8">
                <input type="hidden" name="course_id" value="{{ $course->id }}">

                <div class="relative" data-tooltip-target="name-tooltip" data-tooltip-style="dark">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-user text-gray-500"></i> --}}
                    </div>
                    <input type="text" id="student_name" name="student_name" class="{{ $formInputClass }}"
                        placeholder="Student Full Name" value="{{ old('student_name') }}" required />
                    <div id="name-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                        Needed to recognize you
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>

                <div class="relative" data-tooltip-target="email-tooltip" data-tooltip-style="dark">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-envelope text-gray-500"></i> --}}
                    </div>
                    <input type="text" id="father_name" name="father_name" value="{{ old('father_name') }}"
                        class="{{ $formInputClass }}" placeholder="Father Name" required />
                    <div id="email-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                        Needed to recognize your father
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>

                <div class="relative" data-tooltip-target="phone-tooltip" data-tooltip-style="dark">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-phone text-gray-500"></i> --}}
                    </div>
                    <input type="text" id="mother_name" name="mother_name" value="{{ old('mother_name') }}"
                        class="{{ $formInputClass }}" placeholder="Mother Name" required />
                    <div id="phone-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                        Needed to recognize your mother
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>

                <div class="relative" data-tooltip-target="companyName-tooltip" data-tooltip-style="dark">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-building text-gray-500"></i> --}}
                    </div>
                    <input type="text" onfocus="(this.type='date')" onblur="(this.type='text')" id="dob"
                        name="dob" value="{{ old('dob') }}" class="{{ $formInputClass }}"
                        placeholder="Date of Birth" required />
                    <div id="companyName-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                        Please enter your Date of Birth
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>
                <div class="relative" data-tooltip-target="webAddress-tooltip" data-tooltip-style="dark">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-link text-gray-500"></i> --}}
                    </div>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        class="{{ $formInputClass }}" placeholder="Your Email" required />
                    <div id="webAddress-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                        Needed to varify your email
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>
                <div class="relative" data-tooltip-target="address-tooltip" data-tooltip-style="dark">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-address-card text-gray-500"></i> --}}
                    </div>
                    <input type="number" id="phone" name="phone" value="{{ old('phone') }}"
                        class="{{ $formInputClass }}" placeholder="Your Phone" required />
                    <div id="address-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                        Needed to varify your phone
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>


                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-link text-gray-500"></i> --}}
                    </div>
                    <div class="pl-2">Gender</div>
                    <div class="pl-2">
                        <div class="gender-grp">
                            <input id="gen-male" {{ old('gender') == 'Male' ? 'checked' : '' }} type="radio"
                                value="Male" name="gender" class="{{ $formRadioClass }}" required>
                            <label for="gen-male" class="text-gray-500 font-semibold">Male</label>
                        </div>
                        <div class="gender-grp">
                            <input id="gen-female" {{ old('gender') == 'Female' ? 'checked' : '' }} type="radio"
                                value="Female" name="gender" class="{{ $formRadioClass }}">
                            <label for="gen-female" class="text-gray-500 font-semibold">Female</label>
                        </div>
                        <div class="gender-grp">
                            <input id="gen-others" {{ old('gender') == 'Others' ? 'checked' : '' }} type="radio"
                                value="Others" name="gender" class="{{ $formRadioClass }}">
                            <label for="gen-others" class="text-gray-500 font-semibold">Others</label>
                        </div>
                    </div>
                    {{-- <div id="webAddress-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                Please enter your gender
                <div class="tooltip-arrow" data-popper-arrow></div>
            </div> --}}
                </div>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-link text-gray-500"></i> --}}
                    </div>
                    <div class="pl-2">Online or Offline? </div>
                    <div class="pl-2">
                        <div class="gender-grp">
                            <input id="phy_handi-1" {{ old('phy_handi') == '1' ? 'checked' : '' }} type="radio"
                                value="1" name="phy_handi" class="{{ $formRadioClass }}" required>
                            <label for="phy_handi-1" class="text-gray-500 font-semibold">Online</label>
                        </div>
                        <div class="gender-grp">
                            <input id="phy_handi-0" {{ old('phy_handi') == '0' ? 'checked' : '' }} type="radio"
                                value="0" name="phy_handi" class="{{ $formRadioClass }}">
                            <label for="phy_handi-0" class="text-gray-500 font-semibold">Offline</label>
                        </div>
                    </div>
                    <div id="webAddress-tooltip" role="tooltip" class="{{ $formTooltipClass }}">

                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 items-center gap-5 mb-2 border-b border-b-gray-300 pb-8 pt-4">
                <select id="identification_type" name="identification_type" class="{{ $formSelectClass }}" required>
                    <option value="" selected disabled>
                        Identification Type</option>
                    <option value="Birth Certificate"
                        {{ old('identification_type') == 'Birth Certificate' ? 'selected' : '' }}>Birth Certificate No
                    </option>
                    <option value="National ID" {{ old('identification_type') == 'National ID' ? 'selected' : '' }}>
                        National ID</option>

                </select>
                <div class="relative" data-tooltip-target="indentification-tooltip" data-tooltip-style="dark">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-link text-gray-500"></i> --}}
                    </div>
                    <input type="number" id="identification_no" name="identification_no"
                        value="{{ old('identification_no') }}" class="{{ $formInputClass }}"
                        placeholder="Birth Certificate No or National ID No" required />
                    <div id="indentification-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                        Needed to varify your identification
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>
                <select id="home_district" name="home_district" class="{{ $formSelectClass }}" required>
                    <option value="" selected disabled>Home District</option>
                    <option value="Chittagong" {{ old('home_district') == 'Chittagong' ? 'selected' : '' }}>Chittagong
                    </option>
                    <option value="Dhaka" {{ old('home_district') == 'Dhaka' ? 'selected' : '' }}>Dhaka</option>
                </select>
                <select id="upazila" name="upazila" class="{{ $formSelectClass }}" required>
                    <option value="" selected disabled>Upazila</option>
                    <option value="Upazila 1" {{ old('upazila') == 'Upazila 1' ? 'selected' : '' }}>Upazila 1</option>
                    <option value="Upazila 2" {{ old('upazila') == 'Upazila 2' ? 'selected' : '' }}>Upazila 2</option>

                </select>
                <div class="relative" data-tooltip-target="house-tooltip" data-tooltip-style="dark">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-link text-gray-500"></i> --}}
                    </div>
                    <input type="text" id="address" name="address" value="{{ old('address') }}"
                        class="{{ $formInputClass }}" placeholder="Village/House No./Road No./Other Alternative"
                        required />
                    <div id="house-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                        Please enter your address
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>
                <div class="relative" data-tooltip-target="postOffice-tooltip" data-tooltip-style="dark">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-link text-gray-500"></i> --}}
                    </div>
                    <input type="text" id="post_office" name="post_office" value="{{ old('post_office') }}"
                        class="{{ $formInputClass }}" placeholder="Post Office" required />
                    <div id="postOffice-tooltip" role="tooltip" class="{{ $formTooltipClass }}">
                        Please enter your post office
                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>
                <select id="education" name="education" class="{{ $formSelectClass }}" required>
                    <option value="" selected disabled>Education Qualification</option>
                    <option value="Higher Secondary" {{ old('education') == 'Higher Secondary' ? 'selected' : '' }}>Higher
                        Secondary</option>
                    <option value="Bachelor" {{ old('education') == 'Bachelor' ? 'selected' : '' }}>Bachelor</option>
                    <option value="Master" {{ old('education') == 'Master' ? 'selected' : '' }}>Master</option>
                    <option value="Phd" {{ old('education') == 'Phd' ? 'selected' : '' }}>Phd</option>
                </select>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        {{-- <i class="fa-solid fa-link text-gray-500"></i> --}}
                    </div>
                    <div class="pl-2">Have any computer</div>
                    <div class="pl-2">
                        <div class="gender-grp">
                            <input id="have-computer-1" {{ old('have_computer') == '1' ? 'checked' : '' }} type="radio"
                                value="1" name="have_computer" class="{{ $formRadioClass }}" required>
                            <label for="have-computer-1" class="text-gray-500 font-semibold">Yes</label>
                        </div>
                        <div class="gender-grp">
                            <input id="have-computer-0" {{ old('have_computer') == '0' ? 'checked' : '' }} type="radio"
                                value="0" name="have_computer" class="{{ $formRadioClass }}">
                            <label for="have-computer--0" class="text-gray-500 font-semibold">No</label>
                        </div>
                    </div>
                    <div id="webAddress-tooltip" role="tooltip" class="{{ $formTooltipClass }}">

                        <div class="tooltip-arrow" data-popper-arrow></div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1  items-center gap-5 mb-2 border-b border-b-gray-300 pb-8 pt-4">
                <div class="flex flex-wrap justify-center items-center gap-5 mb-4">
                    <div class="w-6/12">
                        <label class="block mb-2 text-sm font-medium text-gray-900" for="file_upload">Upload Your Formal
                            Photo</label>
                        <input
                            class="bg-gray-50 border border-gray-300 border border-gray-300 text-md rounded-lg block w-full cursor-pointer focus:outline-none"
                            name="photo" type="file" required>
                    </div>
                </div>

                <div class="col-span-2 border-t border-t-gray-300 py-2 text-center">

                    <button onclick="saveUserData()" data-modal-target="crud-modal" data-modal-toggle="crud-modal"
                        class="focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800"
                        type="button" style="float:right">
                        Next
                    </button>

                    <!-- Modal -->
                    <!-- Main modal -->
                    <div id="crud-modal" tabindex="-1" aria-hidden="true"
                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full"
                        style="margin-top: 4rem;">
                        <div
                            class="relative p-4 w-full max-w-4xl max-h-full flex flex-col justify-center items-center bg-white">
                            <div class="w-full md:w-full flex items-center flex-col md:flex-row">
                                <!-- Left Side Content -->
                                <div class="w-full md:w-1/2 pr-2">
                                    <div class="bg-white rounded-lg shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] p-4">
                                        <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                                            Office Payment
                                        </label>
                                        <div class="flex items-center mb-4">
                                            <input id="on_office" name="on_office" class="mr-2 leading-tight"
                                                value="1" type="checkbox">
                                            <span class="text-sm">On office payment</span>
                                        </div>
                                    </div>
                                    <p class=" mt-5 text-red-700">You will receive a Confirmation Mail</p>
                                </div>
                                <p>OR</p>
                                <!-- Right Side Content -->
                                <div class="w-full md:w-1/2 pl-2">
                                    <div class="bg-white rounded-lg shadow-[rgba(0,_0,_0,_0.24)_0px_3px_8px] p-4">

                                        <label for="transaction"
                                            class="block mb-2 text-sm font-medium text-grey-700">Choose Transaction
                                            Method</label>
                                        <div class="grid grid-cols-2">
                                            <div class="col-span-1">
                                                <select id="transaction_method" name='transaction_method'
                                                    class="appearance-none bg-gray-200 text-gray-700 text-sm rounded-lg focus:outline-none block w-full p-2.5">
                                                    @foreach ($transactions as $transaction)
                                                        <option value="{{ $transaction->id }}">
                                                            {{ $transaction->transaction_method }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-span-1">Total: {{ $course->price - $course->discount_price }}
                                                Tk.</div>
                                        </div>

                                        <label
                                            class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mt-3 mb-3 leading-tight focus:outline-none focus:bg-white"
                                            id="to_number_label" name="to_number">{{ $transactions[0]->to_number }}</label>
                                            <input type="hidden" id="to_number" name="to_number" value="{{ $transactions[0]->to_number }}">
                                        {{-- {{dd($transactions[0]->to_number)}} --}}

                                        <hr>
                                        <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                                            Your Number
                                        </label>
                                        <input
                                            class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white"
                                            id="from_number" name="from_number" type="text"
                                            placeholder="Your number">

                                        <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                                            Transaction number
                                        </label>
                                        <input
                                            class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white"
                                            id="transaction_code" type="text" name="transaction_code"
                                            placeholder="Transaction number">

                                        <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">
                                            Upload Screenshot of Transaction
                                        </label>
                                        <input
                                            class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 mb-3 leading-tight focus:outline-none focus:bg-white"
                                            id="transaction_screenshot" name="transaction_screenshot" type="file">
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button Below the Divs -->
                            <div class="text-center mt-6 w-full md:w-1/2">
                                <button
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                                    type="submit">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- end Modal -->


                </div>
            </div>
        </form>
    </div>

    <script>
        // Function to retrieve data from cookie and fill form fields
        function fillFormFields() {
            const cookies = document.cookie.split(';');
            // console.log(cookies);
            let userData = null;
            for (let i = 0; i < cookies.length; i++) {
                const cookie = cookies[i].trim();
                if (cookie.startsWith('userData=')) {
                    userData = decodeURIComponent(cookie.substring('userData='.length));
                    break;
                }
            }

            if (userData) {
                userData = JSON.parse(userData);
                console.log(userData);
                document.getElementById('student_name').value = userData.student_name || '';
                document.getElementById('father_name').value = userData.father_name || '';
                document.getElementById('mother_name').value = userData.mother_name || '';
                document.getElementById('dob').value = userData.dob || '';
                document.getElementById('email').value = userData.email || '';
                document.getElementById('phone').value = userData.phone || '';
                if (userData.gender == 'Male') {
                    document.getElementById('gen-male').checked = true;
                } else if (userData.gender == 'Female') {
                    document.getElementById('gen-female').checked = true;
                } else {
                    document.getElementById('gen-others').checked = true;
                }

                if (userData.phy_handi == 1) {
                    document.getElementById('phy_handi-1').checked = true;
                } else {
                    document.getElementById('phy_handi-0').checked = true;
                }

                document.getElementById('identification_type').value = userData.identification_type || '';
                document.getElementById('identification_no').value = userData.identification_no || '';
                document.getElementById('home_district').value = userData.home_district || '';
                document.getElementById('upazila').value = userData.upazila || '';
                document.getElementById('address').value = userData.address || '';
                document.getElementById('post_office').value = userData.post_office || '';
                document.getElementById('education').value = userData.education || '';
                if (userData.have_computer == 1) {
                    document.getElementById('have-computer-1').checked = true;
                } else {
                    document.getElementById('have-computer-0').checked = true;
                }
                document.getElementById('transaction_method').value = userData.transaction_method || '';
                document.getElementById('to_number').value = userData.to_number || '';
                document.getElementById('to_number_label').textContent = userData.to_number || '';
                document.getElementById('from_number').value = userData.from_number || '';
                document.getElementById('transaction_code').value = userData.transaction_code || '';
            }
        }

        // Call the function when the page loads
        window.onload = fillFormFields;

        function saveUserData() {
            const form = document.getElementById('userForm');
            const formData = new FormData(form);
            const userData = {};
            formData.forEach((value, key) => {
                if (key === 'photo') {
                    userData[key] = 'val';
                } else if (key === 'transaction_screenshot') {
                    userData[key] = 'val';
                } else {
                    userData[key] = value;
                }

            });

            const expires = new Date(Date.now() + 7 * 24 * 60 * 60 * 1000); // 7 days

            document.cookie =
                `userData=${encodeURIComponent(JSON.stringify(userData))}; expires=${expires.toUTCString()}; path=/`;
        }

        //disabling on check item
        document.addEventListener("DOMContentLoaded", function() {
            const officePaymentCheckbox = document.getElementById("officePaymentCheckbox");
            const rightSideContentInputs = document.querySelectorAll(
                "#crud-modal input[type='text'], #crud-modal input[type='file'], #crud-modal select");

            officePaymentCheckbox.addEventListener("change", function() {
                const isChecked = officePaymentCheckbox.checked;

                if (isChecked) {
                    rightSideContentInputs.forEach((input) => {
                        input.setAttribute("disabled", true);
                    });
                } else {
                    rightSideContentInputs.forEach((input) => {
                        input.removeAttribute("disabled");
                    });
                }
            });
        });

        // Get references to the select and input elements
        const transactionMethodSelect = document.getElementById('transaction_method');
        const toNumberInput = document.getElementById('to_number');
        const toNumberLabel = document.getElementById('to_number_label');

        // Add an event listener to the select field
        transactionMethodSelect.addEventListener('change', function() {
            const selectedIndex = this.selectedIndex;
            const selectedTransaction = {!! json_encode($transactions) !!}[selectedIndex]; // Get selected transaction from PHP array

            // Update the value of the to_number input field with the corresponding to_number
            if (selectedTransaction) {
                toNumberInput.value = selectedTransaction.to_number;
                toNumberLabel.textContent = selectedTransaction.to_number;
            }
        });
    </script>

@endsection
