<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>show Post</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans">
    <div class="fixed inset-0 z-50 grid place-items-center bg-black/50 p-4 md:p-12" role="dialog" aria-modal="true" aria-labelledby="modalTitle">

        <div class="w-full max-w-5xl min-h-[60vh] flex flex-col justify-between rounded-lg bg-white p-8 md:p-12 shadow-lg overflow-y-auto">

            <div>
                <h2 id="modalTitle" class="text-3xl font-bold text-gray-900 sm:text-4xl">{{$data->title ?? ''}}</h2>

                @if($data->image)
    <div class="mt-6">
        <div class="overflow-hidden rounded-xl border-2 border-gray-200 shadow-md">
            <img
                src="{{ asset('storage/' . $data->image) }}"
                alt="Post Image"
                class="w-full max-h-[400px] object-cover hover:scale-105 transition duration-300"
            >
        </div>
    </div>
@endif

                <div class="mt-8">
                  <h3 class="text-xl font-medium text-gray-700 italic">
 {{ $data->author ?? 'Anonymous' }}
</h3>

 <div class="mt-4 text-lg leading-relaxed text-gray-700">
     {{ $data['body'] ?? 'No body available.' }}
 </div>
                </div>
            </div>

            <footer class="mt-12 flex justify-end gap-2">
                <div class="group relative inline-block">
                    <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-yellow-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0"></span>
                    <a href="/posts" class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
                        back to Posts
                    </a>
                </div>
                <div class="group relative inline-block">
                    <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-blue-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0"></span>
                    <a  href="/posts/{{ $data->id }}/edit" class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
                        Edit
                    </a>
                </div>
                <div class="group relative inline-block">
                    <span class="absolute inset-0 translate-x-1.5 translate-y-1.5 bg-red-300 transition-transform group-hover:translate-x-0 group-hover:translate-y-0"></span>
                    <a href="/posts/delete/{{ $data->id }}" class="relative inline-block border-2 border-current px-8 py-3 text-sm font-bold tracking-widest text-black uppercase">
                        Delete
                    </a>
                </div>
            </footer>

        </div>
    </div>
</body>
</html>
