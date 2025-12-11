<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Profesori</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <div class="container mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">Mirësevini, {{ $professor->name }}</h1>

        <h2 class="text-xl font-semibold mb-2">Lëndët tuaja</h2>
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 border">#</th>
                    <th class="px-4 py-2 border">Titulli i lëndës</th>
                    <th class="px-4 py-2 border">Veprime</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr class="text-center">
                        <td class="px-4 py-2 border">{{ $course->id }}</td>
                        <td class="px-4 py-2 border">{{ $course->title }}</td>
                        <td class="px-4 py-2 border space-x-2">
                            <a href="{{ route('professor.addStudent', $course->id) }}" class="text-blue-500 hover:underline">Shto Student</a>
                            <a href="{{ route('professor.addHomework', $course->id) }}" class="text-green-500 hover:underline">Shto Detyrë</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-2 border text-gray-500">Nuk ka lëndë</td>
                    </tr>
                @endforelse
            </tbody>
        </table>Okey po

    </div>

</body>
</html>
