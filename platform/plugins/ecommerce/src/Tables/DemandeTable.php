<?php

namespace Botble\Ecommerce\Tables;

use Botble\Base\Facades\Html;
use Botble\Ecommerce\Models\Devis\DemandeDevis;
use Botble\Ecommerce\Tables\Formatters\PriceFormatter;
use Botble\Table\Abstracts\TableAbstract;
use Botble\Table\Actions\DeleteAction;
use Botble\Table\BulkActions\DeleteBulkAction;
use Botble\Table\Columns\Column;
use Botble\Table\Columns\CreatedAtColumn;
use Botble\Table\Columns\IdColumn;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class DemandeTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(DemandeDevis::class)
            ->addActions([
                DeleteAction::make()->route('orders.destroy'),
            ]);
    }

    public function ajax(): JsonResponse
    {
        $data = $this->table
            ->eloquent($this->query())
            ->formatColumn('total_montant', PriceFormatter::class)
            ->editColumn('customer_name', function (DemandeDevis $item) {
                if ($item->customer_id && $item->customer) {
                    return e($item->customer->name);
                }
                return $item->demandeInfo?->full_name ?: $item->demandeInfo?->company_name ?: '&mdash;';
            })
            ->editColumn('customer_email', fn(DemandeDevis $item) => $item->demandeInfo?->email ?: $item->demandeInfo?->company_email ?: '&mdash;')
            ->editColumn('customer_phone', fn(DemandeDevis $item) => $item->demandeInfo?->phone ?: '&mdash;')
            ->editColumn('country', fn(DemandeDevis $item) => $item->demandeInfo?->country ?: '&mdash;')
            ->editColumn('state', fn(DemandeDevis $item) => $item->demandeInfo?->state ?: '&mdash;')
            ->editColumn('city', fn(DemandeDevis $item) => $item->demandeInfo?->city ?: '&mdash;')
            ->editColumn('address', fn(DemandeDevis $item) => $item->demandeInfo?->address ?: '&mdash;')
            ->editColumn('company_name', fn(DemandeDevis $item) => $item->demandeInfo?->company_name ?: '&mdash;')
            ->editColumn('company_address', fn(DemandeDevis $item) => $item->demandeInfo?->company_address ?: '&mdash;')
            ->editColumn('company_tax_code', fn(DemandeDevis $item) => $item->demandeInfo?->company_tax_code ?: '&mdash;')
            ->editColumn('company_email', fn(DemandeDevis $item) => $item->demandeInfo?->company_email ?: '&mdash;')
            ->editColumn('remis', fn(DemandeDevis $item) => $item->remis ? $item->remis . ' %' : '&mdash;');

        $data = $data->filter(fn($query) => $this->filterOrders($query));

        return $this->toJson($data);
    }

    public function query(): Relation|Builder|QueryBuilder
    {
        return $this->getModel()
            ->query()
            ->with(['demandeInfo', 'customer'])
            ->select([
                'id',
                'customer_id',
                'total_montant',
                'remis',
                'created_at',
            ]);
    }

    public function columns(): array
    {
        return [
            IdColumn::make(),

            Column::make('customer_name')->title(trans('plugins/ecommerce::ecommerce.customer_name'))->alignStart()->orderable(false),
            Column::make('customer_email')->title(trans('plugins/ecommerce::ecommerce.customer_email'))->alignStart()->orderable(false),
            Column::make('customer_phone')->title(trans('plugins/ecommerce::ecommerce.customer_phone'))->orderable(false),

            Column::make('country')->title(trans('plugins/ecommerce::ecommerce.country'))->orderable(false),
            Column::make('state')->title(trans('plugins/ecommerce::ecommerce.state'))->orderable(false),
            Column::make('city')->title(trans('plugins/ecommerce::ecommerce.city'))->orderable(false),
            Column::make('address')->title(trans('plugins/ecommerce::ecommerce.address'))->orderable(false),

            Column::make('company_name')->title(trans('plugins/ecommerce::ecommerce.company_name'))->orderable(false),
            Column::make('company_address')->title(trans('plugins/ecommerce::ecommerce.company_address'))->orderable(false),
            Column::make('company_tax_code')->title(trans('plugins/ecommerce::ecommerce.company_tax_code'))->orderable(false),
            Column::make('company_email')->title(trans('plugins/ecommerce::ecommerce.company_email'))->orderable(false),

            Column::formatted('total_montant')->title(trans('plugins/ecommerce::order.amount'))->orderable(false),
            Column::make('remis')->title(trans('plugins/ecommerce::order.discount'))->orderable(false),

            CreatedAtColumn::make(),
        ];
    }

    // public function buttons(): array
    // {
    //     return $this->addCreateButton(route('orders.create'), 'orders.create');
    // }

    // public function bulkActions(): array
    // {
    //     return [];
    // }

    // public function getBulkChanges(): array
    // {
    //     return [
    //         'created_at' => [
    //             'title' => trans('core/base::tables.created_at'),
    //             'type' => 'datePicker',
    //         ],
    //     ];
    // }

    public function getFilters(): array
    {
        $filters = parent::getFilters();

        return array_merge($filters, [
            'customer_name' => ['title' => trans('plugins/ecommerce::ecommerce.customer_name'), 'type' => 'text'],
            'customer_email' => ['title' => trans('plugins/ecommerce::ecommerce.customer_email'), 'type' => 'text'],
            'customer_phone' => ['title' => trans('plugins/ecommerce::ecommerce.customer_phone'), 'type' => 'text'],
            'country' => ['title' => trans('plugins/ecommerce::ecommerce.country'), 'type' => 'text'],
            'state' => ['title' => trans('plugins/ecommerce::ecommerce.state'), 'type' => 'text'],
            'city' => ['title' => trans('plugins/ecommerce::ecommerce.city'), 'type' => 'text'],
            'company_name' => ['title' => trans('plugins/ecommerce::ecommerce.company_name'), 'type' => 'text'],
            'company_email' => ['title' => trans('plugins/ecommerce::ecommerce.company_email'), 'type' => 'text'],
            'total_montant' => ['title' => trans('plugins/ecommerce::order.amount'), 'type' => 'number'],
        ]);
    }

    public function renderTable($data = [], $mergeData = []): View|Factory|Response
    {
        if ($this->isEmpty()) {
            return view('plugins/ecommerce::orders.intro');
        }

        return parent::renderTable($data, $mergeData);
    }

    // public function getDefaultButtons(): array
    // {
    //     return array_unique(array_merge(['export'], parent::getDefaultButtons()));
    // }

    protected function filterOrders($query): Builder|QueryBuilder|Relation
    {
        if ($keyword = $this->request->input('search.value')) {
            $keyword = '%' . $keyword . '%';

            return $query->whereHas('demandeInfo', function ($subQuery) use ($keyword) {
                $subQuery->where('full_name', 'LIKE', $keyword)
                    ->orWhere('email', 'LIKE', $keyword)
                    ->orWhere('phone', 'LIKE', $keyword)
                    ->orWhere('company_name', 'LIKE', $keyword)
                    ->orWhere('company_email', 'LIKE', $keyword)
                    ->orWhere('country', 'LIKE', $keyword)
                    ->orWhere('state', 'LIKE', $keyword)
                    ->orWhere('city', 'LIKE', $keyword)
                    ->orWhere('address', 'LIKE', $keyword)
                    ->orWhere('company_address', 'LIKE', $keyword)
                    ->orWhere('company_tax_code', 'LIKE', $keyword);
            })->orWhereHas('customer', function ($subQuery) use ($keyword) {
                $subQuery->where('name', 'LIKE', $keyword)
                    ->orWhere('email', 'LIKE', $keyword);
            });
        }

        return $query;
    }
}
