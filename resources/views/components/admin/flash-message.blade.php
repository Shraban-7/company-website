<!-- @if ($message = Session::get('success'))
<x-admin.alert :type="'success'">{{ $message }}</x-alert>
@endif

@if ($message = Session::get('warning'))
<x-admin.alert :type="'warning'">{{ $message }}</x-alert>
@endif

@if ($message = Session::get('info'))
<x-admin.alert :type="'info'">{{ $message }}</x-alert>
@endif

@if ($message = Session::get('error'))
<x-admin.alert :type="'error'">{{ $message }}</x-alert>
@endif -->

@if ($errors->any())
<div class="alert alert-danger alert-dismissible" role="alert">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <ul>
        @foreach($errors->getMessages() as $key => $value)
        <li>{{ $value[0] }}</li>
        @endforeach
    </ul>
</div>
@endif