@php
    $brand = 'Pioneer Disability Services';
    $number = request()->routeIs('webhome', 'category.show', 'tag.show')
        ? Illuminate\Pagination\Paginator::resolveCurrentPage() : 1;
    $suffix = $number > 1 ? " – Page $number" : '';
    $canonical = 'https://pioneerau.com'.route(request()->route()->getName(), request()->route()->parameters(), false)
        . ($number > 1 ? "?page=$number" : '');
    $heading = $title.$suffix.' | '.$brand;
    $summary = Str::of(html_entity_decode(strip_tags(str_replace('<', ' <', $description ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'))
        ->squish()->limit(155);
    $summary = ($summary->isEmpty() ? "Explore $title at $brand." : (string) $summary).$suffix;
@endphp
<title>{{ $heading }}</title>
<meta name="description" content="{{ $summary }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:locale" content="en_AU">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $brand }}">
<meta property="og:title" content="{{ $heading }}">
<meta property="og:description" content="{{ $summary }}">
<meta property="og:url" content="{{ $canonical }}">
@if(request()->routeIs('webhome') && $number === 1)
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Pioneer Disability Services",
    "legalName": "Pioneer Disability Services Pty Ltd",
    "url": "https://pioneerau.com/",
    "email": "enquiries@pioneerau.com",
    "address": {
        "@type": "PostalAddress",
        "postOfficeBoxNumber": "3283",
        "addressLocality": "Weston Creek",
        "addressRegion": "ACT",
        "postalCode": "2611",
        "addressCountry": "AU"
    }
}
</script>
@endif
