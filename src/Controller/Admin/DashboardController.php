<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController;

class DashboardController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setTemplatePath('app/admin');
    }

    public function dashboard()
    {
        $this->Authorization->skipAuthorization();

        $clients = $this->GymResource->getClients();
        $orders = $this->GymResource->getOrders();
        $invoices = $this->GymResource->getInvoices();
        $totalSales = $this->GymResource->getTotalSales('paid');
        $taxesCount = $this->request->getAttribute('Taxes.count');
        $currenciesCount = $this->request->getAttribute('Currencies.count');
        $documentTypesCount = $this->request->getAttribute('DocumentTypes.count');

        $this->set(compact(
            'clients',
            'orders',
            'invoices',
            'totalSales',
            'taxesCount',
            'currenciesCount',
            'documentTypesCount',
        ));
    }
}
