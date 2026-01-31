<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Course Registration Form</title>
    <style>
        /* Add your styles here */

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        #container {
            max-width: 800px;
            margin: 0 auto;
            padding: 10px 20px;
            border: 1px solid black;
        }

        #header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            /* margin-bottom: 30px; */
        }

        #logo {
            width: 110px;
        }

        #company-info {
            text-align: center;
        }

        #form-content {
            margin-top: 20px;
        }

        .applicant-data table {
            width: 100%;
            border-collapse: collapse;
            /* border: 1px solid #000; */
            margin-top: 10px;
        }

        .applicant-data td {
            /* font-weight: bold; */
            padding: 8px;
            border: 1px dashed black;
        }

        .signature table {
            width: 100%;
            margin-top: 30px;
        }

        .signature td {
            padding: 8px;
            text-align: center;
        }

        /* .names{
            margin-top: 5px;
        } */

        h2,
        h3,
        h4 {
            margin: 0;
        }

        /* Add your other styles here */
    </style>
</head>

<body>
    <div id="container">
        <div id="header">
            <table>
                <tr>
                    <td width="17%">
                        <img src="data:image/png;base64,{{ $spinnerTechImg }}" alt="Spinner Tech" width="100%">
                    </td>
                    <td width="66%" style="text-align: center;">
                        <h2>Spinner Tech</h2>
                        <h3>{{$data->course_id}}</h3>
                        <h4> {{$data->phy_handi==1?'Online':'On Campus'}}</h4>
                    </td>
                    <td width="17%">
                        <!-- <img src="" alt="Applicant Picture" width="100%"> -->
                        <img src="data:{{$mime}};base64,{{ $applicantImg }}" alt="Applicant Image" width="100%" style="right:0">
                    </td>
                </tr>
            </table>
        </div>

        <div id="form-content">
            <div class="applicant-data">
                <table>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Full Name:</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->student_name}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Father's Name:</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->father_name}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Mother's Name:</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->mother_name}}</td>
                    </tr>

                    <tr>
                        <td colspan="2" style="border: none;padding:5px">&nbsp;</td>
                    </tr>

                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px;">Date of Birth:</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->dob}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Gender: </td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->gender}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">{{$data->identification_type}}</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->identification_no}}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="border: none;padding:5px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Email:</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->email}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Phone:</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->phone}}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="border: none;padding:5px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Home District</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->home_district}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Upazila</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->upazila}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Post Office</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->post_office}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Address</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->address}}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="border: none;padding:5px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Education Qualification</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->education}}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Have Computer?</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$data->have_computer==1?'Yes':'No'}}</td>
                    </tr>
                    <tr>
                        <td colspan="2" style="border: none;padding:5px">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; width:35%; padding-top:4px;padding-bottom:4px">Payment</td>
                        <td style="padding-top:4px;padding-bottom:4px">{{$payment}}</td>
                    </tr>
                </table>
            </div>

            <!-- Add more form fields as needed -->

        </div>

        <div class="signature">
            <table>
                <tr>
                    <td width="37%">
                        <label for="applicant-signature">Applicant's Signature:</label>
                        <hr>
                        <img src="" alt="applicant's signature" width="100%">
                    </td>
                    <td width="26%"></td>
                    <td width="37%">
                        <label>Author's Signature:</label>
                        <hr>
                        <img src="" alt="author's signature" width="100%">
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>