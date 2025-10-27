<x-filament-panels::page>
    <div class="max-w-4xl mx-auto p-4 sm:p-6 lg:p-8 bg-white dark:bg-gray-800 shadow-xl rounded-lg">
        @if($article)

            {{-- Source --}}
            <p class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">
                {{ data_get($article, 'source.name', 'Unknown Source') }}
            </p>

            {{-- Title --}}
            <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 dark:text-white leading-tight mb-4">
                {{ data_get($article, 'title', 'Untitled Article') }}
            </h1>

            {{-- Author --}}
            <p class="text-base text-gray-600 dark:text-gray-400 mb-1">
                By {{ data_get($article, 'author.name', data_get($article, 'author', 'A Staff Writer')) }}
            </p>

            {{-- Date (Small Italic) --}}
            @if(data_get($article, 'published_at'))
                <p class="text-sm italic text-gray-500 dark:text-gray-400 mb-6 border-b pb-4 border-gray-200 dark:border-gray-700">
                    Published: {{ \Illuminate\Support\Carbon::parse(data_get($article, 'published_at'))->format('M d, Y \a\t h:i A') }}
                </p>
            @endif

            {{-- Image --}}
            @if(data_get($article, 'url_to_image'))
                <figure class="mb-8">
                    <img src="{{ data_get($article, 'url_to_image') }}"
                         alt="{{ data_get($article, 'title', 'Article image') }}"
                         class="w-full max-h-[400px] object-cover rounded-lg shadow-md">
                </figure>
            @endif

            {{-- Description / Content --}}
            <div class="prose dark:prose-invert max-w-none text-gray-800 dark:text-gray-200 leading-relaxed text-lg space-y-6">
                {{-- Use description as the main content if 'content' is not available --}}
                @php
                    $mainContent = data_get($article, 'content') ?: data_get($article, 'description', 'No content available.');
                    // If content ends with an ellipsis or a typical placeholder, you might want to strip it for a cleaner look
                    if (str_ends_with($mainContent, '[...]')) {
                        $mainContent = rtrim($mainContent, '[...]');
                    }
                @endphp
                {!! $mainContent !!}
            </div>

            <hr class="my-8 border-gray-200 dark:border-gray-700">

            {{-- Original article link --}}
            @if(data_get($article, 'url') && data_get($article, 'content'))
                {{-- Only show this link if we actually had full content and not just the description --}}
                <div class="text-center">
                    <a href="{{ data_get($article, 'url') }}" target="_blank"
                       class="text-base font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-200 transition duration-150 ease-in-out underline">
                        Read the original article at {{ data_get($article, 'source.name', 'Source') }}
                    </a>
                </div>
            @endif

        @else
            <p class="text-center text-2xl font-semibold text-gray-500 dark:text-gray-400 py-10">
                📰 Article not found.
            </p>
        @endif
    </div>
</x-filament-panels::page>