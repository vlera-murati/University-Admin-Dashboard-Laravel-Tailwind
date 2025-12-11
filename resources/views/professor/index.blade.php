<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Profesori</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

<nav class="bg-white shadow p-4 flex justify-between items-center">
    <div class="text-xl font-bold">Dashboard Profesori</div>
    <div class="flex gap-4 items-center">
        <span class="font-medium">{{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Dil</button>
        </form>
    </div>
</nav>

<div class="container mx-auto p-6">
    @forelse($courses as $course)
    <div class="bg-white p-6 rounded-xl shadow mb-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold">{{ $course->title }}</h2>
            <span class="text-gray-500 text-sm">ID: {{ $course->id }}</span>
        </div>
        <p class="mb-4 text-gray-700">{{ $course->description }}</p>

        <div class="mb-6">
            <h3 class="text-lg font-medium mb-2">Studentët e regjistruar</h3>
            <div class="overflow-x-auto">
            <table class="min-w-full border bg-gray-50 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">#</th>
                        <th class="px-4 py-2 border">Emri</th>
                        <th class="px-4 py-2 border">Email</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($course->students as $student)
                    <tr class="text-center">
                        <td class="px-4 py-2 border">{{ $student->id }}</td>
                        <td class="px-4 py-2 border">{{ $student->name }}</td>
                        <td class="px-4 py-2 border">{{ $student->email }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-4 py-2 border text-gray-500">Nuk ka studentë</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>

        <div class="mb-6">
            <form action="{{ route('professor.storeStudent', $course->id) }}" method="POST" class="flex gap-2">
                @csrf
                <select name="student_id" class="border p-2 rounded flex-1">
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">{{ $student->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Shto Student</button>
            </form>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-medium mb-2">Detyrat</h3>
            <div class="overflow-x-auto">
            <table class="min-w-full border bg-gray-50 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 border">#</th>
                        <th class="px-4 py-2 border">Titulli Detyrës</th>
                        <th class="px-4 py-2 border">Afati</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($course->homeworks as $hw)
                    <tr class="text-center">
                        <td class="px-4 py-2 border">{{ $hw->id }}</td>
                        <td class="px-4 py-2 border">{{ $hw->title }}</td>
                        <td class="px-4 py-2 border">{{ $hw->deadline ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-4 py-2 border text-gray-500">Nuk ka detyra</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>

        <div>
            <form action="{{ route('professor.storeHomework', $course->id) }}" method="POST" class="flex flex-col gap-2">
                @csrf
                <input type="text" name="title" placeholder="Titulli detyrës" class="border p-2 rounded">
                <textarea name="description" placeholder="Përshkrimi (opsional)" class="border p-2 rounded"></textarea>
                <input type="date" name="deadline" class="border p-2 rounded">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Shto Detyrë</button>
            </form>
        </div>

    </div>
    @empty
    <p class="text-gray-500">Nuk ka lëndë i/e nderuar {{ auth()->user()->name }}.</p>
    @endforelse
</div>

</body>
</html>
