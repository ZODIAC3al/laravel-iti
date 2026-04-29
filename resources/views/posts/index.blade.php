<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posts Index</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        <div class="mb-12 text-center">
            <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl">Latest Articles</h1>
            <p class="mt-4 text-lg text-gray-500">Check out what our authors have been writing.</p>
        </div>


        <div class="group relative inline-block my-4">
            <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-green-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0 " ></span>
            <a  href="/posts/create" class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
                Add Post
            </a>
        </div>

        <div class="group relative inline-block my-4 ml-4">
            <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-red-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0"></span>
            <a href="/posts/trash" class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
                Restore Posts
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          @foreach ($posts as $post)
<a href="/posts/{{ $post->id }}" class="group relative block h-64 sm:h-80 lg:h-96">

    <span class="absolute inset-0 border-2 border-dashed border-black rounded-xl"></span>

    <div class="relative flex h-full transform items-end border-2 border-black bg-white rounded-xl transition-transform group-hover:-translate-x-2 group-hover:-translate-y-2 overflow-hidden">

        {{-- ✅ IMAGE LAYER (NEW - does not affect design) --}}
        @if ($post->image)
            <img
                src="{{ asset('storage/' . $post->image) }}"
                class="absolute inset-0 h-full w-full object-cover opacity-20 group-hover:opacity-30 transition"
                alt="Post Image"
            >
        @endif

        {{-- ORIGINAL CONTENT --}}
        <div class="relative z-10 px-4 pb-4 transition-opacity group-hover:absolute group-hover:opacity-0 sm:px-6 sm:pb-4 lg:px-8 lg:pb-8">

            <svg xmlns="http://www.w3.org/2000/svg" class="size-6 sm:size-8 text-blue-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                </path>
            </svg>

            <h2 class="mt-4 text-xl font-bold sm:text-2xl text-gray-900">
                {{ $post->title }}
            </h2>
        </div>

        <div class="relative z-10 absolute p-4 opacity-0 transition-opacity group-hover:relative group-hover:opacity-100 sm:p-6 lg:p-8 w-full">

            <p class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">
                By {{ $post->author }}
            </p>

            <h3 class="text-xl font-bold sm:text-2xl text-gray-900">
                {{ $post->title }}
            </h3>

            <p class="mt-4 text-sm sm:text-base text-gray-600 line-clamp-3">
                {{ $post->content }}
            </p>

            <p class="mt-8 font-bold text-black flex items-center">
                Read more
                <span class="ml-2 transition-transform group-hover:translate-x-1">&rarr;</span>
            </p>
        </div>

    </div>
</a>
@endforeach
        </div>

        <div class="mt-12">
            {{ $posts->links('pagination.custom') }}
        </div>

    </div>

</body>
</html>
