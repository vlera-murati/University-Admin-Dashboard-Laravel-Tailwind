@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    {{-- Profesorët --}}
    <h2 class="text-xl font-semibold mb-2">Profesorët</h2>
    <table class="min-w-full bg-white border border-gray-200 mb-6">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2 border">#</th>
                <th class="px-4 py-2 border">Emri</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">Roli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($professors as $prof)
            <tr class="text-center">
                <td class="px-4 py-2 border">{{ $prof->id }}</td>
                <td class="px-4 py-2 border">{{ $prof->name }}</td>
                <td class="px-4 py-2 border">{{ $prof->email }}</td>
                <td class="px-4 py-2 border">{{ $prof->getRoleNames()->join(', ') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-2 border text-center text-gray-500">Nuk ka profesorë</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Studentët --}}
    <h2 class="text-xl font-semibold mb-2">Studentët</h2>
    <table class="min-w-full bg-white border border-gray-200 mb-6">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2 border">#</th>
                <th class="px-4 py-2 border">Emri</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">Roli</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
            <tr class="text-center">
                <td class="px-4 py-2 border">{{ $student->id }}</td>
                <td class="px-4 py-2 border">{{ $student->name }}</td>
                <td class="px-4 py-2 border">{{ $student->email }}</td>
                <td class="px-4 py-2 border">{{ $student->getRoleNames()->join(', ') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-2 border text-center text-gray-500">Nuk ka studentë</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Lëndët --}}
    <h2 class="text-xl font-semibold mb-2">Lëndët</h2>
    <table class="min-w-full bg-white border border-gray-200">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2 border">#</th>
                <th class="px-4 py-2 border">Titulli</th>
                <th class="px-4 py-2 border">Përshkrimi</th>
                <th class="px-4 py-2 border">Profesor</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courses as $course)
            <tr class="text-center">
                <td class="px-4 py-2 border">{{ $course->id }}</td>
                <td class="px-4 py-2 border">{{ $course->title }}</td>
                <td class="px-4 py-2 border">{{ $course->description }}</td>
                <td class="px-4 py-2 border">{{ $course->professor->name ?? 'Pa Profesor' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-2 border text-center text-gray-500">Nuk ka lëndë</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
