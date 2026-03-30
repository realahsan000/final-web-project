<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Salesman;
use App\Models\SalesmanPurchase;
use App\Models\SalesmanPayment;
use App\Models\Reagent;

class SalesmanSeeder extends Seeder
{
    public function run(): void
    {
        // Get an admin user id for recorded_by (fallback to 1)
        $userId = \App\Models\User::first()->id ?? 1;

        // Get some existing reagents (if any)
        $reagents = Reagent::take(5)->get();

        $salesmenData = [
            [
                'name' => 'Ahmed Supplies',
                'phone' => '0300-1234567',
                'company_name' => 'Ahmed Medical Traders',
                'purchases' => [
                    ['desc' => 'CBC Reagent Kit', 'qty' => 10, 'price' => 2500, 'date' => '2026-02-15'],
                    ['desc' => 'Urine Test Strips (Box)', 'qty' => 5, 'price' => 1000, 'date' => '2026-03-01'],
                ],
                'payments' => [
                    ['amount' => 20000, 'date' => '2026-03-05', 'method' => 'Cash'],
                ],
            ],
            [
                'name' => 'Bilal Traders',
                'phone' => '0311-9876543',
                'company_name' => 'Bilal Lab Equipment Co.',
                'purchases' => [
                    ['desc' => 'Blood Collection Tubes (Pack)', 'qty' => 20, 'price' => 1750, 'date' => '2026-02-20'],
                ],
                'payments' => [
                    ['amount' => 35000, 'date' => '2026-03-10', 'method' => 'Bank Transfer'],
                ],
            ],
            [
                'name' => 'Farhan Reagents',
                'phone' => '0321-5551234',
                'company_name' => 'Farhan Chemical Solutions',
                'purchases' => [
                    ['desc' => 'Liver Function Test Reagent', 'qty' => 15, 'price' => 3000, 'date' => '2026-01-20'],
                    ['desc' => 'HbA1c Test Cartridge', 'qty' => 8, 'price' => 3750, 'date' => '2026-02-28'],
                ],
                'payments' => [
                    ['amount' => 30000, 'date' => '2026-02-25', 'method' => 'Cheque', 'ref' => 'CHQ-4420'],
                    ['amount' => 15000, 'date' => '2026-03-12', 'method' => 'Cash'],
                ],
            ],
            [
                'name' => 'Kamran Medical',
                'phone' => '0333-7778888',
                'company_name' => 'Kamran Health Supplies',
                'purchases' => [
                    ['desc' => 'Lancets (500 pcs Box)', 'qty' => 3, 'price' => 4000, 'date' => '2026-03-01'],
                    ['desc' => 'Micropipette Tips', 'qty' => 5, 'price' => 2600, 'date' => '2026-03-10'],
                ],
                'payments' => [
                    ['amount' => 10000, 'date' => '2026-03-15', 'method' => 'Cash'],
                ],
            ],
            [
                'name' => 'Zubair Lab Store',
                'phone' => '0345-6669999',
                'company_name' => 'Zubair Scientific Pvt Ltd',
                'purchases' => [
                    ['desc' => 'Chemical Reagent Set', 'qty' => 6, 'price' => 5000, 'date' => '2026-02-10'],
                    ['desc' => 'Gloves (Latex, Box)', 'qty' => 10, 'price' => 3000, 'date' => '2026-03-05'],
                ],
                'payments' => [
                    ['amount' => 30000, 'date' => '2026-02-28', 'method' => 'Bank Transfer'],
                    ['amount' => 30000, 'date' => '2026-03-14', 'method' => 'Cash'],
                ],
            ],
        ];

        foreach ($salesmenData as $idx => $data) {
            $salesman = Salesman::create([
                'name'         => $data['name'],
                'phone'        => $data['phone'],
                'company_name' => $data['company_name'],
                'total_due'    => 0,
                'is_active'    => true,
            ]);

            $totalPurchases = 0;
            foreach ($data['purchases'] as $pi => $p) {
                $total = $p['qty'] * $p['price'];
                $totalPurchases += $total;

                SalesmanPurchase::create([
                    'salesman_id'      => $salesman->id,
                    'reagent_id'       => $reagents->get($pi)?->id ?? null,
                    'item_description' => $p['desc'],
                    'quantity'         => $p['qty'],
                    'unit_price'       => $p['price'],
                    'total_price'      => $total,
                    'purchase_date'    => $p['date'],
                    'recorded_by'      => $userId,
                ]);
            }

            $totalPayments = 0;
            foreach ($data['payments'] as $pay) {
                $totalPayments += $pay['amount'];
                SalesmanPayment::create([
                    'salesman_id'      => $salesman->id,
                    'amount'           => $pay['amount'],
                    'payment_date'     => $pay['date'],
                    'payment_method'   => $pay['method'],
                    'reference_number' => $pay['ref'] ?? null,
                    'recorded_by'      => $userId,
                ]);
            }

            $salesman->update(['total_due' => max(0, $totalPurchases - $totalPayments)]);
        }
    }
}
