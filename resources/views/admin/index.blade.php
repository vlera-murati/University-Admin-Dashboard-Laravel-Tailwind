@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Admin Dashboard</h1>
        <div class="flex gap-4">
            <a href="{{ route('admin.createProfessor') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">Shto Profesor</a>
            <a href="{{ route('admin.createStudent') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow">Shto Student</a>
            <a href="{{ route('admin.courses.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg shadow">Shto Lëndë</a>
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-white shadow-lg rounded-xl p-6 flex flex-col items-center justify-center">
            <h2 class="text-3xl font-bold text-gray-800">{{ $professors->count() }}</h2>
            <p class="text-gray-500 mt-2">Profesorë</p>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-6 flex flex-col items-center justify-center">
            <h2 class="text-3xl font-bold text-gray-800">{{ $students->count() }}</h2>
            <p class="text-gray-500 mt-2">Studentë</p>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-6 flex flex-col items-center justify-center">
            <h2 class="text-3xl font-bold text-gray-800">{{ $courses->count() }}</h2>
            <p class="text-gray-500 mt-2">Lëndë</p>
        </div>
    </div>

    {{-- Profesorët --}}
    <div class="mb-12">
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">Profesorët</h2>
        <div class="overflow-x-auto bg-white shadow-lg rounded-xl">
            <table class="min-w-full">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Emri</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-left">Roli</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @forelse($professors as $u)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3">{{ $u->id }}</td>
                        <td class="px-6 py-3">{{ $u->name }}</td>
                        <td class="px-6 py-3">{{ $u->email }}</td>
                        <td class="px-6 py-3">{{ $u->getRoleNames()->join(', ') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-3 text-center text-gray-400">Nuk ka profesorë</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Studentët --}}
    <div class="mb-12">
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">Studentët</h2>
        <div class="overflow-x-auto bg-white shadow-lg rounded-xl">
            <table class="min-w-full">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Emri</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-left">Roli</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @forelse($students as $u)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3">{{ $u->id }}</td>
                        <td class="px-6 py-3">{{ $u->name }}</td>
                        <td class="px-6 py-3">{{ $u->email }}</td>
                        <td class="px-6 py-3">{{ $u->getRoleNames()->join(', ') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-3 text-center text-gray-400">Nuk ka studentë</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Lëndët --}}
    <div>
        <h2 class="text-2xl font-semibold mb-4 text-gray-700">Lëndët</h2>
        <div class="overflow-x-auto bg-white shadow-lg rounded-xl">
            <table class="min-w-full">
                <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Titulli</th>
                        <th class="px-6 py-3 text-left">Përshkrimi</th>
                        <th class="px-6 py-3 text-left">Profesor</th>
                        <th class="px-6 py-3 text-left">Veprime</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @forelse($courses as $c)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-3">{{ $c->id }}</td>
                        <td class="px-6 py-3">{{ $c->title }}</td>
                        <td class="px-6 py-3">{{ $c->description }}</td>
                        <td class="px-6 py-3">{{ $c->professor->name ?? 'Pa Profesor' }}</td>
                        <td class="px-6 py-3 space-x-2">
                            <a href="{{ route('admin.courses.edit', $c->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Edit</a>
                            <form action="{{ route('admin.courses.destroy', $c->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold" onclick="return confirm('A je i sigurt që do fshish këtë lëndë?')">Fshi</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-3 text-center text-gray-400">Nuk ka lëndë</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
