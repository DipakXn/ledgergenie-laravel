# {{ $siteName }}
@if($summary !== '')
> {{ $summary }}
@endif

Base URL: {{ $baseUrl }}

@if($contactEmail !== '' || $contactUrl !== '')
@if($contactEmail !== '')
Contact email: {{ $contactEmail }}@if($contactUrl !== '') — [Contact us]({{ $contactUrl }})@endif.
@elseif($contactUrl !== '')
[Contact us]({{ $contactUrl }}).
@endif

@endif
@if(count($primaryPages) > 0)
## Primary pages
@foreach ($primaryPages as $page)
- [{{ $page['title'] }}]({{ $page['loc'] }}): {{ $page['description'] }}
@endforeach

@endif
@if(count($publishedPages) > 0)
## Published pages
@foreach ($publishedPages as $page)
- [{{ $page['title'] }}]({{ $page['loc'] }}): {{ $page['description'] }}
@endforeach

@endif
@if(count($blogPosts) > 0 || $blogIndexUrl !== null)
## Blog
@if($blogIndexUrl !== null)
- [Blog]({{ $blogIndexUrl }}): Articles and updates
@endif
@foreach ($blogPosts as $post)
- [{{ $post['title'] }}]({{ $post['loc'] }}): {{ $post['description'] }}
@endforeach

@endif
@if(count($caseStudies) > 0 || ($caseStudiesIndexUrl ?? null) !== null)
## Case studies
@if(($caseStudiesIndexUrl ?? null) !== null)
- [Case studies]({{ $caseStudiesIndexUrl }}): Customer success stories
@endif
@foreach ($caseStudies as $caseStudy)
- [{{ $caseStudy['title'] }}]({{ $caseStudy['loc'] }}): {{ $caseStudy['description'] }}
@endforeach

@endif
## Site resources
- [Sitemap]({{ $sitemapUrl }}): XML URL list
- [Robots]({{ $robotsUrl }}): Crawler directives