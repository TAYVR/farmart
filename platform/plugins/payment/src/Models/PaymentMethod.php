<?php

namespace Botble\Payment\Models;

use Botble\Base\Models\BaseModel;

class PaymentMethod extends BaseModel
{
    protected $table = 'payment_methods';

    protected $fillable = [
        'name',
        'rib',
        'discription',
    ];


}
