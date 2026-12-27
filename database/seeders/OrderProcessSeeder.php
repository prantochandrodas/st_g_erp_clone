<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class OrderProcessSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'order_processes',
        'model' => 'OrderProcess',
        'title' => 'Order Process',
        'children' => [
        ],
        'fields' => [
            'no' => [
                'label' => 'Process No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Order Process',
                'type' => 'text',
                'required' => true,
                'options' => null,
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
        $this->seedRows('order_processes', [
            0 => [
                'no' => '1',
                'name' => 'Cutting',
                'is_active' => 'Yes',
            ],
            1 => [
                'no' => '2',
                'name' => 'Sewing',
                'is_active' => 'Yes',
            ],
            2 => [
                'no' => '3',
                'name' => 'Washing',
                'is_active' => 'Yes',
            ],
            3 => [
                'no' => '4',
                'name' => 'Finishing',
                'is_active' => 'Yes',
            ],
            4 => [
                'no' => '5',
                'name' => 'Printing',
                'is_active' => 'Yes',
            ],
            5 => [
                'no' => '6',
                'name' => 'Embroidery',
                'is_active' => 'Yes',
            ],
            6 => [
                'no' => '9',
                'name' => 'Smoking',
                'is_active' => 'Yes',
            ],
            7 => [
                'no' => '14',
                'name' => 'Finishing (Iron)',
                'is_active' => 'Yes',
            ],
            8 => [
                'no' => '15',
                'name' => 'Finishing (Floding)',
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
