<div class="recently-product-wrapper">
    @if ($products->isNotEmpty())
        <ul
            class="product-list"
            data-slick="{{ json_encode(['arrows' => true, 'dots' => false, 'autoplay' => false, 'infinite' => true, 'slidesToShow' => 10]) }}"
        >
            @foreach ($products as $product)
                <li class="product">
                    <a href="{{ $product->url }}">
                        <img
                            src="{{ RvMedia::getImageUrl($product->image, 'small', false, RvMedia::getDefaultImage()) }}"
                            alt="{{ $product->name }}"
                        />
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <div class="recently-empty-products text-center">
            <div class="empty-desc">
                <span>{{ __('Les produits récemment consultés sont une fonction qui vous aide à suivre votre historique de visualisation récent.') }}</span>
                
            </div>
        </div>
    @endif
    <div>
