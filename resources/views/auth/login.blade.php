@extends('layouts.app')
@section('title','Zoo | Login')
@section('content')
    <div class="container w-full lg:max-w-4xl max-w-[400px] text-sm">
        <div class="dark:text-[#EDEDEC] mb-4">
            <h1>Login</h1>
        </div>
        <form action="{{ route('login') }}" method="POST" class="dark:text-[#EDEDEC]">
            @csrf
            <div class="flex items-center max-w-[250px] justify-between mb-4 gap-4">
                <label class="min-w-[100px]">Email:</label>
                <input type="email" name="email" class="border-[#19140035] hover:border-[#1915014a] border text-[#EDEDEC] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm" required><br><br>
            </div>
            <div class="flex items-center max-w-[250px] justify-between mb-4 gap-4">
                <label class="min-w-[100px]">Password:</label>
                <input type="password" name="password" class="border-[#19140035] hover:border-[#1915014a] border text-[#EDEDEC] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm" required><br><br>
            </div>
            <button type="submit" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">Login</button>
        </form>

        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection
