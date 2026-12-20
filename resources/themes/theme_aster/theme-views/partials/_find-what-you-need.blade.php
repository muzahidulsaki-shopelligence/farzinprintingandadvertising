@php
    use App\Utils\Helpers;
    use App\Utils\ProductManager;

    $categoryBanners = \App\Models\Banner::where('banner_type', 'Category Banner')
                        ->where('published', 1)
                        ->get();
@endphp

<section>
    <div class="container">
        <div class="w-100">
            <div class="card">
                <div class="p-3 p-sm-4">
                    <div class="d-flex flex-column flex-md-row align-items-center justify-content-center justify-content-md-between gap-2 position-relative mb-3 mb-sm-4">
                        <div class="d-none d-md-block" style="flex: 1 1 0;"></div>

                        <h2 class="text-center mb-0">
                            <span class="text-primary">Plan Your Event.</span> Make It Memorable.
                        </h2>

                        <div class="text-center text-md-end" style="flex: 1 1 0;">
                            <a href="{{ route('products', ['data_from' => 'latest']) }}" class="text-primary text-decoration-none fw-semibold">
                                {{ translate('view_All') }} &gt;
                            </a>
                        </div>
                    </div>

                    @if(count($categoryBanners) > 0)
                        <div class="position-relative mb-4">
                            <div class="swiper" data-swiper-loop="true" data-swiper-margin="10" data-swiper-autoplay="true" data-swiper-breakpoints='{"0": {"slidesPerView": "1"}, "576": {"slidesPerView": "2"}, "992": {"slidesPerView": "3"}, "1200": {"slidesPerView": "3"}}'>
                                <div class="swiper-wrapper">
                                    @foreach($categoryBanners as $banner)
                                        <div class="swiper-slide">
                                            <a href="{{ $banner->url }}" target="_blank" class="d-block w-100">
                                                <img src="{{ getStorageImages(path: $banner->photo_full_url, type: 'banner') }}"
                                                     alt="Banner"
                                                     class="w-100"
                                                     style="height: auto; object-fit: cover; border-radius: 8px;">
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="swiper-container">
                        <div class="position-relative d-md-none">
                            <div class="swiper" data-swiper-loop="true" data-swiper-margin="16"
                                 data-swiper-pagination-el="null" data-swiper-navigation-next=".top-rated-nav-next"
                                 data-swiper-navigation-prev=".top-rated-nav-prev"
                                 data-swiper-breakpoints='{"0": {"slidesPerView": "1"}, "340": {"slidesPerView": "1"}, "992": {"slidesPerView": "2"}, "1200": {"slidesPerView": "3"}, "1400": {"slidesPerView": "3"}}'>
                                <div class="swiper-wrapper">
                                    @foreach($latestProductsList->filter(fn($product) => strtolower(optional($product->category)->name) === 'find what you need') as $key => $product)
                                        <div class="swiper-slide digitong align-items-start">
                                            @include('theme-views.partials._find-your-need', ['product' => $product])
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="position-relative d-none d-md-block">
                            <div class="swiper" data-swiper-loop="true" data-swiper-margin="16"
                                 data-swiper-pagination-el="null" data-swiper-navigation-next=".top-rated-nav-next"
                                 data-swiper-navigation-prev=".top-rated-nav-prev"
                                 data-swiper-breakpoints='{"0": {"slidesPerView": "1"}, "340": {"slidesPerView": "1"}, "992": {"slidesPerView": "2"}, "1200": {"slidesPerView": "3"}, "1400": {"slidesPerView": "3"}}'>
                                <div class="swiper-wrapper">
                                    @foreach($latestProductsList->filter(fn($product) => strtolower(optional($product->category)->name) === 'find what you need') as $key => $product)
                                        <div class="swiper-slide digitong align-items-start">
                                            @include('theme-views.partials._find-your-need', ['product' => $product])
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
