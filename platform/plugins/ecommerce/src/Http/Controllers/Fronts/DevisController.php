<?php

namespace Botble\Ecommerce\Http\Controllers\Fronts;

use Botble\Base\Http\Controllers\BaseController;
use Botble\Ecommerce\Facades\Cart;
use Botble\Ecommerce\Facades\EcommerceHelper;
use Botble\Ecommerce\Models\Devis\DemandeDevis;
use Botble\Ecommerce\Models\Devis\DemandeInfo;
use Botble\Ecommerce\Models\Product;
use Botble\Ecommerce\Models\Devis\ProductDevis;
use Botble\Ecommerce\Repositories\Interfaces\ProductInterface;
use Botble\SeoHelper\Facades\SeoHelper;
use Botble\Theme\Facades\Theme;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Botble\Ecommerce\AdsTracking\FacebookPixel;
use Botble\Ecommerce\AdsTracking\GoogleTagManager;
use Botble\Ecommerce\Enums\DiscountTypeEnum;
use Botble\Ecommerce\Facades\OrderHelper;
use Botble\Ecommerce\Http\Requests\CartRequest;
use Botble\Ecommerce\Http\Requests\UpdateCartRequest;
use Botble\Ecommerce\Models\Discount;
use Botble\Ecommerce\Services\HandleApplyCouponService;
use Botble\Ecommerce\Services\HandleApplyPromotionsService;
use Exception;
use Illuminate\Support\Facades\Route;
use Throwable;

class DevisController extends BaseController
{
    public function store(Request $request)
    {
        // dd($request->all());
        // die();
        // 1. Validate form data
        $validated = $request->validate([
            'address.name' => 'required|string|max:255',
            'address.email' => 'required|email|max:255',
            'address.phone' => 'nullable|string|max:50',
            'address.country' => 'required|string|max:100',
            'address.state' => 'required|string|max:100',
            'address.city' => 'required|string|max:100',
            'address.address' => 'required|string|max:255',

            'tax_information.company_name' => 'nullable|string|max:255',
            'tax_information.company_address' => 'nullable|string|max:255',
            'tax_information.company_tax_code' => 'nullable|string|max:100',
            'tax_information.company_email' => 'nullable|email|max:255',

            'product_id'   => 'required|array',
            'product_id.*' => 'exists:ec_products,id',
            'quantity'     => 'required|array',
            'quantity.*'   => 'integer|min:1',
        ]);




        // 2. Create demande_devis
        $demandeDevis = DemandeDevis::create([
            'customer_id'=>$request->customer_id ?? NULL,
        ]);

        // 3. Save demande_info
        $info = new DemandeInfo([
            'full_name'            => $validated['address']['name'],
            'email'           => $validated['address']['email'],
            'phone'           => $validated['address']['phone'] ?? null,
            'country'         => $validated['address']['country'],
            'state'           => $validated['address']['state'],
            'city'            => $validated['address']['city'],
            'address'         => $validated['address']['address'],

            'company_name'    => $validated['tax_information']['company_name'] ?? null,
            'company_address' => $validated['tax_information']['company_address'] ?? null,
            'company_tax_code'=> $validated['tax_information']['company_tax_code'] ?? null,
            'company_email'   => $validated['tax_information']['company_email'] ?? null,
        ]);
        $demandeDevis->demandeInfo()->save($info);

        $total=0;
        // 4. Save product devis
        foreach ($validated['product_id'] as $index => $productId) {
            $qte = $validated['quantity'][$index] ?? 1;

            $product = Product::findOrFail($productId);
            $prixInit = $product->sale_price ? $product->sale_price : $product->price;
            $prixTotal = $prixInit * $qte;

            ProductDevis::create([
                'demande_devis_id' => $demandeDevis->id,
                'product_id'       => $productId,
                'qte'              => $qte,
                'prix_init'        => $prixInit,
                'prix_total'       => $prixTotal,
            ]);

            $total += $prixTotal;
        }

        $demandeDevis->total_montant=$total;
        $demandeDevis->save();
        // kahs nzid route thanks page
        return redirect()->back()->with('success', 'Votre demande de devis a été envoyée avec succès.');
    }


    public function index()
    {

        $promotionDiscountAmount = 0;
        $couponDiscountAmount = 0;

        $products = new Collection();
        $crossSellProducts = new Collection();

        if (Cart::instance('cart')->isNotEmpty()) {
            [$products, $promotionDiscountAmount, $couponDiscountAmount] = $this->getCartData();

            $crossSellProducts = get_cart_cross_sale_products(
                $products->pluck('original_product.id')->all(),
                (int) theme_option('number_of_cross_sale_product', 4)
            ) ?: new Collection();
        }

        $title = __('Shopping Cart');

        SeoHelper::setTitle(theme_option('ecommerce_cart_seo_title') ?: $title)
            ->setDescription(theme_option('ecommerce_cart_seo_description'));

        Theme::breadcrumb()->add($title, route('public.cart'));

        app(GoogleTagManager::class)->viewCart();

        return Theme::scope(
            'ecommerce.cart',
            compact('user'),
            'plugins/ecommerce::themes.demande-devis'
        )->render();
    }




}
