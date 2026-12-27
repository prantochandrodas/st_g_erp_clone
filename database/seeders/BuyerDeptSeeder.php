<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class BuyerDeptSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'buyer_depts',
        'model' => 'BuyerDept',
        'title' => 'Buyer Department',
        'children' => [
        ],
        'fields' => [
            'pbuyer_id' => [
                'label' => 'Buyer',
                'type' => 'select',
                'required' => false,
                'options' => 'pbuyers',
            ],
            'no' => [
                'label' => 'Dept No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Buyer Dept.',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'dept_code' => [
                'label' => 'Dept. Code',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'acc_holder_id' => [
                'label' => 'A/C Holder',
                'type' => 'select',
                'required' => false,
                'options' => 'acc_holders',
            ],
            'is_active' => [
                'label' => 'Active',
                'type' => 'bool',
                'required' => false,
                'options' => null,
            ],
        ],
    ];

    public function run(): void
    {
        $this->seedRows('buyer_depts', [
            0 => [
                'pbuyer_id' => 'K-MART · 6760487',
                'no' => '77',
                'name' => 'BOYS',
                'acc_holder_id' => 'Ratan Kanti Kar',
                'is_active' => 'Yes',
            ],
            1 => [
                'pbuyer_id' => 'K-MART · 6760487',
                'no' => '76',
                'name' => 'KIDS',
                'acc_holder_id' => 'Ratan Kanti Kar',
                'is_active' => 'Yes',
            ],
            2 => [
                'pbuyer_id' => 'K-MART · 6760487',
                'no' => '75',
                'name' => 'LADIES',
                'acc_holder_id' => 'Ratan Kanti Kar',
                'is_active' => 'Yes',
            ],
            3 => [
                'pbuyer_id' => 'K-MART · 6760487',
                'no' => '74',
                'name' => 'MENS',
                'acc_holder_id' => 'Ratan Kanti Kar',
                'is_active' => 'Yes',
            ],
            4 => [
                'pbuyer_id' => 'NEW YORKER · 6760488',
                'no' => '20',
                'name' => 'BOYS',
                'acc_holder_id' => 'Mahbubul Alam',
                'is_active' => 'Yes',
            ],
            5 => [
                'pbuyer_id' => 'NEW YORKER · 6760488',
                'no' => '21',
                'name' => 'KIDS',
                'acc_holder_id' => 'Mahbubul Alam',
                'is_active' => 'Yes',
            ],
            6 => [
                'pbuyer_id' => 'NEW YORKER · 6760488',
                'no' => '19',
                'name' => 'LADIES',
                'acc_holder_id' => 'Mahbubul Alam',
                'is_active' => 'Yes',
            ],
            7 => [
                'pbuyer_id' => 'NEW YORKER · 6760488',
                'no' => '664',
                'name' => 'LADIES 1',
                'acc_holder_id' => 'Rupan Kanti Kar',
                'is_active' => 'Yes',
            ],
            8 => [
                'pbuyer_id' => 'NEW YORKER · 6760488',
                'no' => '18',
                'name' => 'MENS',
                'acc_holder_id' => 'Rupan Kanti Kar',
                'is_active' => 'Yes',
            ],
            9 => [
                'pbuyer_id' => 'TAKKO · 6760489',
                'no' => '48',
                'name' => 'BOYS',
                'acc_holder_id' => 'Ratan Kanti Kar',
                'is_active' => 'Yes',
            ],
            10 => [
                'pbuyer_id' => 'TAKKO · 6760489',
                'no' => '50',
                'name' => 'KIDS',
                'acc_holder_id' => 'Ratan Kanti Kar',
                'is_active' => 'Yes',
            ],
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     */
    private function seedRows(string $table, array $rows): void
    {
        $definition = self::DEFINITION;

        $modelClass = 'App\\Models\\'.$definition['model'];

        foreach ($rows as $row) {
            foreach ($row as $name => $value) {
                $field = $definition['fields'][$name];

                if ($field['type'] === 'bool') {
                    $row[$name] = ! in_array(strtolower((string) $value), ['no', 'inactive', '✗'], true);
                } elseif ($field['type'] === 'number') {
                    $number = str_replace(',', '', (string) $value);
                    $row[$name] = is_numeric($number) ? $number : null;
                } elseif ($field['type'] === 'date') {
                    $timestamp = strtotime((string) $value);
                    $row[$name] = $timestamp ? date('Y-m-d', $timestamp) : null;
                } elseif ($field['type'] === 'select') {
                    $row[$name] = \DB::table($field['options'])->where('name', $value)->value('id');
                }
            }

            foreach ($definition['fields'] as $name => $field) {
                if ($field['required'] && ($row[$name] ?? null) === null) {
                    continue 2;
                }
            }

            $keys = array_intersect_key($row, array_flip(['no', 'code', 'employee_id', 'factory_id', 'floor_id']));
            $keys = $keys ?: array_intersect_key($row, array_flip(['name', 'cut_percent']));

            if (in_array($table, ['buyer_depts', 'seasons'], true)) {
                $keys = array_intersect_key($row, array_flip(['no', 'name', 'pbuyer_id']));
            }

            $match = $table === 'factories' ? ['name' => $row['name']] : $keys;
            /** @var class-string<Model> $modelClass */
            $modelClass::updateOrCreate($match, $row);
        }
    }
}
