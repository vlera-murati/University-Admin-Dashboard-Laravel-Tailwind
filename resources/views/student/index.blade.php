@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-blue-700">Pershendetje, {{ $student->name }}!</h1>
        <p class="text-gray-600 mt-2">Ketu mund te shohesh kurset dhe detyrat e tua.</p>
    </div>

    @forelse($courses as $course)
        <div class="bg-white shadow-lg rounded-lg mb-6 p-6 hover:shadow-xl transition-shadow duration-300">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold text-gray-800">{{ $course->title }}</h2>
                <span class="text-sm text-gray-500">Profesori: {{ $course->professor->name ?? 'Pa profesor' }}</span>
            </div>
            <p class="text-gray-700 mb-4">{{ $course->description }}</p>

            @if($course->homeworks->isEmpty())
                <p class="text-gray-500 italic">Nuk ka detyra te vendosura per kete kurs.</p>
            @else
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Detyrat:</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($course->homeworks as $hw)
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded shadow-sm hover:bg-blue-100 transition-colors duration-200">
                            <h4 class="font-semibold text-blue-700">{{ $hw->title }}</h4>
                            <p class="text-gray-700 mt-1">{{ $hw->description }}</p>
                            <p class="text-gray-500 mt-2 text-sm">Afati: {{ $hw->deadline }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <p class="text-gray-500 italic text-center">Nuk je i regjistruar ne asnje kurs.</p>
    @endforelse
</div>
@endsection
