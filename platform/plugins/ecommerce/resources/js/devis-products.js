class DevisProductsModal {
    constructor() {
        this.modal = null;
        this.init();
    }

    init() {
        // Wait for DOM to be fully loaded
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setup());
        } else {
            this.setup();
        }
    }

    setup() {
        // Check if modal exists in DOM
        this.modal = document.getElementById('products-modal');

        if (!this.modal) {
            console.error('Products modal not found in DOM');
            return;
        }

        // Initialize Bootstrap modal
        this.bootstrapModal = new bootstrap.Modal(this.modal);

        // Add event listeners to view buttons
        this.addEventListeners();
    }

    addEventListeners() {
        // Use event delegation for dynamically loaded buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('.view-products-btn')) {
                e.preventDefault();
                this.handleViewProducts(e.target.closest('.view-products-btn'));
            }
        });

        // Reset modal content when hidden
        this.modal.addEventListener('hidden.bs.modal', () => {
            this.resetModalContent();
        });
    }

    handleViewProducts(button) {
        const row = button.closest('tr');
        const demandeId = row ? row.getAttribute('data-id') : null;

        if (!demandeId) {
            console.error('No demande ID found');
            return;
        }

        this.loadProducts(demandeId);
    }

    async loadProducts(demandeId) {
        // Show loading state
        this.showLoading();

        try {
            const url = `/admin/ecommerce/devis/${demandeId}/products`;
            const response = await fetch(url);

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (data.success) {
                this.displayProducts(data.data);
            } else {
                throw new Error(data.message || 'Failed to load products');
            }
        } catch (error) {
            console.error('Error loading products:', error);
            this.showError('Error loading products: ' + error.message);
        }
    }

    showLoading() {
        const tbody = document.getElementById('products-table-body');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </td>
                </tr>
            `;
        }

        // Show the modal
        this.bootstrapModal.show();
    }

    displayProducts(data) {
        const tbody = document.getElementById('products-table-body');
        const totalAmountEl = document.getElementById('modal-total-amount');
        const discountEl = document.getElementById('modal-discount');

        if (tbody) {
            if (data.products && data.products.length > 0) {
                tbody.innerHTML = data.products.map(product => `
                    <tr>
                        <td>${this.escapeHtml(product.product_name)}</td>
                        <td>${this.escapeHtml(product.sku)}</td>
                        <td>${product.quantity}</td>
                        <td>${this.escapeHtml(product.unit_price)}</td>
                        <td>${this.escapeHtml(product.total_price)}</td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center">
                            No products found
                        </td>
                    </tr>
                `;
            }
        }

        if (totalAmountEl) {
            totalAmountEl.textContent = data.total_amount || '-';
        }

        if (discountEl) {
            discountEl.textContent = data.discount || '-';
        }
    }

    showError(message) {
        const tbody = document.getElementById('products-table-body');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-danger">
                        ${this.escapeHtml(message)}
                    </td>
                </tr>
            `;
        }
    }

    resetModalContent() {
        const tbody = document.getElementById('products-table-body');
        const totalAmountEl = document.getElementById('modal-total-amount');
        const discountEl = document.getElementById('modal-discount');

        if (tbody) tbody.innerHTML = '';
        if (totalAmountEl) totalAmountEl.textContent = '-';
        if (discountEl) discountEl.textContent = '-';
    }

    escapeHtml(unsafe) {
        if (unsafe === null || unsafe === undefined) return '';
        return unsafe
            .toString()
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
}

// Initialize when document is ready
if (typeof bootstrap !== 'undefined') {
    new DevisProductsModal();
} else {
    console.error('Bootstrap not loaded');
}