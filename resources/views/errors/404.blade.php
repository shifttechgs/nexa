@php
    use App\Models\Post;
    use App\Models\Product;
    use App\Models\Region;
    use App\Models\Service;
    use Illuminate\Support\Str;

    $path = '/'.ltrim(request()->path(), '/');

    // Most dead links are a mistyped or renamed slug. Compare the last part of the address
    // with every real page and offer the closest one, if it is close enough to be a fair guess.
    $pages = collect([
        ['slug' => 'contact', 'label' => 'Contact and quotes', 'kind' => 'Page', 'url' => route('contact')],
        ['slug' => 'services', 'label' => 'Services', 'kind' => 'Page', 'url' => route('services.index')],
        ['slug' => 'products', 'label' => 'Product catalogue', 'kind' => 'Page', 'url' => route('products.index')],
        ['slug' => 'articles', 'label' => 'Articles', 'kind' => 'Page', 'url' => route('posts.index')],
    ])
        ->merge(Product::all()->map(fn ($p) => ['slug' => $p->slug, 'label' => $p->name, 'kind' => 'Product', 'url' => route('products.show', $p)]))
        ->merge(Region::all()->map(fn ($r) => ['slug' => $r->slug, 'label' => $r->name, 'kind' => 'Region', 'url' => route('regions.show', $r->slug)]))
        ->merge(Post::all()->map(fn ($p) => ['slug' => $p->slug, 'label' => $p->title, 'kind' => 'Article', 'url' => route('posts.show', $p)]))
        ->merge(Service::all()->map(fn ($s) => ['slug' => $s->slug, 'label' => $s->title, 'kind' => 'Service', 'url' => route('services.index').'#'.$s->slug]));

    $wanted = Str::slug(Str::afterLast(trim($path, '/'), '/'));
    $suggestion = null;
    if (strlen($wanted) >= 3) {
        $suggestion = $pages
            ->map(function ($page) use ($wanted) {
                $slug = $page['slug'];
                $w = substr($wanted, 0, 255);
                $whole = levenshtein($w, substr($slug, 0, 255)) / max(strlen($slug), strlen($w));
                // A misspelt start of a longer slug ("hydrolic-hoses" for "hydraulic-hoses-fittings").
                $start = levenshtein($w, substr($slug, 0, strlen($w))) / strlen($w);
                // A typed fragment of a longer slug ("cone-liners" in "cone-crusher-liners") counts as close too.
                $contains = str_contains($slug, $w) || collect(explode('-', $w))->filter(fn ($part) => strlen($part) > 2)->every(fn ($part) => str_contains($slug, $part));

                return $page + ['score' => $contains ? 0 : min($whole, $start + 0.05)];
            })
            ->sortBy('score')
            ->first(fn ($page) => $page['score'] <= 0.4);
    }

    $products = Product::all();
    $categories = $products->countBy('category');
    $regions = Region::all();
    $whatsapp = config('services.whatsapp.number');
@endphp

<x-marketing-layout
    :title="'Page not found'"
    :description="'This page could not be found. Browse mining supplies, services and regions from Nexa Mining and Engineering Services.'"
>
    <x-slot:head>
        <meta name="robots" content="noindex, follow">
    </x-slot:head>

    <section
        class="relative overflow-hidden bg-nexa-navy-dark text-white"
        x-data
        @mousemove="$refs.mark.style.setProperty('--px', ($event.clientX / innerWidth - 0.5).toFixed(3)); $refs.mark.style.setProperty('--py', ($event.clientY / innerHeight - 0.5).toFixed(3))"
    >
        <x-contours class="concept-contours absolute inset-0 h-full w-full text-white/[0.06]" />
        <div class="pointer-events-none absolute -right-[0.04em] -bottom-[0.1em] text-[clamp(12rem,30vw,36rem)] max-lg:text-[58vw] max-lg:-bottom-[0.08em]" aria-hidden="true">
            <p x-ref="mark" class="nf-mark">@foreach (['4', '0', '4'] as $i => $digit)<span @class(['nf-digit', 'nf-digit--zero' => $digit === '0']) style="--i: {{ $i }}">{{ $digit }}</span>@endforeach</p>
        </div>
        <div class="relative site-container pt-32 sm:pt-40 pb-[44vw] lg:pb-28 lg:min-h-[78svh] lg:flex lg:flex-col lg:justify-center">
            <p class="text-sm text-white/60 rise-in" style="--i: 0">
                <span class="text-nexa-copper">404</span>
                <span class="mx-2 text-white/60">/</span>
                <span class="break-all">{{ Str::limit($path, 80) }}</span>
            </p>

            <h1 class="mt-6 max-w-4xl font-display font-medium text-[clamp(2.5rem,6vw,6rem)] leading-[1.02] tracking-tightest text-balance rise-in" style="--i: 1">
                This page didn&rsquo;t make it to site.
            </h1>

            <p class="mt-7 max-w-xl text-lg text-white/65 leading-relaxed rise-in" style="--i: 2">
                The link may be old or mistyped. Everything we supply is still here.
            </p>

            @if ($suggestion)
                <a href="{{ $suggestion['url'] }}" class="group mt-10 max-w-xl flex items-center justify-between gap-6 border border-white/15 bg-nexa-navy-dark/70 backdrop-blur-sm px-6 py-5 hover:border-white/40 hover:bg-white/[0.07] transition-colors rise-in" style="--i: 3">
                    <span>
                        <span class="block text-sm text-white/60">Were you looking for this {{ strtolower($suggestion['kind']) }}?</span>
                        <span class="mt-1 block font-display font-medium text-xl text-white">{{ $suggestion['label'] }}</span>
                    </span>
                    <span class="text-2xl text-nexa-copper transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                </a>
            @endif

            <div class="mt-10 flex flex-wrap items-center gap-4 rise-in" style="--i: 4">
                <x-btn :href="route('products.index')" variant="primary-on-dark">Browse products</x-btn>
                <x-btn :href="route('home')" variant="outline-light" :arrow="false">Back to the home page</x-btn>
            </div>
        </div>
    </section>

    <section class="bg-nexa-paper">
        <div class="site-container py-16 sm:py-24">
            <h2 class="font-display font-medium text-2xl sm:text-3xl tracking-tightest text-nexa-ink">Where to next</h2>

            <div class="mt-10 grid gap-px bg-nexa-line border border-nexa-line sm:grid-cols-2 lg:grid-cols-4">
                <div class="bg-nexa-paper p-7 flex flex-col">
                    <a href="{{ route('products.index') }}" class="group">
                        <h3 class="font-display font-medium text-xl text-nexa-ink group-hover:text-nexa-green transition-colors">Products</h3>
                        <p class="mt-2 text-sm text-nexa-ink/65">{{ $products->count() }} products in {{ $categories->count() }} categories.</p>
                    </a>
                    <ul class="mt-6 space-y-2.5 text-sm">
                        @foreach ($categories->keys() as $category)
                            <li><a href="{{ route('products.index', ['category' => $category]) }}" class="text-nexa-ink/75 hover:text-nexa-green transition-colors">{{ $category }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-nexa-paper p-7 flex flex-col">
                    <a href="{{ route('services.index') }}" class="group">
                        <h3 class="font-display font-medium text-xl text-nexa-ink group-hover:text-nexa-green transition-colors">Services</h3>
                        <p class="mt-2 text-sm text-nexa-ink/65">Supply, logistics, fuel and on-site training.</p>
                    </a>
                    <ul class="mt-6 space-y-2.5 text-sm">
                        @foreach (Service::all() as $service)
                            <li><a href="{{ route('services.index') }}#{{ $service->slug }}" class="text-nexa-ink/75 hover:text-nexa-green transition-colors">{{ $service->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-nexa-paper p-7 flex flex-col">
                    <h3 class="font-display font-medium text-xl text-nexa-ink">Regions</h3>
                    <p class="mt-2 text-sm text-nexa-ink/65">Where we supply and where our offices are.</p>
                    <ul class="mt-6 space-y-2.5 text-sm">
                        @foreach ($regions as $region)
                            <li class="flex items-baseline justify-between gap-3">
                                <a href="{{ route('regions.show', $region->slug) }}" class="text-nexa-ink/75 hover:text-nexa-green transition-colors">{{ $region->name }}</a>
                                @if ($region->city)
                                    <span class="text-xs text-nexa-ink/65">{{ $region->city }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-nexa-navy text-white p-7 flex flex-col">
                    <h3 class="font-display font-medium text-xl">Ask us directly</h3>
                    <p class="mt-2 text-sm text-white/60">Tell us what you were looking for and we&rsquo;ll point you to it.</p>
                    <ul class="mt-6 space-y-2.5 text-sm">
                        <li><a href="mailto:info@nexaminingservices.com" class="text-white/85 hover:text-white underline decoration-white/25 underline-offset-4 hover:decoration-white transition-colors">info@nexaminingservices.com</a></li>
                        @if ($whatsapp)
                            <li><a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="text-white/85 hover:text-white underline decoration-white/25 underline-offset-4 hover:decoration-white transition-colors">WhatsApp +{{ preg_replace('/^(\d{2})(\d{2})(\d{3})(\d+)$/', '$1 $2 $3 $4', $whatsapp) }}</a></li>
                        @endif
                    </ul>
                    <div class="mt-auto pt-8">
                        <x-btn :href="route('contact')" variant="primary-on-dark" size="sm">Request a quote</x-btn>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-marketing-layout>
