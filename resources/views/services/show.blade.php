@php
    $serviceUrl = $service->url();

    // Built here, not inline in the slot: Blade would read the '@context' key as a directive.
    $serviceSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                '@id' => $serviceUrl.'#service',
                'name' => $service->title,
                'description' => $service->summary,
                'url' => $serviceUrl,
                'image' => asset('images/'.$service->imagePath()),
                'provider' => ['@id' => url('/').'#organization'],
                'areaServed' => $regions->map(fn ($region) => ['@type' => 'Country', 'name' => $region->name === 'DRC' ? 'Democratic Republic of the Congo' : $region->name])->all(),
                'hasOfferCatalog' => [
                    '@type' => 'OfferCatalog',
                    'name' => $service->title,
                    'itemListElement' => collect($service->includes)
                        ->map(fn ($item) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $item]])
                        ->all(),
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => collect([
                    ['Home', route('home')],
                    ['Services', route('services.index')],
                    [$service->title, $serviceUrl],
                ])->map(fn ($crumb, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb[0], 'item' => $crumb[1]])->all(),
            ],
        ],
    ];

    // Sections below the intro alternate grey and white; the sales band takes the opposite of the last one.
    $bands = ['bg-nexa-bone', 'bg-nexa-paper'];
    $band = 0;
@endphp

<x-marketing-layout
    :title="$service->title"
    :description="$service->summary"
    :image="$service->imagePath()"
>
    <x-slot:head>
        <script type="application/ld+json">{!! json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    </x-slot:head>

    <section class="bg-nexa-navy">
        <div class="site-container pt-28 sm:pt-32 pb-14">
            <nav aria-label="Breadcrumb" class="text-sm text-white/60">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <span class="mx-2 text-white/60">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-white transition">Services</a>
                <span class="mx-2 text-white/60">/</span>
                <span class="text-white/75" aria-current="page">{{ $service->title }}</span>
            </nav>
            <h1 class="mt-6 font-display font-medium text-4xl sm:text-5xl lg:text-6xl tracking-tightest text-white text-balance rise-in" style="--i: 0">{{ $service->title }}.</h1>
            <p class="mt-5 text-white/60 max-w-2xl leading-relaxed rise-in" style="--i: 1">{{ $service->summary }}</p>
        </div>
    </section>

    <!-- Scope: photo alongside the full list of what the service covers -->
    <section data-scroll-progress class="py-16 sm:py-24">
        <div class="site-container grid lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            <div class="lg:col-span-6">
                <div class="photo-reveal relative aspect-[4/3] overflow-hidden bg-nexa-mist">
                    <img src="{{ $service->imageUrl() }}" {!! \App\Support\Media::dimensions($service->imagePath()) !!} alt="{{ $service->alt }}" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high">
                </div>
            </div>

            <div class="scroll-rise lg:col-span-6">
                <h2 class="font-display font-medium text-3xl sm:text-4xl tracking-tight text-nexa-ink">What's included</h2>

                <dl class="mt-8 border-t border-nexa-line">
                    @foreach ($service->includes as $item)
                        <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-1 sm:gap-6 border-b border-nexa-line py-4">
                            <dt class="flex items-baseline gap-3 font-display font-medium text-nexa-ink">
                                <span class="h-0.5 w-2 shrink-0 -translate-y-[0.3em] bg-nexa-green" aria-hidden="true"></span>
                                {{ $item }}
                            </dt>
                            @if (isset($service->details[$item]))
                                <dd class="pl-5 sm:pl-0 text-sm text-nexa-ink/65 sm:text-right sm:max-w-[55%]">{{ $service->details[$item] }}</dd>
                            @endif
                        </div>
                    @endforeach
                </dl>

                <div class="mt-9 flex flex-wrap items-center gap-x-7 gap-y-4">
                    <x-btn :href="route('contact', ['service' => $service->title])" variant="navy">Ask about {{ $service->title }}</x-btn>
                    @if ($service->productsUrl())
                        <a href="{{ $service->productsUrl() }}" class="text-sm font-semibold text-nexa-ink border-b border-nexa-ink/30 hover:border-nexa-ink pb-0.5 transition">Browse related products</a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($products->isNotEmpty())
        <section class="{{ $bands[$band++ % 2] }} py-16 sm:py-20">
            <div class="site-container">
                <div class="flex items-end justify-between gap-4">
                    <h2 class="font-display font-medium text-2xl sm:text-3xl tracking-tight text-nexa-ink">From the catalogue</h2>
                    <a href="{{ $service->productsUrl() }}" class="shrink-0 text-sm font-semibold text-nexa-ink border-b border-nexa-ink/30 hover:border-nexa-ink pb-0.5 transition">View all</a>
                </div>
                <div class="mt-8 grid gap-4 lg:gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Countries: every service line runs in every country -->
    <section class="{{ $bands[$band++ % 2] }} py-16 sm:py-20">
        <div class="site-container">
            <h2 class="font-display font-medium text-2xl sm:text-3xl tracking-tight text-nexa-ink">Where we deliver</h2>
            <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 border-t border-nexa-line">
                @foreach ($regions as $region)
                    <a href="{{ route('regions.show', $region->slug) }}" class="group flex items-baseline justify-between gap-4 border-b lg:border-b-0 lg:border-r last:border-r-0 border-nexa-line py-6 lg:px-6 lg:first:pl-0">
                        <span>
                            <span class="block font-display font-medium text-xl text-nexa-ink group-hover:text-nexa-green transition-colors">{{ $region->name }}</span>
                            <span class="mt-1 block text-sm text-nexa-ink/65">{{ $region->presence }}{{ $region->city ? ', '.$region->city : '' }}</span>
                        </span>
                        <span class="text-nexa-ink/65 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- The other five service lines -->
    <section class="{{ $bands[$band++ % 2] }} py-16 sm:py-24">
        <div class="site-container grid lg:grid-cols-12 gap-10 lg:gap-16">
            <div class="lg:col-span-4 scroll-rise">
                <h2 class="font-display font-medium text-3xl sm:text-4xl tracking-tight text-nexa-ink">Other services</h2>
                <p class="mt-4 text-nexa-ink/65 leading-relaxed">Most sites use more than one. We can quote them together.</p>
            </div>

            <ul class="lg:col-span-8 border-t border-nexa-line">
                @foreach ($others as $other)
                    <li>
                        <a href="{{ $other->url() }}" class="group flex items-baseline justify-between gap-6 border-b border-nexa-line py-5">
                            <span>
                                <span class="block font-display font-medium text-lg text-nexa-ink group-hover:text-nexa-green transition-colors">{{ $other->title }}</span>
                                <span class="mt-1 block text-sm text-nexa-ink/65">{{ implode(', ', array_slice($other->includes, 0, 4)) }}</span>
                            </span>
                            <span class="shrink-0 text-nexa-ink/65 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <x-sales-cta
        tone="light"
        :light-bg="$bands[$band % 2]"
        :heading="'Need '.$service->title.' on your site?'"
        copy="Tell us where the site is and what you need. Our sales team will come back with pricing and delivery times."
    />
</x-marketing-layout>
