<?php

namespace Botble\Ecommerce\Http\Controllers;

use Botble\Ecommerce\Tables\DemandeTable;
use Botble\Base\Http\Controllers\BaseController;

class DemandeController extends BaseController
{
    public function index(DemandeTable $dataTable)
    {
        $this->pageTitle(trans('plugins/ecommerce::devis.menu'));

        return $dataTable->renderTable();
    }
}
