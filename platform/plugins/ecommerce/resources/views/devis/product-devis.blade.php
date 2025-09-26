@extends(BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-tools">
                            <a href="{{ route('devis.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fa fa-arrow-left"></i>
                                {{ trans('plugins/ecommerce::devis.back_to_list') }}
                            </a>
                        </div>
                    </div>
                    <form id="productDevisForm" action="{{ route('devis.update-product-devis', $demande->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="generate_pdf" id="generatePdfInput" value="0">

                        <div class="card-body">
                            <!-- Customer Information -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5>{{ trans('plugins/ecommerce::devis.customer_info') }}</h5>
                                    @if($demande->demandeInfo)
                                        <p><strong>{{ trans('plugins/ecommerce::ecommerce.customer_name') }}:</strong> {{ $demande->demandeInfo->full_name??"-"}}</p>
                                        <p><strong>{{ trans('plugins/ecommerce::ecommerce.customer_email') }}:</strong> {{ $demande->demandeInfo->email??"-" }}</p>
                                        <p><strong>{{ trans('plugins/ecommerce::ecommerce.phone') }}:</strong> {{ $demande->demandeInfo->phone??"-" }}</p>
                                        <p><strong>{{ trans('plugins/ecommerce::ecommerce.company_name') }}:</strong> {{  $demande->demandeInfo->company_name??"-" }}</p>
                                        <p><strong>{{ trans('plugins/ecommerce::ecommerce.company_email') }}:</strong> {{ $demande->demandeInfo->company_email??"-" }}</p>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <h5>{{ trans('plugins/ecommerce::devis.devis_info') }}</h5>
                                    <p><strong>{{ trans('plugins/ecommerce::devis.devis_id') }}:</strong> #{{ $demande->id }}</p>
                                    <p><strong>{{ trans('plugins/ecommerce::devis.date') }}:</strong> {{ $demande->created_at->format('d/m/Y H:i') }}</p>
                                    <p><strong>{{ trans('plugins/ecommerce::order.total_amount') }}:</strong>
                                        <span id="totalMontantDisplay">{{ format_price($demande->total_montant) }}</span>
                                        <input type="hidden" name="total_montant" id="totalMontantInput" value="{{ $demande->total_montant }}">
                                    </p>
                                    @if($demande->remis)
                                        <p><strong>{{ trans('plugins/ecommerce::order.discount') }}:</strong> {{ $demande->remis }}%</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Products Table -->
                            <div class="row">
                                <div class="col-12">
                                    <h5>{{ trans('plugins/ecommerce::devis.products_list') }}</h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>{{ trans('plugins/ecommerce::products.image') }}</th>
                                                    <th>{{ trans('plugins/ecommerce::products.name') }}</th>
                                                    <th>{{ trans('plugins/ecommerce::products.sku') }}</th>
                                                    <th>{{ trans('plugins/ecommerce::products.quantity') }}</th>
                                                    <th>{{ trans('plugins/ecommerce::products.unit_price') }}</th>
                                                    <th>{{ trans('plugins/ecommerce::order.amount') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($demande->products as $index => $product)
                                                    <tr class="product-row" data-product-id="{{ $product->id }}">
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            @if($product->product && $product->product->image)
                                                                <img src="{{ RvMedia::getImageUrl($product->product->image, 'thumb') }}"
                                                                     alt="{{ $product->product->name }}"
                                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;"
                                                                     data-bs-toggle="tooltip"
                                                                     data-bs-title="{{ $product->product->name }}"
                                                                     onerror="this.src='{{ asset('vendor/core/core/base/images/placeholder.png') }}'">
                                                            @else
                                                                <img src="{{ asset('vendor/core/core/base/images/placeholder.png') }}"
                                                                     alt="No image"
                                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;"
                                                                     data-bs-toggle="tooltip"
                                                                     data-bs-title="{{ trans('plugins/ecommerce::products.no_image') }}">
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <strong>{{ $product->product->name ?? 'N/A' }}</strong>
                                                                @if($product->product && $product->product->description)
                                                                    <br>
                                                                    <small class="text-muted" style="font-size: 0.8em;">
                                                                        {{ Str::limit(strip_tags($product->product->description), 100) }}
                                                                    </small>
                                                                @endif
                                                            </div>
                                                        </td>
                                                        <td>{{ $product->product->sku ?? 'N/A' }}</td>
                                                        <td>
                                                            <span class="quantity-display">{{ $product->qte }}</span>
                                                            <input type="hidden" name="products[{{ $product->id }}][qte]" value="{{ $product->qte }}">
                                                        </td>
                                                        <td>
                                                            <div class="input-group input-group-sm">
                                                                <span class="input-group-text">{{ get_application_currency()->symbol }}</span>
                                                                <input type="number"
                                                                       name="products[{{ $product->id }}][prix_init]"
                                                                       class="form-control unit-price-input"
                                                                       value="{{ number_format($product->prix_init, 2, '.', '') }}"
                                                                       step="0.01"
                                                                       min="0"
                                                                       data-product-id="{{ $product->id }}"
                                                                       data-original-price="{{ number_format($product->prix_init, 2, '.', '') }}">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="total-price-display" id="totalPrice{{ $product->id }}">
                                                                {{ format_price($product->prix_total) }}
                                                            </span>
                                                            <input type="hidden"
                                                                   name="products[{{ $product->id }}][prix_total]"
                                                                   id="totalPriceInput{{ $product->id }}"
                                                                   value="{{ number_format($product->prix_total, 2, '.', '') }}">
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <td colspan="6" class="text-end"><strong>{{ trans('plugins/ecommerce::order.total_amount') }}:</strong></td>
                                                    <td>
                                                        <strong>
                                                            <span id="grandTotalDisplay">{{ format_price($demande->total_montant) }}</span>
                                                            <input type="hidden" name="grand_total" id="grandTotalInput" value="{{ $demande->total_montant }}">
                                                        </strong>
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row mt-4">
                                <div class="col-12 text-end">
                                    <a href="{{ route('devis.index') }}" class="btn btn-secondary">
                                        <i class="fa fa-arrow-left"></i> {{ trans('plugins/ecommerce::devis.back') }}
                                    </a>
                                    <button type="button" class="btn btn-success" id="saveButton">
                                        <i class="fa fa-save"></i> {{ trans('plugins/ecommerce::devis.save') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF Confirmation Modal -->
    <div class="modal fade" id="pdfConfirmationModal" tabindex="-1" aria-labelledby="pdfConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfConfirmationModalLabel">
                        <i class="fa fa-file-pdf"></i> {{ trans('plugins/ecommerce::devis.generate_pdf') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>{{ trans('plugins/ecommerce::devis.generate_pdf_question') }}</p>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="sendEmailCheckbox">
                        <label class="form-check-label" for="sendEmailCheckbox">
                            {{ trans('plugins/ecommerce::devis.send_email_to_customer') }}
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times"></i> {{ trans('plugins/ecommerce::devis.cancel') }}
                    </button>
                    <button type="button" class="btn btn-secondary" id="saveWithoutPdf">
                        <i class="fa fa-save"></i> {{ trans('plugins/ecommerce::devis.save_without_pdf') }}
                    </button>
                    <button type="button" class="btn btn-success" id="saveWithPdf">
                        <i class="fa fa-file-pdf"></i> {{ trans('plugins/ecommerce::devis.save_and_generate_pdf') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@stop

@push('footer')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            if (typeof bootstrap !== 'undefined') {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }

            // Initialize modal
            let pdfModal = null;
            if (typeof bootstrap !== 'undefined') {
                pdfModal = new bootstrap.Modal(document.getElementById('pdfConfirmationModal'));
            }

            // Simple price formatting function to avoid currency code issues
            function formatPrice(price) {
                const currencySymbol = '{{ get_application_currency()->symbol }}' || '€';
                const numPrice = parseFloat(price) || 0;
                return currencySymbol + ' ' + numPrice.toFixed(2);
            }

            // Calculate total for a product
            function calculateProductTotal(productId) {
                const unitPriceInput = document.querySelector(`.unit-price-input[data-product-id="${productId}"]`);
                const quantityDisplay = document.querySelector(`tr[data-product-id="${productId}"] .quantity-display`);

                if (unitPriceInput && quantityDisplay) {
                    const unitPrice = parseFloat(unitPriceInput.value) || 0;
                    const quantity = parseInt(quantityDisplay.textContent) || 0;
                    const totalPrice = unitPrice * quantity;

                    // Update display and hidden input
                    const totalDisplay = document.getElementById(`totalPrice${productId}`);
                    const totalInput = document.getElementById(`totalPriceInput${productId}`);

                    if (totalDisplay) {
                        totalDisplay.textContent = formatPrice(totalPrice);
                    }
                    if (totalInput) {
                        totalInput.value = totalPrice.toFixed(2);
                    }

                    return totalPrice;
                }
                return 0;
            }

            // Calculate grand total
            function calculateGrandTotal() {
                let grandTotal = 0;
                const productRows = document.querySelectorAll('.product-row');

                productRows.forEach(row => {
                    const productId = row.getAttribute('data-product-id');
                    grandTotal += calculateProductTotal(productId);
                });

                // Update all total displays
                const grandTotalDisplay = document.getElementById('grandTotalDisplay');
                const grandTotalInput = document.getElementById('grandTotalInput');
                const totalMontantDisplay = document.getElementById('totalMontantDisplay');
                const totalMontantInput = document.getElementById('totalMontantInput');

                if (grandTotalDisplay) grandTotalDisplay.textContent = formatPrice(grandTotal);
                if (grandTotalInput) grandTotalInput.value = grandTotal.toFixed(2);
                if (totalMontantDisplay) totalMontantDisplay.textContent = formatPrice(grandTotal);
                if (totalMontantInput) totalMontantInput.value = grandTotal.toFixed(2);

                return grandTotal;
            }

            // Event listener for unit price changes
            document.querySelectorAll('.unit-price-input').forEach(input => {
                input.addEventListener('input', function() {
                    calculateGrandTotal();
                });

                input.addEventListener('change', function() {
                    if (this.value === '' || parseFloat(this.value) < 0) {
                        this.value = this.getAttribute('data-original-price');
                    }
                    calculateGrandTotal();
                });

                input.addEventListener('blur', function() {
                    if (this.value === '' || parseFloat(this.value) < 0) {
                        this.value = this.getAttribute('data-original-price');
                    }
                    calculateGrandTotal();
                });
            });

            // Save button click - show confirmation modal
            document.getElementById('saveButton').addEventListener('click', function() {
                if (pdfModal) {
                    pdfModal.show();
                } else {
                    // Fallback if Bootstrap modal is not available
                    if (confirm('{{ trans("plugins/ecommerce::devis.generate_pdf_question") }}')) {
                        document.getElementById('generatePdfInput').value = '1';
                        submitForm();
                    } else {
                        document.getElementById('generatePdfInput').value = '0';
                        submitForm();
                    }
                }
            });

            // Save without PDF
            document.getElementById('saveWithoutPdf').addEventListener('click', function() {
                document.getElementById('generatePdfInput').value = '0';
                submitForm();
                if (pdfModal) pdfModal.hide();
            });

            // Save with PDF
            document.getElementById('saveWithPdf').addEventListener('click', function() {
                document.getElementById('generatePdfInput').value = '1';
                submitForm();
                if (pdfModal) pdfModal.hide();
            });

            // Form submission function
            function submitForm() {
                const form = document.getElementById('productDevisForm');
                const saveButton = document.getElementById('saveButton');

                if (!form || !saveButton) return;

                const originalText = saveButton.innerHTML;

                // Show loading state on the appropriate button
                const buttons = [saveButton, document.getElementById('saveWithoutPdf'), document.getElementById('saveWithPdf')];
                buttons.forEach(btn => {
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> {{ trans("plugins/ecommerce::devis.saving") }}';
                    }
                });

                // Submit form via AJAX
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: new FormData(form)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                if (data.success) {
                    if (typeof Botble !== 'undefined' && Botble.showSuccess) {
                        Botble.showSuccess(data.message);
                    } else {
                        alert('Success: ' + data.message);
                    }

                    // If PDF was generated, offer download
                    if (data.pdf_url) {
                        setTimeout(() => {
                            window.open(data.pdf_url, '_blank');
                        }, 500);
                    }

                    // Redirect after success
                    setTimeout(() => {
                        window.location.href = "{{ route('devis.index') }}";
                    }, 2000);
                } else {
                    throw new Error(data.message || '{{ trans("plugins/ecommerce::devis.save_error") }}');
                }
            })
                .catch(error => {
                    console.error('Error:', error);
                    if (typeof Botble !== 'undefined' && Botble.showError) {
                        Botble.showError(error.message);
                    } else {
                        alert('Error: ' + error.message);
                    }
                })
                .finally(() => {
                    // Restore button states
                    buttons.forEach(btn => {
                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = originalText;
                        }
                    });

                    // Specific button text restoration
                    if (document.getElementById('saveWithoutPdf')) {
                        document.getElementById('saveWithoutPdf').innerHTML = '<i class="fa fa-save"></i> {{ trans("plugins/ecommerce::devis.save_without_pdf") }}';
                    }
                    if (document.getElementById('saveWithPdf')) {
                        document.getElementById('saveWithPdf').innerHTML = '<i class="fa fa-file-pdf"></i> {{ trans("plugins/ecommerce::devis.save_and_generate_pdf") }}';
                    }
                });
            }

            // Initial calculation
            calculateGrandTotal();
        });
    </script>

    <style>
        .product-image {
            transition: transform 0.2s ease;
        }
        .product-image:hover {
            transform: scale(1.1);
        }
        .table td {
            vertical-align: middle;
        }
        .product-name {
            max-width: 200px;
        }
        #pdfConfirmationModal .modal-footer {
            justify-content: space-between;
        }
        #pdfConfirmationModal .btn {
            min-width: 120px;
        }
    </style>
@endpush