@extends('layouts.app')
@section('title','Zoo | Animals')
@section('content')
    <div class="container w-full lg:max-w-4xl max-w-[400px] text-sm">
        <div class="dark:text-[#EDEDEC] mb-4">
            <h1>@if(isset($beast))Обновить @else Добавить @endif Животное</h1>
        </div>
        <form enctype="multipart/form-data" action="{{ isset($beast) ? route('beast.update', ['beast' => $beast->id]) : route('beast.create') }}" method="POST" class="mb-4 dark:text-[#EDEDEC]">
            @csrf
            <div class="flex items-center max-w-[300px] justify-start mb-4 gap-4">
                <label class="min-w-[100px]">Cage:</label>
                <select name="cage_id" class="min-w-[164px] border-[#19140035] hover:border-[#1915014a] border text-[#EDEDEC] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm" required>
                    @foreach($cages as $cage)
                        <option class="text-[#1b1b18]" @if(isset($beast) && $cage->id == $beast->cage_id) selected @endif value="{{ $cage->id }}">{{ $cage->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center max-w-[300px] justify-start mb-4 gap-4">
                <label class="min-w-[100px]">Species:</label>
                <input type="text" value="{{ $beast?->species ?? '' }}" name="species" class="border-[#19140035] hover:border-[#1915014a] border text-[#EDEDEC] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm" required><br><br>
            </div>
            <div class="flex items-center max-w-[300px] justify-start mb-4 gap-4">
                <label class="min-w-[100px]">Name:</label>
                <input type="text" value="{{ $beast?->name ?? '' }}" name="name" class="border-[#19140035] hover:border-[#1915014a] border text-[#EDEDEC] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm" required><br><br>
            </div>
            <div class="flex items-center max-w-[300px] justify-start mb-4 gap-4">
                <label class="min-w-[100px]">Age:</label>
                <input type="number" min="1" value="{{ $beast?->age ?? '1' }}" name="age" class="border-[#19140035] hover:border-[#1915014a] border text-[#EDEDEC] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm" required><br><br>
            </div>
            <div class="flex items-center max-w-[300px] justify-start mb-4 gap-4">
                <label class="min-w-[100px]">Description:</label>
                <textarea name="description" class="max-w-[164px] border-[#19140035] hover:border-[#1915014a] border text-[#EDEDEC] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm">{{ $beast?->description ?? '' }}</textarea>
            </div>
            <div class="flex items-center max-w-[300px] justify-start mb-4 gap-4">
                <label class="min-w-[100px]">Image:</label>
                @if($beast?->image_path)
                    <img class="mb-4 inline-block max-w-[50px]" src="{{ asset('storage/' . $beast?->image_path) }}"  alt="" />
                @endif
                <input type="file" name="image" />
            </div>
            <button type="submit" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">@if(isset($beast))Обновить@else Добавить@endif</button>
        </form>

        @if(isset($beast))
            <a href="{{ route('beast.delete', ['beast' => $beast->id])  }}" class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">Удалить</a>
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
