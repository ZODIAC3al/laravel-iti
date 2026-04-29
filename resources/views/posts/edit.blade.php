<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans">

    <div class="max-w-2xl mx-auto px-4 py-16">
        <div class="bg-white rounded-xl shadow-lg border-2 border-black p-8 sm:p-10">

            <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Edit Post {{ $id }}</h1>
<form action="/posts/{{ $id }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    <!-- TITLE -->
    <label for="title" class="relative block">
        <input type="text" id="title" name="title"
               value="{{ $data['title'] }}"
               placeholder="Title"
               class="peer w-full rounded-md border-2 border-gray-200 px-4 py-3 placeholder-transparent shadow-sm focus:border-blue-600 focus:outline-none focus:ring-0 sm:text-sm">

        <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-white px-1.5 text-sm text-gray-500 transition-all
            peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base
            peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600 peer-focus:font-bold">
            Title
        </span>
    </label>

    <!-- AUTHOR -->
    <label for="author" class="relative block">
        <input type="text" id="author" name="author"
               value="{{ $data['author'] }}"
               placeholder="Author"
               class="peer w-full rounded-md border-2 border-gray-200 px-4 py-3 placeholder-transparent shadow-sm focus:border-blue-600 focus:outline-none focus:ring-0 sm:text-sm">

        <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-white px-1.5 text-sm text-gray-500 transition-all
            peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base
            peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600 peer-focus:font-bold">
            Author
        </span>
    </label>

    <!-- BODY -->
    <label for="content" class="relative block">
        <textarea id="content" name="content" rows="6"
                  placeholder="Body"
                  class="peer w-full rounded-md border-2 border-gray-200 px-4 py-3 placeholder-transparent shadow-sm focus:border-blue-600 focus:outline-none focus:ring-0 sm:text-sm">{{ $data['content'] }}</textarea>

        <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-white px-1.5 text-sm text-gray-500 transition-all
            peer-placeholder-shown:top-6 peer-placeholder-shown:text-base
            peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600 peer-focus:font-bold">
            Body
        </span>
    </label>

  <!-- CURRENT IMAGE (if exists) -->
@if(!empty($data->image))
    <div class="mb-4">
        <img src="{{ asset('storage/' . $data->image) }}"
             class="rounded-xl shadow-md w-full max-h-60 object-cover border">
    </div>
@endif

<!-- IMAGE UPLOAD (SAME DESIGN AS CREATE) -->
<label for="image" class="block">
    <span class="block text-sm font-bold text-blue-600 mb-2">
        Post Image
    </span>

    <div class="relative flex items-center justify-center w-full">

        <input
            type="file"
            id="image"
            name="image"
            accept="image/*"
            class="hidden"
        >

        <label for="image"
            class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition group"
        >

            <!-- ICON -->
            <svg class="w-10 h-10 text-gray-400 group-hover:text-blue-600 transition"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

    <!-- BUTTON (same as create) -->
    <div class="group relative inline-block">
        <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-yellow-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0"></span>

        <button type="submit"
                class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
            Update Post
        </button>
    </div>

</form>
        </div>
    </div>

    <script>
document.getElementById('image').addEventListener('change', function (event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
});
</script>

</body>
