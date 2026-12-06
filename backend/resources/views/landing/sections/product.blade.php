{{--
    Products: the shop's catalogue, shown to everyone before they sign in.

    ICTU asked for this (2026-11-29), so a visitor knows what the FabLab
    makes before creating an account. LandingController loads the products
    through the same filter as the signed-in shop (Product::forSale).

    A visitor sees whether a product is available, never how many are left.
    Customize and Order lead into customer pages, so a guest goes through
    Google sign-in first and comes back to that product afterwards.

    The most ordered come first. With five products or more the grid opens on
    three of them ($leading, from LandingController) and a fourth card, Show
    more, which brings out the rest in place. A category chip shows every
    product in that category.
--}}
<style>
    #product {
        background: radial-gradient(circle at top left, #0e2e45 0%, #05111a 60%);
        position: relative;
    }

    /* Category chips, filtering the grid in the browser */
    .catalog-chip {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: rgba(255, 255, 255, 0.8);
        border-radius: 999px;
        padding: 0.4rem 1rem;
        font-size: 0.85rem;
        font-weight: 500;
        transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .catalog-chip:hover {
        border-color: rgba(255, 197, 8, 0.5);
        color: #fff;
    }

    .catalog-chip.active {
        background: #ffc508;
        border-color: #ffc508;
        color: #0e2e45;
        font-weight: 700;
    }

    .catalog-chip-count {
        margin-left: 0.1rem;
        font-size: 0.75rem;
        opacity: 0.65;
    }

    /* Product cards */
    .catalog-card {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1rem;
        overflow: hidden;
        transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
    }

    .catalog-card:hover {
        transform: translateY(-4px);
        border-color: rgba(255, 197, 8, 0.35);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
    }

    .catalog-media {
        position: relative;
        aspect-ratio: 4 / 3;
        background: #f4f6f8;
    }

    .catalog-media > img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* No photo yet: the FabLab mark, faint, on navy. */
    .catalog-media-empty {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0e2e45 0%, #12405f 100%);
    }

    .catalog-media-empty img {
        width: 34%;
        height: auto;
        opacity: 0.35;
    }

    .catalog-badge {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: #ffc508;
        color: #0e2e45;
        border-radius: 999px;
        padding: 0.3rem 0.65rem;
        font-size: 0.72rem;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }

    .catalog-body {
        padding: 1rem 1rem 1.1rem;
    }

    .catalog-category {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: rgba(255, 255, 255, 0.5);
        margin-bottom: 0.25rem;
    }

    /* Two lines at most, and always two lines tall so the prices line up. */
    .catalog-name {
        font-size: 1rem;
        font-weight: 600;
        color: #fff;
        line-height: 1.35;
        min-height: 2.7em;
        margin-bottom: 0.6rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .catalog-options {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.4rem 0.9rem;
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 0.75rem;
    }

    .catalog-swatches {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .catalog-swatch {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.4);
        display: inline-block;
    }

    .catalog-foot {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding-top: 0.85rem;
    }

    .catalog-price-label {
        font-size: 0.72rem;
        color: rgba(255, 255, 255, 0.5);
    }

    .catalog-price {
        font-size: 1.15rem;
        font-weight: 700;
        color: #ffc508;
        white-space: nowrap;
    }

    .catalog-stock {
        flex-shrink: 0;
        border-radius: 999px;
        padding: 0.2rem 0.6rem;
        font-size: 0.72rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .catalog-stock.is-in {
        background: rgba(25, 135, 84, 0.18);
        border: 1px solid rgba(111, 221, 155, 0.35);
        color: #6fdd9b;
    }

    .catalog-stock.is-out {
        background: rgba(220, 53, 69, 0.18);
        border: 1px solid rgba(255, 128, 140, 0.35);
        color: #ff8f9b;
    }

    .catalog-actions .btn {
        flex: 1 1 0;
        white-space: nowrap;
        font-size: 0.82rem;
        padding: 0.45rem 0.5rem;
    }

    .catalog-btn-ghost {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    .catalog-btn-ghost:hover {
        background: rgba(255, 255, 255, 0.14);
        border-color: rgba(255, 255, 255, 0.35);
        color: #fff;
    }

    .catalog-btn-ghost.disabled {
        color: rgba(255, 255, 255, 0.45);
        border-color: rgba(255, 255, 255, 0.12);
    }

    /* The fourth card, Show more: brings out the products held back. */
    .catalog-more {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.85rem;
        padding: 1.5rem 1rem;
        background: linear-gradient(160deg, rgba(255, 197, 8, 0.12) 0%, rgba(255, 255, 255, 0.04) 65%);
        border: 1px dashed rgba(255, 197, 8, 0.5);
        border-radius: 1rem;
        color: #fff;
        text-align: center;
        transition: transform 0.25s ease, border-color 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
    }

    .catalog-more:hover,
    .catalog-more:focus-visible {
        transform: translateY(-4px);
        border-color: #ffc508;
        background: linear-gradient(160deg, rgba(255, 197, 8, 0.2) 0%, rgba(255, 255, 255, 0.06) 65%);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
    }

    .catalog-more:focus-visible {
        outline: 2px solid #ffc508;
        outline-offset: 3px;
    }

    /* A peek at what's behind it: the next products' photos, overlapping. */
    .catalog-more-thumbs {
        display: flex;
    }

    .catalog-more-thumbs img,
    .catalog-more-icon {
        width: 3.25rem;
        height: 3.25rem;
        border-radius: 50%;
        border: 2px solid #0e2e45;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    .catalog-more-thumbs img {
        object-fit: cover;
        background: #f4f6f8;
    }

    .catalog-more-thumbs img + img {
        margin-left: -0.9rem;
    }

    /* No photos to peek at: a grid mark instead. */
    .catalog-more-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffc508;
        color: #0e2e45;
        font-size: 1.35rem;
    }

    .catalog-more-text {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }

    .catalog-more-title {
        font-size: 1.05rem;
        font-weight: 700;
    }

    .catalog-more-sub {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.6);
    }

    .catalog-more-chevron {
        color: #ffc508;
        font-size: 1.1rem;
    }

    /* Tablets hold three cards a row, so Show more is a bar under them. */
    @media (min-width: 768px) and (max-width: 1199.98px) {
        .catalog-more {
            flex-direction: row;
            gap: 1.25rem;
            padding: 1rem 1.5rem;
        }

        .catalog-more-text {
            text-align: left;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .catalog-card,
        .catalog-card:hover,
        .catalog-more,
        .catalog-more:hover,
        .catalog-more:focus-visible {
            transition: none;
            transform: none;
        }
    }

    /* Phones: two narrow columns, so stack what sat side by side. */
    @media (max-width: 575.98px) {
        .catalog-body {
            padding: 0.7rem 0.7rem 0.8rem;
        }

        /* A narrow column wraps sooner, so a long name gets a third line. */
        .catalog-name {
            font-size: 0.85rem;
            -webkit-line-clamp: 3;
        }

        .catalog-badge {
            top: 0.5rem;
            right: 0.5rem;
            font-size: 0.62rem;
            padding: 0.2rem 0.5rem;
        }

        .catalog-price-row {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .catalog-price {
            font-size: 1rem;
        }

        .catalog-actions {
            flex-direction: column;
        }

        .catalog-chip {
            padding: 0.3rem 0.8rem;
            font-size: 0.78rem;
        }

        .catalog-more {
            gap: 0.6rem;
            padding: 1rem 0.6rem;
        }

        .catalog-more-thumbs img,
        .catalog-more-icon {
            width: 2.5rem;
            height: 2.5rem;
        }

        .catalog-more-title {
            font-size: 0.9rem;
        }
    }
</style>

<section id="product" class="py-5 position-relative overflow-hidden">
    <!-- Top Fade for Seamless Transition -->
    <div class="position-absolute top-0 start-0 w-100"
        style="height: 150px; background: linear-gradient(to top, transparent 0%, #05111a 100%); z-index: 1; pointer-events: none;">
    </div>

    <!-- Ambient Background -->
    <div class="position-absolute top-50 start-0 translate-middle rounded-circle"
        style="width: 600px; height: 600px; background: rgba(14, 46, 69, 0.4); filter: blur(100px); z-index: 0;">
    </div>

    <div class="container py-5 position-relative z-2">
        <div class="text-center mb-4 mb-lg-5">
            <span class="badge bg-white bg-opacity-10 backdrop-blur text-white px-3 py-2 rounded-pill border border-white border-opacity-25">
                <i class="bi text-accent bi-grid-fill me-2"></i> Product Catalog
            </span>

            <h2 class="display-4 fw-bold mt-2 text-white mb-3">
                Made at the <span class="text-gradient-gold">FabLab</span>
            </h2>

            <p class="text-white-50 lead mb-0 mx-auto" style="max-width: 640px; font-weight: 300;">
                The most ordered come first. Browse freely, then sign in with Google to order or customize.
            </p>
        </div>

        @if ($products->isEmpty())
            <div class="text-center text-white-50 py-5">
                <i class="bi bi-box-seam display-4 d-block mb-3 opacity-50"></i>
                New products are on the way. Check back soon.
            </div>
        @else
            @if ($categories->count() > 1)
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4" role="group" aria-label="Filter products by category">
                    <button type="button" class="catalog-chip active" data-category="all" aria-pressed="true">
                        All <span class="catalog-chip-count">{{ $products->count() }}</span>
                    </button>
                    @foreach ($categories as $category)
                        <button type="button" class="catalog-chip" data-category="{{ $category }}" aria-pressed="false">
                            {{ $category }} <span class="catalog-chip-count">{{ $products->filter(fn ($product) => $product->category?->name === $category)->count() }}</span>
                        </button>
                    @endforeach
                </div>
            @endif

            @php
                // Held back behind Show more until it is pressed, or a
                // category is picked.
                $held = $products->count() - $leading;
            @endphp
            <div class="row g-3 g-md-4" id="catalogGrid">
                @foreach ($products as $product)
                    @php
                        $extra = $loop->index >= $leading;
                        $inStock = $product->stock > 0;
                        $customizable = (bool) $product->is_customizable;
                        // A colour's hex goes into a style attribute, so only a
                        // real hex colour is let through.
                        $swatches = $product->colors->filter(fn ($color) => preg_match('/^#[0-9a-f]{3,8}$/i', (string) $color->hex_code));
                    @endphp
                    <div class="col-6 col-md-4 col-xl-3 catalog-item{{ $extra ? ' catalog-extra' : '' }}"
                        data-category="{{ $product->category->name ?? '' }}" @if ($extra) hidden @endif>
                        <article class="catalog-card h-100 d-flex flex-column">
                            <div class="catalog-media">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    <div class="catalog-media-empty">
                                        <img src="{{ asset('img/FABLAB-LOGO.png') }}" alt="" aria-hidden="true" loading="lazy">
                                    </div>
                                @endif

                                @if ($customizable)
                                    <span class="catalog-badge"><i class="bi bi-palette-fill me-1"></i>Customizable</span>
                                @endif
                            </div>

                            <div class="catalog-body d-flex flex-column flex-grow-1">
                                <div class="catalog-category">{{ $product->category->name ?? 'Uncategorized' }}</div>
                                <h3 class="catalog-name" title="{{ $product->name }}">{{ $product->name }}</h3>

                                @if ($product->has_sizes || $swatches->isNotEmpty())
                                    <div class="catalog-options">
                                        @if ($product->has_sizes)
                                            <span>Sizes {{ $sizeRange }}</span>
                                        @endif
                                        @if ($swatches->isNotEmpty())
                                            <span class="catalog-swatches" title="{{ $swatches->pluck('name')->join(', ') }}">
                                                @foreach ($swatches->take(5) as $color)
                                                    <span class="catalog-swatch" style="background: {{ $color->hex_code }};"></span>
                                                @endforeach
                                                @if ($swatches->count() > 5)
                                                    <span>+{{ $swatches->count() - 5 }}</span>
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div class="catalog-foot mt-auto">
                                    <div class="catalog-price-row d-flex justify-content-between align-items-end gap-2 mb-3">
                                        <div class="min-w-0">
                                            {{-- Bigger garments cost more, so a sized product quotes its smallest, as the shop does. --}}
                                            @if ($product->priceVariesBySize())
                                                <div class="catalog-price-label">Sizes from</div>
                                                <div class="catalog-price">₱{{ number_format(min($product->pricesBySize()), 2) }}</div>
                                            @else
                                                <div class="catalog-price-label">Price per {{ $product->unit }}</div>
                                                <div class="catalog-price">₱{{ number_format($product->price, 2) }}</div>
                                            @endif
                                        </div>
                                        <span class="catalog-stock {{ $inStock ? 'is-in' : 'is-out' }}">{{ $inStock ? 'Available' : 'Out of stock' }}</span>
                                    </div>

                                    {{-- Customer pages: a guest is asked to sign in, then brought back here. --}}
                                    <div class="catalog-actions d-flex gap-2">
                                        @if ($customizable)
                                            <a href="{{ route('customer.customize.index', ['product_id' => $product->product_id]) }}"
                                                class="btn btn-accent rounded-pill fw-bold">
                                                <i class="bi bi-magic me-1"></i>Customize
                                            </a>
                                        @endif
                                        @if ($inStock)
                                            <a href="{{ route('customer.shop', ['product' => $product->product_id]) }}"
                                                class="btn catalog-btn-ghost rounded-pill fw-semibold">
                                                <i class="bi bi-bag me-1"></i>Order
                                            </a>
                                        @else
                                            <span class="btn catalog-btn-ghost rounded-pill fw-semibold disabled" aria-disabled="true">
                                                <i class="bi bi-bag me-1"></i>Order
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    </div>

                    @if ($held > 0 && $loop->index === $leading - 1)
                        @php
                            // Up to three photos of what it holds back.
                            $peek = $products->slice($leading)->filter(fn ($next) => $next->image_url)->take(3);
                        @endphp
                        {{-- A full-width bar on tablets, where a row holds three. --}}
                        <div class="col-6 col-md-12 col-xl-3" id="catalogMoreCell">
                            <button type="button" class="catalog-more h-100 w-100" id="catalogMore"
                                aria-controls="catalogGrid" aria-expanded="false">
                                @if ($peek->isNotEmpty())
                                    <span class="catalog-more-thumbs" aria-hidden="true">
                                        @foreach ($peek as $next)
                                            <img src="{{ $next->image_url }}" alt="" loading="lazy">
                                        @endforeach
                                    </span>
                                @else
                                    <span class="catalog-more-icon" aria-hidden="true"><i class="bi bi-grid-fill"></i></span>
                                @endif
                                <span class="catalog-more-text">
                                    <span class="catalog-more-title">Show more</span>
                                    <span class="catalog-more-sub">{{ $held }} more products</span>
                                </span>
                                <i class="bi bi-chevron-down catalog-more-chevron" aria-hidden="true"></i>
                            </button>
                        </div>
                    @endif
                @endforeach
            </div>

            <p class="text-center text-white-50 small mt-4 mb-0 mx-auto" style="max-width: 720px;">
                <i class="bi bi-info-circle me-1"></i>
                Prices are for the plain item. A design adds to it, and the FabLab confirms the final price when it
                approves your order.
                @guest
                    Ordering and customizing need a Google sign-in.
                @endguest
            </p>
        @endif
    </div>

    <!-- Bottom Fade for Seamless Transition -->
    <div class="position-absolute bottom-0 start-0 w-100"
        style="height: 150px; background: linear-gradient(to bottom, transparent 0%, #05111a 100%); z-index: 1; pointer-events: none;">
    </div>
</section>

<script>
    // The category chips and Show more. "All" shows the leading cards and
    // Show more until it is pressed, then every card. A category shows every
    // card in it.
    (function () {
        const grid = document.getElementById('catalogGrid');

        if (!grid) {
            return;
        }

        const chips = document.querySelectorAll('#product .catalog-chip');
        const items = grid.querySelectorAll('.catalog-item');
        const moreCell = document.getElementById('catalogMoreCell');
        const more = document.getElementById('catalogMore');
        let pick = 'all';
        let expanded = !more;

        function show() {
            const teaser = pick === 'all' && !expanded;

            items.forEach((item) => {
                item.hidden = teaser
                    ? item.classList.contains('catalog-extra')
                    : pick !== 'all' && item.dataset.category !== pick;
            });

            if (moreCell) {
                moreCell.hidden = !teaser;
            }
        }

        chips.forEach((chip) => chip.addEventListener('click', () => {
            pick = chip.dataset.category;

            chips.forEach((other) => {
                other.classList.toggle('active', other === chip);
                other.setAttribute('aria-pressed', other === chip ? 'true' : 'false');
            });

            show();
        }));

        if (more) {
            more.addEventListener('click', () => {
                expanded = true;
                more.setAttribute('aria-expanded', 'true');
                show();

                // The button has gone, so keyboard focus moves on to the
                // first card it brought out.
                const first = grid.querySelector('.catalog-extra .catalog-card');

                if (first) {
                    first.setAttribute('tabindex', '-1');
                    first.focus({ preventScroll: true });
                }
            });
        }
    })();
</script>
