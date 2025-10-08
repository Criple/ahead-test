@extends('layouts.app')
@section('title','Zoo')
@section('content')
    <div class="container w-full lg:max-w-4xl max-w-[400px] text-sm">
        <div class="dark:text-[#EDEDEC] mb-4">
            <h1>Zoo</h1>
        </div>
        @if (session('message'))
            <div class="alert alert-success dark:text-[#EDEDEC] mb-4">
                {{ session('message') }}
            </div>
        @endif
        <div class="cages__container flex items-center mb-4 justify-start gap-4">
            @foreach($cages as $cage)
                <div class="mb-4 inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                    <div class="cage">
                        <div class="cage__name"><a class="hover:underline" href="{{ route('cage.form', ['cage' => $cage->id]) }}" title="Редактировать">{{ $cage->name }}, вместимость - {{ $cage->capacity }}</a></div>
                        <div class="cage__inner">
                            @foreach($cage->beasts as $animal)
                                <div class="beast">
                                    @if($animal->image_path)
                                        <a class="hover:underline" href="{{ route('beast.form', ['beast' => $animal->id]) }}" title="Редактировать">
                                            <img class="mb-4 inline-block max-w-[50px]" src="{{ asset('storage/' . $animal?->image_path) }}"  alt="" />
                                        </a>
                                    @else
                                        <a class="hover:underline" href="{{ route('beast.form', ['beast' => $animal->id]) }}" title="Редактировать">{{ $animal->name }}</a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if(isset($beastsCount))
            <div class="statistics__container flex items-center dark:text-[#EDEDEC] mb-4 justify-start gap-4">
                В зоопарке на данный момент проживают {{ $beastsCount }} животных
            </div>
        @endif
    </div>

@endsection
