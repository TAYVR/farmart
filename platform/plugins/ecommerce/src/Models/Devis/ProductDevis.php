<?php

namespace Botble\Ecommerce\Models\Devis;

use Botble\Base\Models\BaseModel;
use Botble\Ecommerce\Models\Product;

class ProductDevis extends BaseModel
{
    protected $table = 'product_devis';

    protected $fillable = [
        'demande_devis_id',
        'product_id',
        'qte',
        'prix_init',
        'prix_total',
    ];

    /**
     * Belongs to one devis request.
     */
    public function devis()
    {
        return $this->belongsTo(DemandeDevis::class, 'demande_devis_id');
    }

    /**
     * Belongs to a product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
