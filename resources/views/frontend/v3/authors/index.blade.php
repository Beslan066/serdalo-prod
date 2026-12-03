@extends('frontend/v3/layouts/default')

@if($author)
@section('head')
    @parent
    @php
        $profileSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            'mainEntity' => [
                '@type' => 'Person',
                'name' => $author->title,
                'description' => strip_tags($author->description ?? 'Журналист газеты «Сердало»'),
                'image' => $author->file->full_preview_path ?? asset('frontend/img/logo.png'),
                'url' => route('authors-index', $author->id),
                'worksFor' => [
                    '@type' => 'Organization',
                    'name' => 'Газета «Сердало»',
                    'url' => url('/'),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($profileSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
@endsection
@endif

@section('content')
<div class="">
    {{--
    @include('frontend.v3.partials.page_title', [
        'title' => $title,
    ])
    --}}
    @if($author)
        <div class="flex gap-5 items-center mb-5">
            @if($author->file)
                <div class="w-36 h-36">
                    <img class="w-full h-full rounded-full object-cover" src="{{ $author->file->full_preview_path }}" alt="">
                </div>
            @endif
            <div class="">
                <h1 class="text-4xl font-bold color-7">{{ $author->title }}</h1>
                @if($author->description)
                    <span class="font-semibold">{!! $author->description !!}</span>
                @endif
            </div>
        </div>
    @endif
    <div class="mb-5">
        <button class="cm-button active">
            {{ __('Статьи') }}
        </button>
        <button class="cm-button">
            <a href="{{route('author-news', $author->id)}}">{{ __('Новости') }}</a>
        </button>
    </div>
    <div class="grid grid-cols-12 gap-5">
        @foreach($materials as $material)
            @include('frontend.v3.partials.list_item', [
                'item' => $material,
                'link' => route('material-single', $material->slug),
                'item_title' => $material->subtitle_short,
                'item_subtitle' => $material->title_short,
            ])
        @endforeach
    </div>
    @include('frontend.v3.partials.pagination_container', [
        'models' => $materials,
    ])
</div>

<div class="py-5">
    @include('frontend.v3.partials.subscribe_lead_2')
</div>

@endsection
