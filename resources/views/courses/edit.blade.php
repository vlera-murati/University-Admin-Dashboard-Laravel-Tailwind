<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edito Lëndë</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans">

    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Edito Lëndë</h2>
        <form action="{{ route('admin.courses.update', $course->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <input type="text" name="title" placeholder="Titulli i lëndës" 
                   value="{{ old('title', $course->title) }}"
                   class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
            
            <textarea name="description" placeholder="Përshkrimi" rows="4" 
                      class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400">{{ old('description', $course->description) }}</textarea>
            
            <select name="professor_id" 
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
                @foreach($professor as $prof)
                    <option value="{{ $prof->id }}" @if($prof->id == $course->professor_id) selected @endif>{{ $prof->name }}</option>
                @endforeach
            </select>
            
            <button type="submit" 
                    class="w-full bg-green-500 hover:bg-green-600 transition text-white font-semibold py-3 rounded-lg">
                Ruaj Ndryshimet
            </button>
        </form>
    </div>

</body>
</html>
