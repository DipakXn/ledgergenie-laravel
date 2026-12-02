@extends('layouts.app')

@section('content')
    @if($isPreview)
        <div class="bg-amber-50 border-b border-amber-200 text-amber-900">
            <x-ui.container size="xl" class="py-3 text-sm font-medium">
                Preview. This post is not on the public blog until it is published.
            </x-ui.container>
        </div>
    @endif

    <section class="bg-hero-gradient text-white py-16 lg:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-grid-pattern opacity-10 pointer-events-none"></div>
        <x-ui.container size="xl" class="relative z-10">
            <div class="max-w-3xl">
                <a href="{{ route('blogs.index') }}" class="inline-flex items-center text-sm font-semibold text-gray-300 hover:text-white transition-colors">
                    Blog
                </a>

                @if($article->categories->isNotEmpty())
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($article->categories as $category)
                            <a href="{{ route('blogs.index', ['category' => $category->slug]) }}">
                                <x-ui.badge color="green" size="sm">{{ $category->name }}</x-ui.badge>
                            </a>
                        @endforeach
                    </div>
                @endif

                <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                    {{ $article->title }}
                </h1>
                <p class="mt-4 text-gray-300 text-sm sm:text-base font-medium">
                    {{ $article->byline() }}
                    @if($article->published_at)
                        <span aria-hidden="true"> · </span>
                        <time datetime="{{ $article->published_at->toIso8601String() }}">{{ $article->published_at->format('M j, Y') }}</time>
                    @endif
                    <span aria-hidden="true"> · </span>
                    {{ $article->readingTimeLabel() }}
                </p>
            </div>
        </x-ui.container>
    </section>

    <section class="py-16 lg:py-24 bg-white">
        <x-ui.container size="xl">
            <div class="max-w-3xl mx-auto">
                @php
                    $image = $article->getFeaturedImageUrl(\App\Modules\Blog\Models\Article::mediaConversionsEnabled() ? 'large' : '');
                @endphp
                @if($image)
                    <img
                        src="{{ $image }}"
                        alt="{{ $article->title }}"
                        class="mb-10 w-full rounded-2xl object-cover"
                        width="1200"
                        height="800"
                        decoding="async"
                    >
                @endif

                @php
                    $pageStyle = \App\Support\Content\ContentBlocks::pageStyle($article->additional_css);
                    $pageScript = \App\Support\Content\ContentBlocks::pageScript($article->additional_js);
                @endphp
                @if($pageStyle !== '')
                    @push('head')
                        <style>{!! $pageStyle !!}</style>
                    @endpush
                @endif
                @if($pageScript !== '')
                    @push('scripts')
                        <script>{!! $pageScript !!}</script>
                    @endpush
                @endif

                @if(filled($article->content))
                    <x-content.blocks :blocks="$article->content" />
                @endif

                @if($article->tags->isNotEmpty())
                    <div class="mt-10 flex flex-wrap gap-2">
                        @foreach($article->tags as $tag)
                            <a href="{{ route('blogs.index', ['tag' => $tag->slug]) }}">
                                <x-ui.badge color="gray" size="sm">{{ $tag->name }}</x-ui.badge>
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="mt-10 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-6">
                    <span class="text-sm font-semibold text-gray-900">Share</span>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ rawurlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-brand-blue hover:text-brand-green">LinkedIn</a>
                    <a href="https://twitter.com/intent/tweet?url={{ rawurlencode($shareUrl) }}&text={{ rawurlencode($article->title) }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-brand-blue hover:text-brand-green">X</a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer" class="text-sm font-semibold text-brand-blue hover:text-brand-green">Facebook</a>
                </div>
            </div>
        </x-ui.container>
    </section>

    @if($related->isNotEmpty())
        <section class="pb-16 lg:pb-24 bg-white">
            <x-ui.container size="xl">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-gray-900">Related posts</h2>
                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($related as $post)
                        <x-ui.card class="flex h-full flex-col" padding="sm">
                            <h3 class="text-lg font-bold text-gray-900">
                                <a href="{{ route('blog.show', ['slug' => $post->slug]) }}" class="hover:text-brand-blue transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            @if(filled($post->excerpt))
                                <p class="mt-2 text-sm text-muted leading-relaxed line-clamp-3">{{ $post->excerpt }}</p>
                            @endif
                            <p class="mt-auto pt-4 text-sm text-muted">{{ $post->byline() }}</p>
                        </x-ui.card>
                    @endforeach
                </div>
            </x-ui.container>
        </section>
    @endif
@endsection
