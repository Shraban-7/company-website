<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | Spinnertech Admin Panel</title>

    <!-- Google Font: Source Sans Pro -->
    <!-- <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback"> -->

    <link rel="stylesheet" href="{{ asset('libs/fontawesome6.3.0/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/ionicons/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/css/adminlte.css') }}?v=1">

    <!-- <link rel="stylesheet" href="{{ asset('admin/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}"> -->

    <link rel="stylesheet" href="{{ asset('admin/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/toastr/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/summernote/summernote-bs4.min.css') }}">
    <!-- <link rel="stylesheet" href="{{ asset('admin/plugins/codemirror/codemirror.css') }}">
    <link rel="stylesheet" href="{{ asset('admin//plugins/codemirror/theme/monokai.css') }}"> -->
    <link rel="stylesheet" href="{{ asset('admin/plugins/simplemde/simplemde.min.css') }}">

    <link rel="stylesheet" href="{{ asset('admin/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

    <!-- QUILL EDITOR START -->
    <style>
        #quill-editor {
            height: 300px;
        }

        #quill-editor-facility {
            height: 250px;
            font-size: 1rem;
        }

        #quill-editor-responsibility {
            height: 250px;
            font-size: 1rem;
        }

        #quill-editor-requirement {
            height: 250px;
            font-size: 1rem;
        }
    </style>

    @stack('style')

    <link rel="stylesheet" href="{{ asset('libs/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('libs/quill/quill.core.css') }}">
    <script src="{{ asset('libs/quill/quill.js') }}"></script>
    <script src="{{ asset('libs/quill/image-resize.min.js') }}"></script>
    <!-- QUILL EDITOR ENDS -->
</head>

<body class="hold-transition sidebar-mini ">

    <div class="wrapper">

        <x-admin.navbar />

        <x-admin.sidebar />

        <div class="content-wrapper">
            <div class="container-fluid p-3">
                <x-admin.flash-message />
                @yield('main')
            </div>
        </div>

        <footer class="main-footer">
            <strong>Copyright &copy; {{ date('Y') }} <a href="/">{{ env('APP_NAME') }}</a>.</strong>
            All rights reserved.
        </footer>
    </div>

    <script src="{{asset('admin/plugins/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('admin/js/adminlte.js')}}"></script>
    <!-- <script src="{{asset('admin/plugins/chart.js/Chart.min.js')}}"></script> -->
    <!-- bs-custom-file-input -->
    <script src="{{asset('admin/plugins/bs-custom-file-input/bs-custom-file-input.min.js')}}"></script>

    <!-- DataTables  & Plugins -->
    <!-- <script src="{{asset('admin/plugins/datatables/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('admin/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
        <script src="{{asset('admin/plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
        <script src="{{asset('admin/plugins/datatables-responsive/js/responsive.bootstrap4.min.js')}}"></script>
        <script src="{{asset('admin/plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
        <script src="{{asset('admin/plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script> -->
    <script src="{{asset('admin/plugins/jszip/jszip.min.js')}}"></script>
    <script src="{{asset('admin/plugins/pdfmake/pdfmake.min.js')}}"></script>
    <script src="{{asset('admin/plugins/pdfmake/vfs_fonts.js')}}"></script>
    <!-- <script src="{{asset('admin/plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
        <script src="{{asset('admin/plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
        <script src="{{asset('admin/plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script> -->
    <!-- <script src="{{ asset('libs/bootstrap/5.3.2/bootstrap.bundle.min.js') }}"></script> -->

    <script src="{{asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('admin/plugins/sweetalert2/sweetalert2.min.js')}}"></script>
    <script src="{{asset('admin/plugins/toastr/toastr.min.js')}}"></script>
    <script src="{{asset('admin/plugins/summernote/summernote-bs4.min.js')}}"></script>

    <!-- CodeMirror -->
    <!-- <script src="{{asset('admin/plugins/codemirror/codemirror.js')}}"></script>
        <script src="{{asset('admin/plugins/codemirror/mode/css/css.js')}}"></script>
        <script src="{{asset('admin/plugins/codemirror/mode/xml/xml.js')}}"></script>
        <script src="{{asset('admin/plugins/codemirror/mode/htmlmixed/htmlmixed.js')}}"></script> -->
    <!-- Page specific script -->

    <!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->
    <script src="{{ asset('admin/plugins/select2/js/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2();
            $('.summernote').summernote();
            bsCustomFileInput.init();
        });
    </script>
    @if (session('success'))
    <script>
        toastr.success('{{session("success")}}');
    </script>
    @endif

    @stack('scripts')
    @stack('footer')
</body>

</html>