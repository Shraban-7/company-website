@if ($message = Session::get('success'))
<x-alert :type="'success'">{{ $message }}</x-alert>
@endif

@if ($message = Session::get('warning'))
<x-alert :type="'warning'">{{ $message }}</x-alert>
@endif

@if ($message = Session::get('info'))
<x-alert :type="'info'">{{ $message }}</x-alert>
@endif

@if ($message = Session::get('error'))
<x-alert :type="'error'">{{ $message }}</x-alert>
@endif

@if ($errors->any())
<div class="flex p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800" role="alert">
    <ul>
        @foreach($errors->getMessages() as $key => $value)
        <li>{{ $value[0] }}</li>
        @endforeach
    </ul>
</div>
@endif