<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans">

    <div class="max-w-2xl mx-auto px-4 py-16">

        <div class="bg-white rounded-xl shadow-lg border-2 border-black p-8 sm:p-10">

            <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Create a New Post</h1>

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                    <ul class="list-disc list-inside text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/posts" method="POST"  enctype="multipart/form-data" class="space-y-6">
                @csrf

                <label for="title" class="relative block">
                    <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Title" class="peer w-full rounded-md border-2 border-gray-200 px-4 py-3 placeholder-transparent shadow-sm focus:border-blue-600 focus:outline-none focus:ring-0 sm:text-sm">
                    <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-white px-1.5 text-sm text-gray-500 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600 peer-focus:font-bold">
                        Title
                    </span>
                </label>

               <label for="author" class="relative block">
    <select id="author" name="author" class="peer w-full appearance-none rounded-md border-2 border-gray-200 bg-white px-4 py-3 shadow-sm focus:border-blue-600 focus:outline-none focus:ring-0 sm:text-sm">
        <option value="" disabled {{ old('author') ? '' : 'selected' }}>Select an Author</option>

        @foreach($users as $user)
            <option value="{{ $user->name }}" {{ old('author') == $user->name ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
        @endforeach
    </select>

    <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-white px-1.5 text-sm font-bold text-blue-600 transition-all">
        Author
    </span>

    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
    </div>
</label>
                <label for="body" class="relative block">
                    <textarea id="body" name="body" rows="6" placeholder="Body" class="peer w-full rounded-md border-2 border-gray-200 px-4 py-3 placeholder-transparent shadow-sm focus:border-blue-600 focus:outline-none focus:ring-0 sm:text-sm">{{ old('body') }}</textarea>
                    <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-white px-1.5 text-sm text-gray-500 transition-all peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600 peer-focus:font-bold">
                        Body
                    </span>
                </label>

                <label for="image" class="block">
    <span class="block text-sm font-bold text-blue-600 mb-2">
        Post Image
    </span>

    <div class="relative flex items-center justify-center w-full">

        <!-- Hidden file input -->
        <input
            type="file"
            id="image"
            name="image"
            accept="image/*"
            class="hidden peer"
        >

        <!-- Upload box -->
        <label for="image"
            class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition group"
        >

            <!-- Icon -->
            <svg class="w-10 h-10 text-gray-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M7 16V12m0 0V8m0 4h10m4 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>

            <p class="mt-2 text-sm text-gray-500">
                Click to upload an image
            </p>

            <p class="text-xs text-gray-400">
                PNG, JPG, WEBP (max 2MB)
            </p>
        </label>
    </div>
</label>

<img id="preview" class="hidden mt-4 rounded-lg shadow-md w-full max-h-60 object-cover">

                <div class="group relative inline-block">
                    <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-yellow-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0"></span>
                    <button type="submit" class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
                        Publish Post
                    </button>
                </div>

            </form>
        </div>
    </div>
<script>
document.getElementById('image').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
});
</script>
</body>
</html>
