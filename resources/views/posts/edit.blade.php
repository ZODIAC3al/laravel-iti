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

            <form action="/posts/{{ $id }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <label for="title" class="relative block">
                    <input type="text" id="title" name="title"
                           value="{{ $data['title'] ?? '' }}"
                           placeholder="Title"
                           class="peer w-full rounded-md border-2 border-gray-200 px-4 py-3 placeholder-transparent shadow-sm focus:border-blue-600 focus:outline-none focus:ring-0 sm:text-sm">
                    <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-white px-1.5 text-sm text-gray-500 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600 peer-focus:font-bold">
                        Title
                    </span>
                </label>

                <label for="author" class="relative block">
                    <input type="text" id="author" name="author"
                           value="{{ $data['author'] ?? '' }}"
                           placeholder="Author"
                           class="peer w-full rounded-md border-2 border-gray-200 px-4 py-3 placeholder-transparent shadow-sm focus:border-blue-600 focus:outline-none focus:ring-0 sm:text-sm">
                    <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-white px-1.5 text-sm text-gray-500 transition-all peer-placeholder-shown:top-1/2 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600 peer-focus:font-bold">
                        Author
                    </span>
                </label>

                <label for="content" class="relative block">
                    <textarea id="content" name="content" rows="6" placeholder="Content"
                              class="peer w-full rounded-md border-2 border-gray-200 px-4 py-3 placeholder-transparent shadow-sm focus:border-blue-600 focus:outline-none focus:ring-0 sm:text-sm">{{ $data['content'] ?? '' }}</textarea>
                    <span class="pointer-events-none absolute start-2.5 top-0 -translate-y-1/2 bg-white px-1.5 text-sm text-gray-500 transition-all peer-placeholder-shown:top-6 peer-placeholder-shown:text-base peer-focus:top-0 peer-focus:text-sm peer-focus:text-blue-600 peer-focus:font-bold">
                        Content
                    </span>
                </label>

                <div class="flex gap-4">
                    <div class="group relative inline-block">
                        <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-yellow-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0"></span>
                        <button type="submit" class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
                            Update Post
                        </button>
                    </div>
                    <div class="group relative inline-block">
                        <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-gray-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0"></span>
                        <a href="/posts/{{ $data['id'] }}" class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
                            Cancel
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </div>

</body>
</html>

