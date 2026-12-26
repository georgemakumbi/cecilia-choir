<section class="page-intro">
    <div class="container">
        <span class="eyebrow">{{ $eyebrow ?? 'St. Cecilia Choir' }}</span>
        <h1>{{ $heading }}</h1>
        @if (! empty($summary))<p>{{ $summary }}</p>@endif
    </div>
</section>
