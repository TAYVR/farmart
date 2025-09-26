<?php

namespace Botble\Ecommerce\Supports;

use Botble\Base\Facades\BaseHelper;
use Botble\Base\Facades\Html;
use Botble\Base\Supports\Language;
use Botble\Base\Supports\Pdf;
use Botble\Ecommerce\Facades\EcommerceHelper as EcommerceHelperFacade;
use Botble\Ecommerce\Models\Devis\DemandeDevis;
use Botble\Ecommerce\Models\Devis\ProductDevis;
use Botble\Media\Facades\RvMedia;
use Botble\Theme\Facades\Theme;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DevisHelper
{
    public function makeDevisPDF(DemandeDevis $demande): Pdf
    {
        return (new Pdf())
            ->templatePath($this->getDevisTemplatePath())
            ->destinationPath($this->getDevisTemplateCustomizedPath())
            ->supportLanguage($this->getLanguageSupport())
            ->paperSizeA4()
            ->data($this->getDataForDevisTemplate($demande))
            ->twigExtensions([
                new TwigExtension(),
            ])
            ->setProcessingLibrary(get_ecommerce_setting('invoice_processing_library', 'dompdf'));
    }

    public function generateDevis(DemandeDevis $demande): string
    {
        $storageDisk = Storage::disk('local');

        $devisFile = sprintf('ecommerce/devis/devis-%s.pdf', $demande->id);

        $devisPath = $storageDisk->path($devisFile);

        if ($storageDisk->exists($devisFile)) {
            return $devisPath;
        }

        File::ensureDirectoryExists(dirname($devisPath));

        $this->makeDevisPDF($demande)->save($devisPath);

        return $devisPath;
    }

    public function downloadDevis(DemandeDevis $demande): Response|string|null
    {
        return $this->makeDevisPDF($demande)->download(sprintf('devis-%s.pdf', $demande->id));
    }

    public function streamDevis(DemandeDevis $demande): Response|string|null
    {
        return $this->makeDevisPDF($demande)->stream(sprintf('devis-%s.pdf', $demande->id));
    }

    public function getDevisTemplate(): string
    {
        return (new Pdf())
            ->supportLanguage($this->getLanguageSupport())
            ->twigExtensions([
                new TwigExtension(),
            ])
            ->getContent($this->getDevisTemplatePath(), $this->getDevisTemplateCustomizedPath());
    }

    public function getDevisTemplatePath(): string
    {
        return plugin_path('ecommerce/resources/templates/devis.tpl');
    }

    public function getDevisTemplateCustomizedPath(): string
    {
        return storage_path('app/templates/ecommerce/devis.tpl');
    }

    protected function getDataForDevisTemplate(DemandeDevis $demande): array
    {
        // $logo = get_ecommerce_setting('company_logo_for_invoicing') ?: (theme_option(
        //     'logo_in_invoices'
        // ) ?: Theme::getLogo());

        $backgroundImageBase64 = null;

        // Try multiple possible locations
        $possiblePaths = [
            public_path('vendor/core/plugins/ecommerce/images/bgDevis.png'),
            plugin_path('ecommerce/public/images/bgDevis.png'),
            base_path('platform/plugins/ecommerce/public/images/bgDevis.png'),
        ];

        foreach ($possiblePaths as $path) {
            if (file_exists($path)) {
                $imageData = file_get_contents($path);
                $backgroundImageBase64 = 'data:image/png;base64,' . base64_encode($imageData);
                break;
            }
        }

        $companyName = get_ecommerce_setting('company_name_for_invoicing') ?: get_ecommerce_setting('store_name');
        $companyAddress = get_ecommerce_setting('company_address_for_invoicing');
        $companyPhone = get_ecommerce_setting('company_phone_for_invoicing') ?: get_ecommerce_setting('store_phone');
        $companyEmail = get_ecommerce_setting('company_email_for_invoicing') ?: get_ecommerce_setting('store_email');
        $companyTaxId = get_ecommerce_setting('company_tax_id_for_invoicing') ?: get_ecommerce_setting('store_vat_number');

        // Load relationships
        $demande->loadMissing(['products', 'products.product', 'demandeInfo', 'customer']);

        $customerInfo = $demande->demandeInfo;
        $customer = $demande->customer;

        // Prepare customer data
        $customerData = [
            'name' => $customerInfo->full_name ?? $customer->name ?? 'N/A',
            'email' => $customerInfo->email ?? $customerInfo->company_email ?? $customer->email ?? 'N/A',
            'phone' => $customerInfo->phone ?? 'N/A',
            'company_name' => $customerInfo->company_name ?? 'N/A',
            'company_email' => $customerInfo->company_email ?? 'N/A',
            'company_tax_code' => $customerInfo->company_tax_code ?? 'N/A',
            'address' => $customerInfo->address ?? 'N/A',
            'city' => $customerInfo->city ?? 'N/A',
            'state' => $customerInfo->state ?? 'N/A',
            'country' => $customerInfo->country ?? 'N/A',
            'zip_code' => $customerInfo->zip_code ?? 'N/A',
        ];

        // Prepare products data
        $productsData = [];
        $totalQuantity = 0;

        foreach ($demande->products as $productDevis) {
            $product = $productDevis->product;
            $totalQuantity += $productDevis->qte;

            $productsData[] = [
                'name' => $product->name ?? 'N/A',
                'sku' => $product->sku ?? 'N/A',
                // 'image' => $product->image ? RvMedia::getImageUrl($product->image, 'thumb') : null,
                'quantity' => $productDevis->qte,
                'unit_price' => $productDevis->prix_init,
                'total_price' => $productDevis->prix_total,
                // 'description' => $product->description ? strip_tags($product->description) : null,
            ];
        }

        $data = [
            'devis' => [
                'id' => $demande->id,
                'code' => 'DEV-' . $demande->id,
                'date' => $demande->created_at->format('d/m/Y'),
                'time' => $demande->created_at->format('H:i'),
                'total_montant' => $demande->total_montant,
                'remis' => $demande->remis,
                'sub_total' => $demande->total_montant / (1 - ($demande->remis / 100)),
                'discount_amount' => $demande->total_montant * ($demande->remis / 100),
            ],
            'customer' => $customerData,
            'products' => $productsData,
            'total_quantity' => $totalQuantity,
            // 'logo' => $logo,
            'background_image' => $backgroundImageBase64,
            'background_image_exists' => (bool) $backgroundImageBase64,
            // 'logo_full_path' => RvMedia::getRealPath($logo),
            'site_title' => Theme::getSiteTitle(),
            // 'company_logo_full_path' => RvMedia::getRealPath($logo),
            'company_name' => $companyName,
            'company_address' => $companyAddress ?: get_ecommerce_setting('store_address'),
            'company_phone' => $companyPhone,
            'company_email' => $companyEmail,
            'company_tax_id' => $companyTaxId,
            'is_tax_enabled' => EcommerceHelperFacade::isTaxEnabled(),
            'settings' => [
                'using_custom_font_for_invoice' => (bool) get_ecommerce_setting('using_custom_font_for_invoice'),
                'custom_font_family' => get_ecommerce_setting('invoice_font_family', 'DejaVu Sans'),
                'font_family' => (int) get_ecommerce_setting('using_custom_font_for_invoice', 0) == 1
                    ? get_ecommerce_setting('invoice_font_family', 'DejaVu Sans')
                    : 'DejaVu Sans',
                'enable_invoice_stamp' => get_ecommerce_setting('enable_invoice_stamp'),
                'date_format' => get_ecommerce_setting('invoice_date_format', 'F d, Y'),
            ],
        ];

        $data['settings']['font_css'] = null;

        if ($data['settings']['using_custom_font_for_invoice'] && $data['settings']['font_family']) {
            $data['settings']['font_css'] = BaseHelper::googleFonts(
                'https://fonts.googleapis.com/css2?family=' .
                urlencode($data['settings']['font_family']) .
                ':wght@400;600;700&display=swap'
            );
        }

        $language = Language::getCurrentLocale();

        $data['html_attributes'] = trim(Html::attributes([
            'lang' => $language['locale'],
        ]));

        $data['body_attributes'] = trim(Html::attributes([
            'dir' => $language['is_rtl'] ? 'rtl' : 'ltr',
        ]));

        return apply_filters('ecommerce_devis_variables', $data, $demande);
    }

    public function getDevisUrl(DemandeDevis $demande): string
    {
        return route('devis.download-pdf', $demande->id);
    }

    public function getDevisDownloadUrl(DemandeDevis $demande): string
    {
        return route('devis.download-pdf', $demande->id);
    }

    protected function getLanguageSupport(): string
    {
        $languageSupport = get_ecommerce_setting('invoice_language_support');

        if (! empty($languageSupport)) {
            return $languageSupport;
        }

        if (get_ecommerce_setting('invoice_support_arabic_language', false)) {
            return 'arabic';
        }

        if (get_ecommerce_setting('invoice_support_bangladesh_language', false)) {
            return 'bangladesh';
        }

        return '';
    }
}