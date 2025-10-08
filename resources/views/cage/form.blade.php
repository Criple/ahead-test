@extends('layouts.app')
@section('title','Zoo | Cages')
@section('content')
    <div class="container w-full lg:max-w-4xl max-w-[400px] text-sm">
        <div class="dark:text-[#EDEDEC] mb-4">
            <h1>@if(isset($cage))Обновить @else Добавить @endif Клетку</h1>
        </div>
        <form action="{{ isset($cage) ? route('cage.update', ['cage' => $cage->id]) : route('cage.create') }}" method="POST" class="mb-4 dark:text-[#EDEDEC]">
            @csrf
            <div class="flex items-center max-w-[250px] justify-between mb-4 gap-4">
                <label class="min-w-[100px]">Name:</label>
                <input type="text" value="{{ $cage?->name ?? '' }}" name="name" class="border-[#19140035] hover:border-[#1915014a] border text-[#EDEDEC] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm" required><br><br>
            </div>
            <div class="flex items-center max-w-[250px] justify-between mb-4 gap-4">
                <label class="min-w-[100px]">Capacity:</label>
                <input type="number" min="1" value="{{ $cage?->capacity ?? '1' }}" name="capacity" class="border-[#19140035] hover:border-[#1915014a] border text-[#EDEDEC] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm"><br><br>
            </div>
            <button type="submit" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">@if(isset($cage))Обновить@else Добавить@endif</button>
        </form>

        @if(isset($cage))
            <a href="{{ route('cage.delete', ['cage' => $cage->id])  }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">Удалить</a>
        @endif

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
