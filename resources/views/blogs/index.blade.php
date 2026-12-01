@extends('layouts.app')

@section('content')
    <section class="bg-hero-gradient text-white py-16 lg:py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-grid-pattern opacity-10 pointer-events-none"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-brand-blue-light/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-brand-green/10 rounded-full blur-3xl pointer-events-none"></div>

        <x-ui.container size="xl" class="relative z-10">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 text-white text-xs font-semibold uppercase tracking-wider mb-4 border border-white/15">
                    <span class="w-2 h-2 rounded-full bg-brand-green"></span>
                    Insights
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight">
                    LedgerGenie Blog
                </h1>
                <p class="mt-4 text-gray-300 text-base sm:text-lg font-medium max-w-2xl">
                    Practical notes on bookkeeping automation, client workflows, and how finance teams get more done with less manual work.
                </p>
            </div>
        </x-ui.container>
    </section>

    <section class="py-16 lg:py-24 bg-surface">
        <x-ui.container size="xl">
            @if($posts->isEmpty())
                <x-ui.card :hover="false" class="text-center">
                    <h2 class="text-2xl font-bold text-gray-900">No posts yet</h2>
                    <p class="mt-3 text-muted">Published articles will appear here.</p>
                </x-ui.card>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($posts as $post)
                        <x-ui.card class="flex h-full flex-col overflow-hidden" padding="sm">
                            <a href="{{ route('blog.show', ['slug' => $post->slug]) }}" class="block overflow-hidden rounded-xl bg-surface-2">
                                @php
                                    $image = $post->getFeaturedImageUrl(\App\Modules\Blog\Models\Article::mediaConversionsEnabled() ? 'medium' : '');
                                @endphp
                                @if($image)
                                    <img
                                        src="{{ $image }}"
                                        alt="{{ $post->title }}"
                                        class="aspect-video w-full object-cover"
                                        width="800"
                                        height="600"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                @else
                                    <div class="aspect-video w-full bg-gradient-to-br from-brand-blue to-brand-blue-dark" role="img" aria-label="{{ $post->title }}"></div>
                                @endif
                            </a>

                            @if($post->categories->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach($post->categories as $category)
                                        <a href="{{ route('blogs.index', ['category' => $category->slug]) }}">
                                            <x-ui.badge color="blue" size="sm">{{ $category->name }}</x-ui.badge>
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <h2 class="mt-3 text-xl font-bold tracking-tight text-gray-900">
                                <a href="{{ route('blog.show', ['slug' => $post->slug]) }}" class="hover:text-brand-blue transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h2>

                            @if(filled($post->excerpt))
                                <p class="mt-2 text-muted leading-relaxed line-clamp-3">{{ $post->excerpt }}</p>
                            @endif

                            <p class="mt-auto pt-4 text-sm text-muted">
                                {{ $post->byline() }}
                                @if($post->published_at)
                                    <span aria-hidden="true"> · </span>
                                    <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('M j, Y') }}</time>
                                @endif
                            </p>
                        </x-ui.card>
                    @endforeach
                </div>

                @if($posts->hasPages())
                    <div class="mt-12">
                        {{ $posts->links('blogs.pagination') }}
                    </div>
                @endif
            @endif
        </x-ui.container>
    </section>
@endsection
