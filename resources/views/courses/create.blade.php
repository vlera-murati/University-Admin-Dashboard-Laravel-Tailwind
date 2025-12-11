<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shto Lëndë</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen font-sans">

    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Shto Lëndë të Re</h2>
        <form action="{{ route('admin.courses.store') }}" method="POST" class="space-y-5">
            @csrf
            <input type="text" name="title" placeholder="Titulli i lëndës" 
                   class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
            
            <textarea name="description" placeholder="Përshkrimi" rows="4" 
                      class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
            
            <select name="professor_id" 
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
                @foreach($professor as $prof)
                    <option value="{{ $prof->id }}">{{ $prof->name }}</option>
                @endforeach
            </select>
            
            <button type="submit" 
                    class="w-full bg-blue-500 hover:bg-blue-600 transition text-white font-semibold py-3 rounded-lg">
                Shto Lëndë
            </button>
        </form>
    </div>

</body>
</html>
