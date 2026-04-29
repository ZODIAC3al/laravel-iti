<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans">
        <div class="max-w-2xl mx-auto px-4 py-16">
        <div class="bg-white rounded-xl shadow-lg border-2 border-black p-8 sm:p-10">
<form action="/posts/{{ $post->id }}" method="POST" class="space-y-6">
    @csrf
    @method('DELETE')

    <div class="p-6 bg-red-50 border-l-4 border-red-500 rounded-r-lg">
        <p class="text-red-700 font-medium">Are you sure you want to delete this post?</p>
        <p class="text-sm text-red-600 mt-1">This action will move it to trash.</p>
    </div>

    <div class="flex gap-4">
        <button type="submit"
            class="bg-red-600 text-white px-8 py-3 rounded-md font-bold uppercase tracking-widest hover:bg-red-700 transition shadow-lg">
            Confirm Delete
        </button>

        <a href="/posts"
           class="border-2 border-gray-300 text-gray-600 px-8 py-3 rounded-md font-bold uppercase tracking-widest hover:bg-gray-100 transition text-center">
            Cancel
        </a>
    </div>
</form>
        </div>
    </div>


    </body>
</html>
