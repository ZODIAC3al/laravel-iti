<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trash Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

<div class="max-w-5xl mx-auto py-16">

    <h1 class="text-3xl font-bold mb-8">Deleted Posts (Trash)</h1>

    <a href="/posts" class="text-blue-600 font-bold">← Back to Posts</a>

    <div class="mt-8 space-y-4">

        @foreach ($posts as $post)
            <div class="bg-white p-6 border-2 border-black rounded-lg flex justify-between items-center">

                <div>
                    <h2 class="font-bold text-xl">{{ $post->title }}</h2>
                    <p class="text-gray-600">{{ $post->author }}</p>
                </div>

                <form action="/posts/{{ $post->id }}/restore" method="POST">
                    @csrf
                         <div class="group relative inline-block my-4">
                              <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-green-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0 " ></span>
                    <button class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
                        Restore
                    </button>
        </div>
                 
          
       
                </form>

            </div>
        @endforeach

    </div>

</div>

</body>
</html>