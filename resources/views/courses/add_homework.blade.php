<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shto Detyrë</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans">

    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md">

        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Shto Detyrë për {{ $course->title }}</h2>

        <form action="{{ route('professor.storeHomework', $course->id) }}" method="POST" class="space-y-4">
            @csrf

            <select name="student_id" class="w-full border p-2 rounded">
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>

            <input type="text" name="title" placeholder="Titulli i detyrës" class="w-full border p-2 rounded">
            <textarea name="description" placeholder="Përshkrimi i detyrës" class="w-full border p-2 rounded"></textarea>

            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded w-full hover:bg-green-600">Shto Detyrë</button>
        </form>

    </div>

</body>
</html>
