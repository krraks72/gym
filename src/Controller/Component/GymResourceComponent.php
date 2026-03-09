<?php

namespace App\Controller\Component;

use Cake\Collection\Collection;
use Cake\Controller\Component;
use Cake\Database\Expression\QueryExpression;
use Cake\Datasource\ResultSetInterface;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Query\SelectQuery;
use League\Container\Exception\NotFoundException;


class GymResourceComponent extends component
{
    use LocatorAwareTrait;

    /**
     * Retrieves trainers based on the specified type.
     *
     * @param string $type The type of trainers to retrieve. Possible values: 'all', 'visible', 'hidden'.
     *                    Default value: 'all'.
     * @return \Cake\Datasource\ResultSetInterface The list of trainers that match the specified type.
     */
    public function getTrainers(string $type = 'all')
    {
        $types = [
            'all' => [],
            'visible' => ['hidden' => 0],
            'hidden' => ['hidden' => 1],
        ];

        $conditions = $types[$type] ?? [];

        return $this->fetchTable('Trainers')
            ->find()
            ->where($conditions)
            ->all();
    }

    /**
     * Retrieves courses based on the specified type.
     *
     * @param string $type The type of courses to retrieve. Possible values: 'all', 'visible', 'hidden'.
     *                            Default value: 'all'.
     * @param array $contain An array of related model names to retrieve along with the courses.
     *                            Default value: an empty array.
     * @param int $chunkSize The size of each chunk for pagination. If set to 1, no pagination is applied.
     *                            Default value: 1.
     * @return \Cake\Datasource\ResultSetInterface|array  The list of courses that match the specified type. If $chunkSize
     *                                                   is greater than 1, the courses will be paginated and returned as
     *                                                   an array of chunks.
     */
    public function getCourses(string $type = 'all', array $contain = [], int $chunkSize = 1)
    {
        $types = [
            'all' => [],
            'visible' => ['Courses.hidden' => 0],
            'hidden' => ['Courses.hidden' => 1],
        ];

        $conditions = $types[$type] ?? [];

        $courses = $this->fetchTable('Courses')
            ->find()
            ->contain($contain)
            ->where($conditions)
            ->all();

        if (!$courses->count() || $chunkSize === 1)
        {
            return $courses;
        }

        $collection = new Collection($courses);
        $chunked = $collection->chunk($chunkSize);
        return $chunked->toList();
    }

    /**
     * Retrieves plans based on the specified type and currency.
     *
     * @param string $type The type of plans to retrieve. Possible values: 'all', 'visible', 'hidden'.
     * @param mixed $currency The currency object.
     * @return \Cake\Datasource\ResultSetInterface The list of plans that match the specified type.
     */
    public function getPlans(string $type, $currency): ResultSetInterface
    {
        $types = [
            'all' => [],
            'visible' => ['hidden' => 0],
            'hidden' => ['hidden' => 1],
        ];

        $conditions = $types[$type] ?? [];

        $plans = $this->fetchTable('Plans')
            ->find()
            ->contain([
                'PlanBillingCycles' => ['BillingCycles'],
                'ItemTypes',
            ])
            ->where($conditions)
            ->all();

        foreach ($plans as $plan)
        {
            $pbcs = [];
            foreach ($plan->plan_billing_cycles as $pbc)
            {
                $pbcs[] = [
                    'text' => sprintf(
                        '%s %s %s %s %s',
                        strtoupper($currency->symbol),
                        round($pbc->price * $currency->exchange_rate, 2),
                        $currency->code,
                        '@',
                        $pbc->billing_cycle->name
                    ),
                    'value' => $pbc->id,
                    'data-currency-code' => $currency->code,
                    'data-currency-symbol' => $currency->symbol,
                    'data-pbc-price' => round($pbc->price * $currency->exchange_rate, 2),
                    'data-pbc-name' => __($pbc->billing_cycle->name),
                ];
            }
            $plan->pbcs = $pbcs;
        }

        return $plans;
    }

    /**
     * Retrieves clients based on the specified type.
     *
     * @param string $type The type of clients to retrieve. Possible values: 'all', 'active', 'inactive'.
     *                    Default value: 'all'.
     * @return \Cake\Datasource\ResultSetInterface The list of clients that match the specified type.
     */
    public function getClients(string $type = 'all')
    {
        $types = [
            'all' => [],
            'active' => ['status' => 'Active'],
            'inactive' => ['status' => 'Inactive'],
        ];

        $conditions = $types[$type] ?? [];

        return $this->fetchTable('Clients')
            ->find()
            ->where($conditions)
            ->all();
    }

    /**
     * Retrieves orders based on the specified type.
     *
     * @param string $type The type of orders to retrieve. Possible values: 'all', 'pending', 'active', 'cancelled'.
     *                    Default value: 'all'.
     * @return \Cake\Datasource\ResultSetInterface The list of orders that match the specified type.
     */
    public function getOrders(string $type = 'all')
    {
        $types = [
            'all' => [],
            'pending' => ['status' => 'Pending'],
            'active' => ['status' => 'Active'],
            'cancelled' => ['status' => 'Cancelled'],
        ];

        $conditions = $types[$type] ?? [];

        return $this->fetchTable('Orders')
            ->find()
            ->where($conditions)
            ->all();
    }

    /**
     * Retrieves invoices based on the specified type.
     *
     * @param string $type The type of invoices to retrieve. Possible values: 'all', 'paid', 'unpaid', 'cancelled'.
     *                    Default value: 'all'.
     * @return \Cake\Datasource\ResultSetInterface The list of invoices that match the specified type.
     */
    public function getInvoices(string $type = 'all')
    {
        $types = [
            'all' => [],
            'paid' => ['status' => 'Paid'],
            'unpaid' => ['status' => 'Unpaid'],
            'cancelled' => ['status' => 'Cancelled'],
        ];

        $conditions = $types[$type] ?? [];

        return $this->fetchTable('Invoices')
            ->find()
            ->where($conditions)
            ->all();
    }

    /**
     * Retrieves the total sales based on the specified type.
     *
     * @param string $type The type of sales to retrieve. Possible values: 'all', 'paid', 'unpaid', 'cancelled'.
     *                    Default value: 'all'.
     * @return string The total sales amount formatted as currency.
     *                Example: "$1000.00 USD"
     */
    public function getTotalSales($type = 'all')
    {
        $types = [
            'all' => [],
            'paid' => ['Invoices.status' => 'Paid'],
            'unpaid' => ['Invoices.status' => 'Unpaid'],
            'cancelled' => ['Invoices.status' => 'Cancelled'],
        ];

        $currency = $this->fetchTable('Currencies')->find()
            ->first();

        $invoices = $this->fetchTable('Invoices')->find()
            ->contain([
                'Currencies',
            ])
            ->where([
                $types[$type],
            ])
            ->all();

        $total_sales = 0;
        foreach ($invoices as $invoice)
        {
            $total_sales += $invoice->total / $invoice->currency->exchange_rate;
        }

        return sprintf(
            '%s %.2f %s',
            $currency->symbol ?? NULL,
            $total_sales,
            $currency->code ?? NULL,
        );
    }

    /**
     * Retrieves the details of a particular course.
     *
     * @param int $id The id of the course to retrieve.
     * @param \App\Model\Entity\Currency|null $currency The currency to use for calculating total, subtotal, and tax amounts.
     *                              If not provided, the default currency from the Currencies table will be used.
     * @return \App\Model\Entity\Course|null The course details or null if the course does not exist.
     */
    public function getCourse(int $id, $currency = null)
    {
        if (!$currency) {
            $Currencies = $this->getTableLocator()->get('Currencies');
            $currency = $Currencies->find()->first();
        }

        $Courses = $this->getTableLocator()->get('Courses');
        $course = $Courses->find()
            ->select([
                'id' => 'Courses.id',
                'name' => 'CONCAT("'. __('Class - ') .'", Courses.name)',
                'total' => 'ROUND(Courses.total * '. $currency->exchange_rate .', 2)',
                'hidden' => 'Courses.hidden',
                'subtotal' => 'ROUND((Courses.total / (1 + (Taxes.fee / 100))) * '. $currency->exchange_rate .', 2)',
                'tax' => 'ROUND(((Courses.total / (1 + (Taxes.fee / 100))) * Taxes.fee / 100) * ' . $currency->exchange_rate . ', 2)',
                'taxname' => 'Taxes.name',
                'taxabbreviation' => 'Taxes.abbreviation',
                'taxrate' => 'Taxes.fee',
                'short_description' => 'Courses.short_description',
                'description' => 'Courses.description',
                'start_date' => 'Courses.start_date',
                'end_date' => 'Courses.end_date',
                'start_time' => 'Courses.start_time',
                'duration_minutes' => 'Courses.duration_minutes',
                'days' => 'Courses.days',
                'trainer' => 'CONCAT(Trainers.firstname, Trainers.lastname)',
            ])
            ->contain([
                'Taxes',
                'Trainers',
            ])
            ->where([
                'Courses.id' => $id,
                'Courses.hidden' => 0,
            ])
            ->first();
        return $course;
    }

    /**
     * Retrieves the billing cycle details for a specific plan.
     *
     * @param int $id The ID of the plan billing cycle.
     * @param \App\Model\Entity\Currency|null $currency The currency to use for calculating prices. If not provided, the default currency will be used.
     * @return \App\Model\Entity\PlanBillingCycle The billing cycle details for the specified plan.
     */
    public function getPlanBillingCycle(int $id, $currency = null)
    {
        if (!$currency) {
            $Currencies = $this->getTableLocator()->get('Currencies');
            $currency = $Currencies->find()->first();
        }

        $PlanBillingCycles = $this->getTableLocator()->get('PlanBillingCycles');

        $planBillingCycle = $PlanBillingCycles->find()
            ->select([
                'id' => 'PlanBillingCycles.id',
                'name' => 'CONCAT("'. __('Plan - ') .'", Plans.name)',
                'total' => 'ROUND(PlanBillingCycles.price * '. $currency->exchange_rate .', 2)',
                'hidden' => 'Plans.hidden',
                'subtotal' => 'ROUND((PlanBillingCycles.price / (1 + (Taxes.fee / 100))) * '. $currency->exchange_rate .', 2)',
                'tax' => 'ROUND(((PlanBillingCycles.price / (1 + (Taxes.fee / 100))) * Taxes.fee / 100) * ' . $currency->exchange_rate . ', 2)',
                'taxname' => 'Taxes.name',
                'taxabbreviation' => 'Taxes.abbreviation',
                'taxrate' => 'Taxes.fee',
                'plan_id' => 'Plans.id',
                'short_description' => 'Plans.short_description',
                'description' => 'Plans.description',
                'billing_cycle' => 'BillingCycles.name',
            ])
            ->contain([
                'Plans' => [
                    'Taxes',
                ],
                'BillingCycles',
            ])
            ->where([
                'PlanBillingCycles.id' => $id,
                'Plans.hidden' => 0,
            ])
            ->first();

        if (!$planBillingCycle) return null;

        $pbcs = $PlanBillingCycles->find()
            ->select([
                'id' => 'PlanBillingCycles.id',
                'name' => 'CONCAT("'. __('Plan - ') .'", Plans.name)',
                'total' => 'ROUND(PlanBillingCycles.price * '. $currency->exchange_rate .', 2)',
                'hidden' => 'Plans.hidden',
                'subtotal' => 'ROUND((PlanBillingCycles.price / (1 + (Taxes.fee / 100))) * '. $currency->exchange_rate .', 2)',
                'tax' => 'ROUND(((PlanBillingCycles.price / (1 + (Taxes.fee / 100))) * Taxes.fee / 100) * ' . $currency->exchange_rate . ', 2)',
                'taxname' => 'Taxes.name',
                'taxabbreviation' => 'Taxes.abbreviation',
                'taxrate' => 'Taxes.fee',
                'plan_id' => 'Plans.id',
            ])
            ->contain([
                'Plans' => [
                    'Taxes',
                ],
                'BillingCycles',
            ])
            ->where([
                'PlanBillingCycles.plan_id' => $planBillingCycle->plan_id,
                'Plans.hidden' => 0,
            ])
            ->all();

        $planBillingCycle->pbcs = $pbcs;

        return $planBillingCycle;
    }

    /**
     * Retrieves a product based on the specified type and ID.
     *
     * @param int $type The type of the product. Can be an ID representing a Course, Plan, or Product.
     * @param int $id The ID of the product.
     * @param \App\Model\Entity\Currency $currency The currency in which the product price should be returned.
     * @return mixed The product data. Returns null if the product type is not supported.
     */
    public function getProduct(int $type, int $id, $currency)
    {
        $ItemTypes = $this->getTableLocator()->get('ItemTypes');
        $item_type = $ItemTypes->find()
            ->where(['id' => $type])
            ->first();

        $product = null;

        if ($item_type->name == 'Course')
        {
            $product = $this->getCourse($id, $currency);
        }

        if ($item_type->name == 'Plan')
        {
            $product = $this->getPlanBillingCycle($id, $currency);
        }

        if ($item_type->name == 'Product')
        {
            // todo - code here...
        }

        return $product;
    }

    /**
     * Process the products data and calculate the total, sub total, and tax total.
     *
     * @param array $products The list of products to process.
     * @param int $currency_id The ID of the currency to use for calculations.
     * @return object The processed products data, including the list of products, total, sub total, tax total, and currency object.
     */
    public function processProductsData($products, $currency_id): object
    {
        $_products = [];
        $total = $sub_total = $tax_total = 0;

        $Currencies = $this->getTableLocator()->get('Currencies');
        $currency = $Currencies->find()
            ->select([
                'id',
                'name',
                'code',
                'symbol',
                'hidden',
                'exchange_rate'
            ])
            ->where(['id' => $currency_id])
            ->first();

        $ItemTypes = $this->getTableLocator()->get('ItemTypes');

        foreach ($products as $product)
        {
            $item_type = $ItemTypes->get($product['type']);

            if ($item_type->name == 'Course')
            {
                $courses = $this->getTableLocator()->get('Courses');
                $item = $courses->find()
                    ->select([
                        'id' => 'Courses.id',
                        'name' => 'Courses.name',
                        'total' => 'ROUND(Courses.total * '. $currency->exchange_rate .', 2)',
                        'hidden' => 'Courses.hidden',
                        'subtotal' => 'ROUND((Courses.total / (1 + (t.fee / 100))) * '. $currency->exchange_rate .', 2)',
                        'tax' => 'ROUND(((Courses.total / (1 + (t.fee / 100))) * t.fee / 100) * ' . $currency->exchange_rate . ', 2)',
                        'taxrate' => 't.fee',
                    ])
                    ->leftJoin(
                        ['t' => 'taxes'],
                        ['Courses.tax_id = t.id'],
                    )
                    ->where(['Courses.id' => $product['id']])
                    ->first();

                if ($item)
                {
                    $_products[] = [
                        'id' => $item->id,
                        'type' => $product['type'],
                        'product' => $item,
                    ];

                    $total += $item->total;
                    $sub_total += $item->subtotal;
                    $tax_total += $item->tax;
                }
            }

            if ($item_type->name == 'Plan')
            {
                $planBillingCycles = $this->getTableLocator()->get('PlanBillingCycles');
                $item = $planBillingCycles->find()
                    ->select([
                        'id' => 'PlanBillingCycles.id',
                        'name' => 'CONCAT(p.name, " - ", bc.name)',
                        'subtotal' => 'ROUND((PlanBillingCycles.price / (1 + (t.fee / 100))) * '. $currency->exchange_rate .', 2)',
                        'tax' => 'ROUND(((PlanBillingCycles.price / (1 + (t.fee / 100))) * t.fee / 100) * ' . $currency->exchange_rate . ', 2)',
                        'total' => 'ROUND(PlanBillingCycles.price * '. $currency->exchange_rate .', 2)',
                        'taxrate' => 't.fee',
                    ])
                    ->leftJoin(
                        ['p' => 'plans'],
                        ['PlanBillingCycles.plan_id = p.id']
                    )
                    ->leftJoin(
                        ['t' => 'taxes'],
                        ['p.tax_id = t.id']
                    )
                    ->leftJoin(
                        ['bc' => 'billing_cycles'],
                        ['PlanBillingCycles.billing_cycle_id = bc.id']
                    )
                    ->where([
                        'PlanBillingCycles.id' => $product['id']
                    ])
                    ->first();

                if ($item)
                {
                    $_products[] = [
                        'id' => $item->id,
                        'type' => $product['type'],
                        'product' => $item,
                    ];

                    $total += $item->total;
                    $sub_total += $item->subtotal;
                    $tax_total += $item->tax;
                }
            }
        }

        return (object)[
                'products' => $_products,
                'total' => round($total, 2),
                'sub_total' => round($sub_total, 2),
                'tax_total' => round($tax_total, 2),
                'currency' => $currency,
            ];
    }

    /**
     * Determines if multi-purchase is enabled for the specified item type.
     *
     * @param int $item_type_id The ID of the item type.
     * @return bool Returns true if multi-purchase is enabled for the specified item type, otherwise returns false.
     */
    public function multiPurchaseStatus(int $item_type_id): bool
    {
        $ItemTypes = $this->getTableLocator()->get('ItemTypes');
        $item_type = $ItemTypes->find()
            ->where(['id' => $item_type_id])
            ->first();

        $format_service_name = sprintf('multi_%s_purchase', $item_type->name);

        $ServicesStatus = $this->getTableLocator()->get('ServicesStatus');
        $service_status = $ServicesStatus->find()
            ->where([
                'name' => $format_service_name,
            ])
            ->first();

        return $service_status->status;
    }

    /**
     * Retrieves payment methods based on the specified type.
     *
     * @param string $type The type of payment methods to retrieve. Possible values: 'all', 'active', 'inactive'.
     *                    Default value: 'all'.
     * @return \Cake\Datasource\ResultSetInterface The list of payment methods that match the specified type.
     */
    public function getPaymentMethods(string $type = 'all')
    {
        $types = [
            'all' => [],
            'active' => ['status' => 1],
            'inactive' => ['status' => 0],
        ];

        $conditions = $types[$type] ?? [];

        return $this->fetchTable('PaymentMethods')
            ->find()
            ->where($conditions)
            ->all();
    }

    /**
     * Matches the count of products in the given array that have the same type as the specified product.
     *
     * @param array $products The array of products to be matched against.
     * @param array $product The product whose type will be matched against.
     * @return int The count of products in the $products array that have the same type as the $product.
     */
    public function matchProductCount(array $products, array $product): int
    {
        $ItemTypes = $this->getTableLocator()->get('ItemTypes');
        $item_type = $ItemTypes->get($product['type']);

        $_product = ($item_type->name == 'Course')
            ? $product
            : ['type' => $product['type']];

        $collection = new Collection($products);
        return $collection->match($_product)->count();
    }

    public function calculateTotalPrice($products, $currencyEntity)
    {
        if (!count($products)) throw new \Exception('Empty values in order');

        $itemTypes = $this->getTableLocator()->get('ItemTypes');
        $courses = $this->getTableLocator()->get('Courses');
        $planBillingCycles = $this->getTableLocator()->get('PlanBillingCycles');

        $total = $sub_total = $tax_total = 0;

        foreach ($products as $product)
        {
            $item_type = $itemTypes->get($product['type']);

            if ($item_type->name == 'Course')
            {
                $item = $courses->find()
                    ->select([
                        'id' => 'Courses.id',
                        'name' => 'Courses.name',
                        'total' => 'ROUND(Courses.total * '. $currencyEntity->exchange_rate .', 2)',
                        'hidden' => 'Courses.hidden',
                        'subtotal' => 'ROUND((Courses.total / (1 + (t.fee / 100))) * '. $currencyEntity->exchange_rate .', 2)',
                        'tax' => 'ROUND(((Courses.total / (1 + (t.fee / 100))) * t.fee / 100) * ' . $currencyEntity->exchange_rate . ', 2)',
                        'taxrate' => 't.fee',
                    ])
                    ->leftJoin(
                        ['t' => 'taxes'],
                        ['Courses.tax_id = t.id'],
                    )
                    ->where(['Courses.id' => $product['id']])
                    ->first();

                if ($item)
                {
                    $total += $item->total;
                    $sub_total += $item->subtotal;
                    $tax_total += $item->tax;
                }
            }

            if ($item_type->name == 'Plan')
            {
                $item = $planBillingCycles->find()
                    ->select([
                        'id' => 'PlanBillingCycles.id',
                        'name' => 'CONCAT(p.name, " - ", bc.name)',
                        'subtotal' => 'ROUND((PlanBillingCycles.price / (1 + (t.fee / 100))) * '. $currencyEntity->exchange_rate .', 2)',
                        'tax' => 'ROUND(((PlanBillingCycles.price / (1 + (t.fee / 100))) * t.fee / 100) * ' . $currencyEntity->exchange_rate . ', 2)',
                        'total' => 'ROUND(PlanBillingCycles.price * '. $currencyEntity->exchange_rate .', 2)',
                        'taxrate' => 't.fee',
                    ])
                    ->leftJoin(
                        ['p' => 'plans'],
                        ['PlanBillingCycles.plan_id = p.id']
                    )
                    ->leftJoin(
                        ['t' => 'taxes'],
                        ['p.tax_id = t.id']
                    )
                    ->leftJoin(
                        ['bc' => 'billing_cycles'],
                        ['PlanBillingCycles.billing_cycle_id = bc.id']
                    )
                    ->where([
                        'PlanBillingCycles.id' => $product['id']
                    ])
                    ->first();

                if ($item)
                {
                    $total += $item->total;
                    $sub_total += $item->subtotal;
                    $tax_total += $item->tax;
                }
            }
        }

        return (object)[
            'total' => round($total, 2),
            'sub_total' => round($sub_total, 2),
            'tax_total' => round($tax_total, 2),
        ];
    }
}
