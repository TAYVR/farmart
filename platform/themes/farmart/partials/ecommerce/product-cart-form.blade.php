<form
    class="cart-form"
    action="{{ route('public.cart.add-to-cart') }}"
    method="POST"
>
    @csrf
    @if (!empty($withVariations) && $product->variations()->count())
        <div class="pr_switch_wrap">
            {!! render_product_swatches($product, [
                'selected' => $selectedAttrs,
            ]) !!}
        </div>
    @endif

    @if (isset($withProductOptions) && $withProductOptions)
        {!! render_product_options($product) !!}
    @endif

    <input
        class="hidden-product-id"
        name="id"
        type="hidden"
        value="{{ $product->is_variation || !$product->defaultVariation->product_id ? $product->id : $product->defaultVariation->product_id }}"
    />

    @if (EcommerceHelper::isCartEnabled() || !empty($withButtons))
        {!! apply_filters(ECOMMERCE_PRODUCT_DETAIL_EXTRA_HTML, null, $product) !!}
        <div class="product-button">
            @if (EcommerceHelper::isCartEnabled())
                {!! Theme::partial('ecommerce.product-quantity', compact('product')) !!}
                <button
                    class="btn btn-primary mb-2 add-to-cart-button @if ($product->isOutOfStock()) disabled @endif"
                    name="add_to_cart"
                    type="submit"
                    value="{{ $product->min_cart_quantity }}"
                    title="{{ __('Add to cart') }}"
                    @if ($product->isOutOfStock()) disabled @endif
                >
                    <span class="svg-icon">
                        <svg>
                            <use
                                href="#svg-icon-cart"
                                xlink:href="#svg-icon-cart"
                            ></use>
                        </svg>
                    </span>
                    <span class="add-to-cart-text ms-2">{{ __('Add to cart') }}</span>
                </button>

                @if (EcommerceHelper::isQuickBuyButtonEnabled() && isset($withBuyNow) && $withBuyNow)
                    <button type="button"
                        class="btn btn-primary btn-black mb-2 add-to-cart-button @if ($product->isOutOfStock()) disabled @endif"
                        data-bs-toggle="modal"
                        data-bs-target="#demandeDevisModal"
                        title="{{ __('Demande Devis') }}"
                        onclick="setDevisQuantity(this)"
                        @if ($product->isOutOfStock()) disabled @endif
                    >
                        <span class="add-to-cart-text ms-2">Demande Devis</span>
                    </button>
                @endif

                @endif


                @php
                    $whatsappNum=Botble\Setting\Models\Setting::where('key','ecommerce_store_phone')->first()->value;
                @endphp

                <a href="https://wa.me/{{$whatsappNum}}?text={{ urlencode('Hello, I am interested in this product: ' . url()->current()) }}"
                    target="_blank"
                    class="btn btn-primary mb-2 add-to-cart-button @if ($product->isOutOfStock()) disabled @endif"
                    style="color:white;background:green; text-decoration: none;"
                    title="{{ __('Contact on WhatsApp') }}"
                    @if ($product->isOutOfStock()) aria-disabled="true" @endif
                >
                    <span class="svg-icon mt-4">
                        <svg style="font-size: 20px;" class="icon  svg-icon-ti-ti-brand-whatsapp" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path stroke="white" fill="green" d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9"></path>
                            <path d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1"></path>
                        </svg>
                    </span>
                    <span class="add-to-cart-text ms-2">WhatsApp</span>
                </a>




            @if (!empty($withButtons))
                {!! Theme::partial('ecommerce.product-loop-buttons', compact('product', 'wishlistIds')) !!}
            @endif


        </div>
    @endif
</form>

<div class="modal fade" id="demandeDevisModal" tabindex="-1" style="z-index: 99999;" aria-labelledby="demandeDevisLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="demandeDevisLabel">Demande Devis</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="demandeDevisForm" method="POST" action="{{ route('public.demande.devis') }}">
        @csrf

        <input style="display: none;" type="number" name="quantity[]" id="quantity_{{ $product->id }}" value="1">
        <input type="hidden" id="product_id" name="product_id[]" value="{{ $product->id }}">
        <input type="hidden" id="customer_id" name="customer_id" value="{{ auth('customer')->user()->id??"" }}">


        <div class="modal-bod p-3 ">

          {{-- Personal Information --}}
          <div class="form-group mb-3">
            <div class="form-input-wrapper">
                <label for="address_name">Full Name</label>
              <input class="form-control" id="address_name" name="address[name]" type="text" value="{{ auth('customer')->user() ? auth('customer')->user()->addresses()->first()->name : ''  }}" required>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-8 col-12">
              <div class="form-group mb-3">
                <div class="form-input-wrapper">
                    <label for="address_email">Email</label>
                  <input class="form-control" id="address_email" name="address[email]" type="email" value="{{auth('customer')->user() ? auth('customer')->user()->addresses()->first()->email : ''  }}" required>
                </div>
              </div>
            </div>
            <div class="col-lg-4 col-12">
              <div class="form-group mb-3">
                <div class="form-input-wrapper">
                    <label for="address_phone">Phone</label>
                  <input class="form-control" id="address_phone" name="address[phone]" value="{{ auth('customer')->user() ? auth('customer')->user()->addresses()->first()->phone :''  }}" type="tel">
                </div>
              </div>
            </div>
          </div>

          {{-- Country --}}
          <div class="form-group mb-3">
            <div class="select--arrow form-input-wrapper">
                <label for="address_country">Country</label>
              <select class="form-control" id="address_country" name="address[country]" value="{{ auth('customer')->user() ? auth('customer')->user()?->addresses()?->first()->country : ''  }}" required>
                <option value="">Select country...</option>
                <option value="MA" @selected(auth('customer')->user() && auth('customer')->user()->addresses()->first()->country == "MA")>Morocco</option>
                <option value="FR">France</option>
                <option value="ES">Spain</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <div class="form-input-wrapper">
                    <label for="address_state">State</label>
                  <input class="form-control" id="address_state" name="address[state]" type="text" value="{{ auth('customer')->user()?->addresses()?->first()->state??""  }}" required>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <div class="form-input-wrapper">
                    <label for="address_city">City</label>
                  <input class="form-control" id="address_city" name="address[city]" type="text" value="{{ auth('customer')->user()?->addresses()?->first()->city??"" }}" required>
                </div>
              </div>
            </div>
          </div>

          <div class="form-group mb-3">
            <div class="form-input-wrapper">
                <label for="address_address">Address</label>
              <input class="form-control" id="address_address" name="address[address]" type="text" value="{{ auth('customer')->user()?->addresses()?->first()->address??""  }}" required>
            </div>
          </div>

          {{-- Company Information --}}
          <hr>
          <h6>Company Information</h6>
          <div class="form-group mb-3">
            <div class="form-input-wrapper">
                <label for="company_name">Company name</label>
              <input class="form-control" id="company_name" name="tax_information[company_name]" type="text">
            </div>
          </div>

          <div class="form-group mb-3">
            <div class="form-input-wrapper">
                <label for="company_address">Company address</label>
              <input class="form-control" id="company_address" name="tax_information[company_address]" type="text">
            </div>
          </div>

          <div class="form-group mb-3">
            <div class="form-input-wrapper">
                <label for="company_tax_code">Company tax code</label>
              <input class="form-control" id="company_tax_code" name="tax_information[company_tax_code]" type="text">
            </div>
          </div>

          <div class="form-group mb-3">
            <div class="form-input-wrapper">
                <label for="company_email">Company email</label>
              <input class="form-control" id="company_email" name="tax_information[company_email]" type="email">
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Send Request</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function setDevisQuantity(btn) {
    // Find closest cart-form
    let form = btn.closest('.cart-form');
    if (!form) return;

    // Get qty input from cart
    let qtyInput = form.querySelector('input[name="qty"]');
    let qty = qtyInput ? qtyInput.value : 1;

    // Get product ID (from hidden input inside form)
    let productIdInput = document.getElementById('product_id');;
    if (!productIdInput) return;

    let productId = productIdInput.value;

    // Update the corresponding hidden quantity field in demande devis form
    let hiddenQty = document.getElementById('quantity_' + productId);

    if (hiddenQty) hiddenQty.value = qty;
}
</script>
