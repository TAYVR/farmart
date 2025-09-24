<?php

namespace Botble\Ecommerce\Models\Devis;

use Botble\Base\Models\BaseModel;
use Botble\Ecommerce\Models\Customer;

class DemandeDevis extends BaseModel
{
    protected $table = 'demande_devis';

    protected $fillable = [
        'product_id','customer_id','devis_path','total_montant','remis'
    ];

    /**
     * One Devis has one info record (customer/company details).
     */
    public function demandeInfo()
    {
        return $this->hasOne(DemandeInfo::class, 'demande_devis_id');
    }


    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id')->withDefault();
    }

    /**
     * One Devis can have many product lines.
     */
    public function products()
    {
        return $this->hasMany(ProductDevis::class, 'demande_devis_id');
    }
}
