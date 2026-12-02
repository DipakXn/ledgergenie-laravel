@props(['blocks' => [], 'showToc' => true])

@php
    $document = \App\Support\Content\ContentDocument::from($blocks);
    $renderToc = filter_var($showToc, FILTER_VALIDATE_BOOLEAN);
@endphp

<div class="blog-content space-y-8">
    @if($renderToc && $document->hasTableOfContents())
        <nav aria-label="Table of contents" class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <p class="text-sm font-semibold text-slate-900">On this page</p>
            <ol class="mt-3 space-y-2">
                @foreach($document->headings as $heading)
                    <li @class([
                        'text-sm',
                        'pl-4' => $heading['level'] === 'h3',
                        'pl-8' => $heading['level'] === 'h4',
                    ])>
                        <a href="#{{ $heading['id'] }}" class="font-semibold text-brand-blue hover:text-brand-green">{{ $heading['text'] }}</a>
                    </li>
                @endforeach
            </ol>
        </nav>
    @endif

    @foreach($document->blocks as $block)
        @switch($block['type'])
            @case('heading')
                @if($block['level'] === 'h3')
                    <h3 id="{{ $block['id'] }}" @class(['scroll-mt-24', 'text-center' => $block['align'] === 'center'])>{{ $block['text'] }}</h3>
                @elseif($block['level'] === 'h4')
                    <h4 id="{{ $block['id'] }}" @class(['scroll-mt-24', 'text-center' => $block['align'] === 'center'])>{{ $block['text'] }}</h4>
                @else
                    <h2 id="{{ $block['id'] }}" @class(['scroll-mt-24', 'text-center' => $block['align'] === 'center'])>{{ $block['text'] }}</h2>
                @endif
                @break

            @case('paragraph')
                <div class="prose prose-lg max-w-none prose-headings:text-slate-900 prose-p:text-[#334155] prose-p:leading-8 prose-a:text-brand-blue prose-a:font-semibold">
                    {!! $block['html'] !!}
                </div>
                @break

            @case('image')
                <figure>
                    <img src="{{ $block['url'] }}" alt="{{ $block['alt'] }}" class="w-full rounded-2xl" loading="lazy" decoding="async">
                    @if($block['caption'] !== '')
                        <figcaption class="mt-2 text-sm text-slate-500">{{ $block['caption'] }}</figcaption>
                    @endif
                </figure>
                @break

            @case('gallery')
                <figure>
                    @if($block['title'] !== '')
                        <h3 @if($block['title_id']) id="{{ $block['title_id'] }}" @endif class="scroll-mt-24">{{ $block['title'] }}</h3>
                    @endif
                    @if($block['images'] !== [])
                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach($block['images'] as $image)
                                <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" class="w-full rounded-xl object-cover" loading="lazy" decoding="async">
                            @endforeach
                        </div>
                    @endif
                    @if($block['caption'] !== '')
                        <figcaption class="mt-2 text-sm text-slate-500">{{ $block['caption'] }}</figcaption>
                    @endif
                </figure>
                @break

            @case('quote')
                <blockquote class="my-7 rounded-r-2xl border-l-4 border-brand-green bg-[#f8fafc] py-4 pl-6 pr-4">
                    <p class="text-lg font-semibold italic leading-relaxed text-brand-blue sm:text-xl">{{ $block['quote'] }}</p>
                    @if($block['author'] !== '' || $block['role'] !== '')
                        <footer class="mt-2 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            {{ $block['author'] }}
                            @if($block['author'] !== '' && $block['role'] !== '')
                                <span aria-hidden="true"> · </span>
                            @endif
                            {{ $block['role'] }}
                        </footer>
                    @endif
                </blockquote>
                @break

            @case('buttons')
                <div class="content-block-buttons">
                    @if($block['title'] !== '')
                        <p class="mb-4 text-lg font-semibold text-slate-900">{{ $block['title'] }}</p>
                    @endif
                    <div class="flex flex-wrap gap-3">
                        @foreach($block['buttons'] as $button)
                            <a
                                href="{{ $button['url'] }}"
                                @class([
                                    'inline-flex items-center rounded-[0.625rem] px-5 py-2.5 text-sm font-semibold',
                                    'bg-brand-blue !text-white hover:bg-brand-blue-dark' => $button['style'] === 'primary',
                                    'border-2 border-brand-blue !text-brand-blue hover:bg-brand-blue hover:!text-white' => $button['style'] === 'secondary',
                                    'bg-slate-900 !text-white hover:bg-slate-700' => $button['style'] === 'dark',
                                ])
                                @if($button['new_tab']) target="_blank" rel="noopener noreferrer" @endif
                            >{{ $button['label'] }}</a>
                        @endforeach
                    </div>
                </div>
                @break

            @case('cta')
                <section @class([
                    'content-block-cta rounded-2xl px-6 py-10 sm:px-10',
                    'bg-brand-blue text-white' => $block['theme'] === 'navy',
                    'bg-brand-green text-white' => $block['theme'] === 'green',
                    'border border-slate-200 bg-slate-50 text-slate-900' => $block['theme'] === 'light',
                ])>
                    @if($block['heading'] !== '')
                        <h2 @if($block['heading_id']) id="{{ $block['heading_id'] }}" @endif @class([
                            'scroll-mt-24 text-2xl font-bold sm:text-3xl',
                            '!text-white' => $block['theme'] !== 'light',
                            '!text-brand-blue' => $block['theme'] === 'light',
                        ])>{{ $block['heading'] }}</h2>
                    @endif
                    @if($block['description'] !== '')
                        <p @class(['mt-3 max-w-2xl', 'text-blue-100' => $block['theme'] === 'navy', 'text-white/90' => $block['theme'] === 'green', 'text-slate-600' => $block['theme'] === 'light'])>{{ $block['description'] }}</p>
                    @endif
                    @if($block['label'] !== '' && $block['url'])
                        <a
                            href="{{ $block['url'] }}"
                            @class([
                                'mt-6 inline-flex items-center gap-2 rounded-[0.625rem] px-5 py-2.5 text-sm font-semibold',
                                'bg-white !text-brand-blue' => $block['theme'] !== 'light',
                                'bg-brand-blue !text-white' => $block['theme'] === 'light',
                            ])
                            @if($block['new_tab']) target="_blank" rel="noopener noreferrer" @endif
                        >
                            @if($block['icon'] === 'arrow')
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.69l-3.22-3.22a.75.75 0 1 1 1.06-1.06l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 1 1-1.06-1.06l3.22-3.22H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" /></svg>
                            @elseif($block['icon'] === 'check')
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0l-3.5-3.5a1 1 0 1 1 1.4-1.4L8.5 12.1l6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" /></svg>
                            @elseif($block['icon'] === 'sparkles')
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 2.5 11.2 7 15.5 8.2 11.2 9.4 10 13.8 8.8 9.4 4.5 8.2 8.8 7 10 2.5Zm5.2 8.2.6 2.2 2.2.6-2.2.6-.6 2.2-.6-2.2-2.2-.6 2.2-.6.6-2.2ZM5.2 12.2l.5 1.6 1.6.5-1.6.5-.5 1.6-.5-1.6-1.6-.5 1.6-.5.5-1.6Z" /></svg>
                            @elseif($block['icon'] === 'megaphone')
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3 8.5A1.5 1.5 0 0 1 4.5 7H6l7.2-2.7A1.5 1.5 0 0 1 15.2 5.7v8.6a1.5 1.5 0 0 1-2 1.4L6 13H4.5A1.5 1.5 0 0 1 3 11.5v-3Zm13.2-1.2 1.3-.5a1 1 0 0 1 1.3.9v4.6a1 1 0 0 1-1.3.9l-1.3-.5V7.3ZM6.5 13.6l1 .4v1.5a1.5 1.5 0 0 1-3 0v-1.1l2-.8Z" /></svg>
                            @endif
                            {{ $block['label'] }}
                        </a>
                    @endif
                </section>
                @break

            @case('embed')
                <figure>
                    @if($block['title'] !== '' && $block['kind'] !== 'link')
                        <p class="mb-3 text-lg font-semibold text-slate-900">{{ $block['title'] }}</p>
                    @endif
                    @if($block['kind'] === 'link')
                        <a href="{{ $block['url'] }}" class="font-semibold text-brand-blue hover:text-brand-green">{{ $block['title'] !== '' ? $block['title'] : $block['url'] }}</a>
                    @else
                        <iframe
                            src="{{ $block['src'] }}"
                            title="{{ $block['title'] !== '' ? $block['title'] : 'Embedded video' }}"
                            class="aspect-video w-full rounded-2xl"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                            allowfullscreen
                            referrerpolicy="strict-origin-when-cross-origin"
                        ></iframe>
                    @endif
                    @if($block['caption'] !== '')
                        <figcaption class="mt-2 text-sm text-slate-500">{{ $block['caption'] }}</figcaption>
                    @endif
                </figure>
                @break

            @case('code')
                <figure>
                    @if($block['filename'] !== '')
                        <figcaption class="mb-2 text-sm font-medium text-slate-500">{{ $block['filename'] }}</figcaption>
                    @endif
                    <pre class="overflow-x-auto rounded-xl bg-slate-900 p-4 text-sm text-slate-100"><code class="language-{{ $block['language'] }}">{{ $block['source'] }}</code></pre>
                </figure>
                @break

            @case('table')
                <figure>
                    @if($block['caption'] !== '')
                        <figcaption class="mb-2 text-sm font-medium text-slate-500">{{ $block['caption'] }}</figcaption>
                    @endif
                    <div class="overflow-x-auto overflow-hidden rounded-xl border border-slate-200">
                        <table class="w-full border-collapse text-left text-sm">
                            @if($block['headers'] !== [])
                                <thead>
                                    <tr>
                                        @foreach($block['headers'] as $header)
                                            <th class="bg-[#eef0fa] px-4 py-3 font-semibold text-brand-blue">{{ $header }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                            @endif
                            <tbody>
                                @foreach($block['rows'] as $row)
                                    <tr>
                                        @foreach($row as $cell)
                                            <td class="border-t border-slate-200 px-4 py-3 text-slate-700">{{ $cell }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </figure>
                @break

            @case('faq')
                <section>
                    @if($block['title'] !== '')
                        <h3 @if($block['title_id']) id="{{ $block['title_id'] }}" @endif class="scroll-mt-24">{{ $block['title'] }}</h3>
                    @endif
                    <div class="mt-4 space-y-3">
                        @foreach($block['items'] as $item)
                            <details class="rounded-xl border border-slate-200 px-4 py-3">
                                <summary class="cursor-pointer font-semibold text-slate-900">{{ $item['question'] }}</summary>
                                @if($item['answer_html'] !== '')
                                    <div class="prose mt-3 max-w-none">
                                        {!! $item['answer_html'] !!}
                                    </div>
                                @endif
                            </details>
                        @endforeach
                    </div>
                </section>
                @break

            @case('callout')
                <aside @class([
                    'rounded-xl border-l-4 px-5 py-4',
                    'border-sky-500 bg-sky-50' => $block['tone'] === 'info',
                    'border-emerald-500 bg-emerald-50' => $block['tone'] === 'success',
                    'border-amber-500 bg-amber-50' => $block['tone'] === 'warning',
                    'border-red-500 bg-red-50' => $block['tone'] === 'danger',
                ])>
                    @if($block['title'] !== '')
                        <p class="font-semibold text-slate-900">{{ $block['title'] }}</p>
                    @endif
                    @if($block['html'] !== '')
                        <div class="prose mt-2 max-w-none">
                            {!! $block['html'] !!}
                        </div>
                    @endif
                </aside>
                @break
        @endswitch
    @endforeach
</div>
