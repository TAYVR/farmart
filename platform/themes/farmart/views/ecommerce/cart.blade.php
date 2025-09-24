<div class="row cart-page-content py-5 mt-3">
    <div class="col-12">

            @csrf
            @if (count($products) > 0)
                <table
                    class="table cart-form__contents"
                    cellspacing="0"
                >
                    <thead>
                        <tr>
                            <th class="product-thumbnail"></th>
                            <th class="product-name">{{ __('Product') }}</th>

                            <th class="product-quantity product-md d-md-table-cell d-none">{{ __('Quantity') }}</th>

                            <th class="product-remove"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (Cart::instance('cart')->content() as $key => $cartItem)
                            @php
                                $product = $products->find($cartItem->id);
                            @endphp

                            @if (!empty($product))
                                <tr class="cart-form__cart-item cart_item">
                                    <td class="product-thumbnail">
                                        <input
                                            name="items[{{ $key }}][rowId]"
                                            type="hidden"
                                            value="{{ $cartItem->rowId }}"
                                        >

                                        <a
                                            href="{{ $product->original_product->url }}"
                                            style="max-width: 74px; display: inline-block;"
                                        >
                                            <img
                                                class="lazyload"
                                                data-src="{{ RvMedia::getImageUrl($cartItem->options->image, 'thumb', false, RvMedia::getDefaultImage()) }}"
                                                src="{{ image_placeholder(RvMedia::getImageUrl($cartItem->options->image, 'thumb', false, RvMedia::getDefaultImage())) }}"
                                                alt="{{ $product->original_product->name }}"
                                            >
                                        </a>
                                    </td>
                                    <td
                                        class="product-name d-md-table-cell d-block"
                                        data-title="{{ __('Product') }}"
                                    >
                                        <a
                                            href="{{ $product->original_product->url }}">{{ $product->original_product->name }}</a>
                                        @if (is_plugin_active('marketplace') && $product->original_product->store->id)
                                            <div class="variation-group">
                                                <span class="text-secondary">{{ __('Vendor') }}: </span>
                                                <span class="text-primary ms-1">
                                                    <a
                                                        href="{{ $product->original_product->store->url }}">{{ $product->original_product->store->name }}</a>
                                                </span>
                                            </div>
                                        @endif
                                        @if ($attributes = Arr::get($cartItem->options, 'attributes'))
                                            <p class="mb-0">
                                                <small>{{ $attributes }}</small>
                                            </p>
                                        @endif
                                        @if (EcommerceHelper::isEnabledProductOptions() && !empty($cartItem->options['options']))
                                            {!! render_product_options_html($cartItem->options['options'], $product->front_sale_price_with_taxes) !!}
                                        @endif

                                        @include(
                                            EcommerceHelper::viewPath('includes.cart-item-options-extras'),
                                            ['options' => $cartItem->options]
                                        )
                                    </td>

                                    <td
                                        class="product-quantity product-md d-md-table-cell d-block"
                                        data-title="{{ __('Quantity') }}"
                                    >
                                        <div class="product-button">
                                            {!! Theme::partial(
                                                'ecommerce.product-quantity',
                                                compact('product') + [
                                                    'name' => 'items[' . $key . '][values][qty]',
                                                    'value' => $cartItem->qty,
                                                ],
                                            ) !!}
                                        </div>
                                    </td>

                                    <td class="product-remove">
                                        <a
                                            class="fs-4 remove btn remove-cart-item"
                                            data-url="{{ route('public.cart.remove', $cartItem->rowId) }}"
                                            href="#"
                                            aria-label="Remove this item"
                                        >
                                            <span class="svg-icon">
                                                <svg>
                                                    <use
                                                        href="#svg-icon-trash"
                                                        xlink:href="#svg-icon-trash"
                                                    ></use>
                                                </svg>
                                            </span>
                                        </a>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center">{{ __('Your cart is empty!') }}</p>
            @endif
            @if (count($products) > 0)
                <div class="actions my-4 pb-4 border-bottom">
                    <div class="actions__button-wrapper row justify-content-between">
                        <div class="col-md-9">
                            <div class="actions__left d-grid d-md-block">
                                <a
                                    class="btn btn-secondary mb-2"
                                    href="{{ route('public.products') }}"
                                >
                                    <span class="svg-icon">
                                        <svg>
                                            <use
                                                href="#svg-icon-arrow-left"
                                                xlink:href="#svg-icon-arrow-left"
                                            ></use>
                                        </svg>
                                    </span> {{ __('Continue Shopping') }}
                                </a>
                                <a
                                    class="btn btn-secondary mb-2 ms-md-2"
                                    href="{{ BaseHelper::getHomepageUrl() }}"
                                >
                                    <span class="svg-icon">
                                        <svg>
                                            <use
                                                href="#svg-icon-home"
                                                xlink:href="#svg-icon-home"
                                            ></use>
                                        </svg>
                                    </span> {{ __('Back to Home') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-lg-4 col-md-4 col-coupon form-coupon-wrapper">

                    </div>
                    <div class="col-lg-4 col-md-4">
                        <div class="cart_totals bg-light p-4 rounded">

                        <div class="proceed-to-checkout mt-2">

                            @php
                             $whatsappNum=Botble\Setting\Models\Setting::where('key','ecommerce_store_phone')->first()->value;
                            @endphp

                            <a href="https://wa.me/{{$whatsappNum}}"
                                target="_blank"
                                class="btn btn-primary add-to-cart-button "
                                style="color:white;background:green; text-decoration: none; width: 100%; height: 34.45px;"
                                title="{{ __('Contact on WhatsApp') }}"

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
                        </div>
                        </div>


                    </div>
                    <div class="col-lg-4 col-md-4">
                        <div class="cart_totals bg-light p-4 rounded">

                            @if (session('tracked_start_checkout'))

                                <div class="proceed-to-checkout mt-2">
                                    <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#demandeDevisModal">
                                        {{ __('Demande Devis') }}
                                    </button>


                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif



        <!-- modal demande devis -->

        <div class="modal fade" id="demandeDevisModal" tabindex="-1" style="z-index: 99999;" aria-labelledby="demandeDevisLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="demandeDevisLabel">Demande Devis</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <form method="POST" action="{{ route('public.demande.devis') }}">
                            @csrf
                            @foreach (Cart::instance('cart')->content() as $key => $cartItem)
                                <input type="hidden" name="product_id[]" value="{{ $cartItem->id }}">
                                <input type="hidden" name="quantity[]" value="{{ $cartItem->qty }}">
                            @endforeach
                            <input type="hidden" id="customer_id" name="customer_id" value="{{ auth('customer')->user()->id ?? "" }}">


                            <div class="modal-bod p-3 ">

                            <!-- Full Name -->
                            <div class="form-group mb-3">
                                <label for="address_name">Full Name</label>
                                <input
                                    class="form-control @error('address.name') is-invalid @enderror"
                                    id="address_name"
                                    name="address[name]"
                                    type="text"
                                    value="{{ old('address.name') }}"
                                    required
                                >
                                @error('address.name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="row">
                                <div class="col-lg-8 col-12">
                                    <div class="form-group mb-3">
                                        <label for="address_email">Email</label>
                                        <input
                                            class="form-control @error('address.email') is-invalid @enderror"
                                            id="address_email"
                                            name="address[email]"
                                            type="email"
                                            value="{{ old('address.email') }}"
                                            required
                                        >
                                        @error('address.email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Phone -->
                                <div class="col-lg-4 col-12">
                                    <div class="form-group mb-3">
                                        <label for="address_phone">Phone</label>
                                        <input
                                            class="form-control @error('address.phone') is-invalid @enderror"
                                            id="address_phone"
                                            name="address[phone]"
                                            value="{{ old('address.phone') }}"
                                            type="tel"
                                        >
                                        @error('address.phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Country -->
                            <div class="form-group mb-3">
                                <label for="address_country">Country</label>
                                <select
                                    class="form-control @error('address.country') is-invalid @enderror"
                                    id="address_country"
                                    name="address[country]"
                                    required
                                >
                                    <option value="">Select country...</option>
                                    <option value="MA" @selected(old('address.country') == "MA")>Morocco</option>
                                    <option value="FR" @selected(old('address.country') == "FR")>France</option>
                                    <option value="ES" @selected(old('address.country') == "ES")>Spain</option>
                                </select>
                                @error('address.country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- State -->
                            <div class="form-group mb-3">
                                <label for="address_state">State</label>
                                <input
                                    class="form-control @error('address.state') is-invalid @enderror"
                                    id="address_state"
                                    name="address[state]"
                                    type="text"
                                    value="{{ old('address.state') }}"
                                    required
                                >
                                @error('address.state')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- City -->
                            <div class="form-group mb-3">
                                <label for="address_city">City</label>
                                <input
                                    class="form-control @error('address.city') is-invalid @enderror"
                                    id="address_city"
                                    name="address[city]"
                                    type="text"
                                    value="{{ old('address.city') }}"
                                    required
                                >
                                @error('address.city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div class="form-group mb-3">
                                <label for="address_address">Address</label>
                                <input
                                    class="form-control @error('address.address') is-invalid @enderror"
                                    id="address_address"
                                    name="address[address]"
                                    type="text"
                                    value="{{ old('address.address') }}"
                                    required
                                >
                                @error('address.address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Company Information -->
                            <hr>
                            <h6>Company Information</h6>

                            <!-- Company Name -->
                            <div class="form-group mb-3">
                                <label for="company_name">Company Name</label>
                                <input
                                    class="form-control @error('tax_information.company_name') is-invalid @enderror"
                                    id="company_name"
                                    name="tax_information[company_name]"
                                    type="text"
                                    value="{{ old('tax_information.company_name') }}"
                                >
                                @error('tax_information.company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Company Address -->
                            <div class="form-group mb-3">
                                <label for="company_address">Company Address</label>
                                <input
                                    class="form-control @error('tax_information.company_address') is-invalid @enderror"
                                    id="company_address"
                                    name="tax_information[company_address]"
                                    type="text"
                                    value="{{ old('tax_information.company_address') }}"
                                >
                                @error('tax_information.company_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Company Tax Code -->
                            <div class="form-group mb-3">
                                <label for="company_tax_code">Company Tax Code</label>
                                <input
                                    class="form-control @error('tax_information.company_tax_code') is-invalid @enderror"
                                    id="company_tax_code"
                                    name="tax_information[company_tax_code]"
                                    type="text"
                                    value="{{ old('tax_information.company_tax_code') }}"
                                >
                                @error('tax_information.company_tax_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Company Email -->
                            <div class="form-group mb-3">
                                <label for="company_email">Company Email</label>
                                <input
                                    class="form-control @error('tax_information.company_email') is-invalid @enderror"
                                    id="company_email"
                                    name="tax_information[company_email]"
                                    type="email"
                                    value="{{ old('tax_information.company_email') }}"
                                >
                                @error('tax_information.company_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        @if ($crossSellProducts->isNotEmpty())
            <div class="row align-items-center mb-2 widget-header">
                <h2 class="col-auto mb-0 py-2">{{ __('Customers who bought this item also bought') }}</h2>
            </div>
            <div class="row row-cols-lg-6 row-cols-md-4 row-cols-3 g-0 products-with-border">
                @foreach ($crossSellProducts as $crossSellProduct)
                    <div class="col">
                        <div class="product-inner">
                            {!! Theme::partial('ecommerce.product-item', ['product' => $crossSellProduct]) !!}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</div>
<!--
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        $('#sendDevisBtn').on('click', function (e) {
            e.preventDefault(); // Prevent the default form submission

            let form = $('#demandeDevisForm');
            let formData = form.serialize();

            // Clear previous error messages
            form.find('.is-invalid').removeClass('is-invalid');
            form.find('.invalid-feedback').remove();

            $.ajax({
                url: "{{ route('public.demande.devis') }}",
                type: "POST",
                data: formData,
                success: function (response) {
                    // Close modal on success
                    $('#demandeDevisModal').modal('hide');

                    // Success message
                    alert("Votre demande de devis a été envoyée avec succès !");
                },
                error: function (xhr) {
                    // If validation errors occur, display them below the input fields
                    let errors = xhr.responseJSON.errors;

                    if (errors) {
                        $.each(errors, function (key, errorMessages) {
                            let inputField = $('#demandeDevisForm [name="address[' + key + ']"], #demandeDevisForm [name="tax_information[' + key + ']"]');
                            let errorMessage = errorMessages.join('<br>'); // Join error messages for that field

                            // Add the error message and apply styling
                            inputField.addClass('is-invalid');
                            inputField.after('<div class="invalid-feedback">' + errorMessage + '</div>');
                        });
                    } else {
                        // Fallback error message
                        alert("Erreur lors de l’envoi de votre demande.");
                    }
                }
            });
        });
    });

</script> -->
