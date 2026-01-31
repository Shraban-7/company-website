@extends('auth.layout')
@section('title', 'Login')
@section('card_title', 'Sign in')

@section('form')

<form class="space-y-4 md:space-y-6" method="POST">
    @CSRF
    <div>
        <x-form-label>Email</x-form-label>
        <x-input name="email" type="email" required autocomplete="off"/>
    </div>
    <div>
        <x-form-label>Password</x-form-label>
        <x-input name="password" type="password" required autocomplete="off"/>
    </div>
   
    <div class="flex items-center justify-between">
        <div class="flex items-start">
            <div class="flex items-center h-5">
                <input id="remember" aria-describedby="remember" type="checkbox" class="w-4 h-4 border border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-primary-300 dark:bg-gray-700 dark:border-gray-600 dark:focus:ring-primary-600 dark:ring-offset-gray-800">
            </div>
            <div class="ml-3 text-sm">
                <label for="remember" class="text-gray-500 dark:text-gray-300">Remember me</label>
            </div>
        </div>
        <a href="#" class="text-sm font-medium text-primary-600 hover:underline dark:text-primary-500">Forgot password?</a>
    </div>
    <x-button type="submit">Sign in</x-button>
    <x-flash-message/>
</form>

@endsection