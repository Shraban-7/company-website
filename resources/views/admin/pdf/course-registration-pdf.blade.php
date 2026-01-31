<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    {{$data->student_name}}
</body>
</html> -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registration Form</title>
    <style>
        /* Add your styles here */

        body {
            font-family: Arial, sans-serif;
        }

        #container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            text-align: center;
        }

        #header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 0;
            margin-bottom: 0;
            padding-top: 0;
            padding-bottom: 0;
            /* Adjusted to space between elements */
        }

        #logo {
            width: 110px;
            margin-left: 10px;
        }

        #company-info {
            text-align: center;
            /* Adjusted to center-align company information */
        }

        #form-content {
            text-align: left;
            margin-top: 0;
            padding-top: 0;
            /* Adjusted to create space between header and content */
        }

        #applicant-picture {
            margin-top: 20px;
            margin-right: 10px;
        }

        .signature {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            margin-left: 1rem;
            margin-right: 1rem;
        }

        .form-field {
            margin-bottom: 10px;
        }

        .row {
            display: flex;
            flex-wrap: wrap;
            /* margin: -10px; */
            /* Adjust based on your column gap */
        }

        .col {
            box-sizing: border-box;
            margin-top: 1rem;
            width: 30%;
            /* border-bottom: 1px solid grey; */
            /* text-align: center; */
            margin-left: 1rem;
            font-weight: bold;
            
            /* Adjust based on your column gap */
        }
        .col-m{
            width: 10%;
        }
        .col-r {
            float:right;
            box-sizing: border-box;
            padding: 10px;
            width: 50%;
            border-bottom: 1px solid grey;
            /* text-align: center; */
            margin-right: 1rem;
            /* Adjust based on your column gap */
        }
        h2,h3,h4{
            margin-top: 0;
            margin-bottom: .5rem;
        }

        /* Add your other styles here */
    </style>
</head>

<body>
    <div id="container">
        <div id="header">
            <img id="logo" src="{{'/frontend/images/slash-soft-reg.png'}}" alt="Company Logo">
            <div id="company-info">
                <div id="company-name"><h2>Slash SoftTech</h2></div>
                <div id="course-name"><h3>Title</h3></div>
                <!-- <div id="form-title"><h4>Registration Form</h4></div> -->
            </div>
            <img src="" alt="Applicant Picture" width="90" id="applicant-picture">
        </div>
        <div id="form-content">
            <!-- Add your form fields here -->

            <div class="applicant-data" style="margin-left: 10px;">
                <div class="names" style="margin-top: 3rem; ">
                    <div class="row">
                        <div class="col">Full Name:</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->student_name}}</div>
                    </div>
                    <div class="row">
                        <div class="col">Father's Name:</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->father_name}}</div>
                    </div>
                    <div class="row">
                        <div class="col">Mother's Name:</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->mother_name}}</div>
                    </div>
                </div>

                <div class="contact" style="margin-top: 1rem;">
                    <div class="row">
                        <div class="col">Email:</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->email}}</div>
                    </div>
                    <div class="row">
                        <div class="col">Phone:</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->phone}}</div>
                    </div>
                </div>

                <div class="contact" style="margin-top: 1rem;">
                    <div class="row">
                        <div class="col">{{$data->identification_type}}</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->identification_no}}</div>
                    </div>
                    <div class="row">
                        <div class="col">Date of Birth:</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->dob}}</div>
                    </div>
                    <div class="row" style="margin-top: 2rem;">
                        <div style="width: 20%;margin-left:1rem;font-weight:bold">Gender:</div>
                        <div style="width: 10%;border-bottom:1px solid grey">{{$data->gender}}</div>
                        <div style="width: 20%;"></div>
                        <div style="width: 20%;font-weight:bold">Physically Handicapped:</div>
                        <div style="width: 10%;border-bottom:1px solid grey;">{{$data->phy_handi==1?'Yes':'No'}}</div>
                    </div>
                </div>

                <div class="address" style="margin-top: 1rem;">
                    <div class="row">
                        <div class="col">Home District</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->home_district}}</div>
                    </div>
                    <div class="row">
                        <div class="col">Upazila</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->upazila}}</div>
                    </div>
                    <div class="row">
                        <div class="col">Post Office</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->post_office}}</div>
                    </div>
                    <div class="row">
                        <div class="col">Address</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->address}}</div>
                    </div>
                </div>

                <div class="others" style="margin-top: 1rem;">
                    <div class="row">
                        <div class="col">Education Qualification</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->education}}</div>
                    </div>
                    <div class="row">
                        <div class="col">Have Computer?</div>
                        <div class="col-m"></div>
                        <div class="col-r">{{$data->have_computer==1?'Yes':'No'}}</div>
                    </div>
                </div>
            </div>

            <!-- Add more form fields as needed -->

        </div>
        <div class="signature" style="margin-top: 3rem; margin-bottom:1rem;">
            <div id="applicant-signature">
                <label for="applicant-signature">Applicant's Signature:</label>
                <hr>
            </div>
            <div id="author-signature">
                <label>Author's Signature:</label>
                <hr>
            </div>
        </div>
    </div>
</body>

</html>