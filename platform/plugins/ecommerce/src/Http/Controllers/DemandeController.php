<?php

namespace Botble\Ecommerce\Http\Controllers;

use Botble\Ecommerce\Models\Devis\DemandeDevis;
use Botble\Ecommerce\Models\Devis\ProductDevis;
use Botble\Ecommerce\Supports\DevisHelper;
use Botble\Ecommerce\Tables\DemandeTable;
use Botble\Base\Http\Controllers\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DemandeController extends BaseController
{
    public function index(DemandeTable $dataTable)
    {
        $this->pageTitle(trans('plugins/ecommerce::devis.menu'));

        return $dataTable->renderTable();
    }

    // Add this new method
    public function productDevis($id) // This should match your route parameter {id}
    {
        $demande = DemandeDevis::with(['products', 'products.product', 'demandeInfo', 'customer'])
            ->findOrFail($id);

        $this->pageTitle(trans('plugins/ecommerce::devis.product_devis') . ' #' . $demande->id);

        return view('plugins/ecommerce::devis.product-devis', compact('demande'));
    }
    public function getProducts(Request $request, $id): JsonResponse
    {
        $demande = DemandeDevis::with(['products', 'products.product'])->findOrFail($id);

        $products = $demande->products->map(function ($productDevis) {
            return [
                'product_name' => $productDevis->product->name ?? 'N/A',
                'quantity' => $productDevis->qte,
                'unit_price' => format_price($productDevis->prix_init),
                'total_price' => format_price($productDevis->prix_total),
                'sku' => $productDevis->product->sku ?? 'N/A',
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $products,
                'demande_id' => $demande->id,
                'total_amount' => format_price($demande->total_montant),
                'discount' => $demande->remis ? $demande->remis . ' %' : '0 %',
            ]
        ]);
    }


    public function updateProductDevis(Request $request, $id): JsonResponse
    {
        try {
            $demande = DemandeDevis::findOrFail($id);
            $productsData = $request->input('products', []);

            $totalMontant = 0;

            foreach ($productsData as $productId => $productData) {
                $productDevis = ProductDevis::where('id', $productId)
                    ->where('demande_devis_id', $id)
                    ->first();

                if ($productDevis) {
                    $prixInit = (float) $productData['prix_init'];
                    $qte = (int) $productData['qte'];
                    $prixTotal = $prixInit * $qte;

                    $productDevis->update([
                        'prix_init' => $prixInit,
                        'prix_total' => $prixTotal,
                    ]);

                    $totalMontant += $prixTotal;
                }
            }

            // Update the total montant in the main demande
            $demande->update([
                'total_montant' => $totalMontant,
            ]);

            $response = [
                'success' => true,
                'message' => trans('plugins/ecommerce::devis.save_success'),
                'data' => [
                    'total_montant' => format_price($totalMontant),
                ]
            ];

            // Generate PDF if requested
            if ($request->input('generate_pdf') == '1') {
                $devisHelper = new DevisHelper();
                $pdfUrl = $devisHelper->generateDevis($demande);
                $response['pdf_url'] = route('devis.download-pdf', $demande->id);
                $response['message'] = trans('plugins/ecommerce::devis.pdf_generated');
            }

            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => trans('plugins/ecommerce::devis.save_error') . ': ' . $e->getMessage(),
            ], 500);
        }
    }

    // Add PDF download route
    public function downloadDevisPdf($id)
    {
        try {
            $demande = DemandeDevis::findOrFail($id);
            $devisHelper = new DevisHelper();

            return $devisHelper->downloadDevis($demande);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error generating PDF: ' . $e->getMessage());
        }
    }

}