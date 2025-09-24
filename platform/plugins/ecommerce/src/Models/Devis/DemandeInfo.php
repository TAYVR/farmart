<?php

namespace Botble\Ecommerce\Models\Devis;

use Botble\Base\Models\BaseModel;

class DemandeInfo extends BaseModel
{
    protected $table = 'demande_info';

    protected $fillable = [
        'demande_devis_id',
        'full_name',
        'email',
        'phone',
        'country',
        'state',
        'city',
        'address',
        'company_name',
        'company_address',
        'company_tax_code',
        'company_email',
    ];

    /**
     * Belongs to one devis request.
     */
    public function devis()
    {
        return $this->belongsTo(DemandeDevis::class, 'demande_devis_id');
    }
}
