<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'items',
        'model' => 'Item',
        'title' => 'Item',
        'children' => [
        ],
        'fields' => [
            'name' => [
                'label' => 'Name',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'gmt_item' => [
                'label' => 'GMT Item',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
        ],
    ];

    public function run(): void
    {
        $this->seedRows('items', [
            0 => [
                'name' => '(NOT SET)',
            ],
            1 => [
                'name' => '7460/541',
            ],
            2 => [
                'name' => 'BAG',
            ],
            3 => [
                'name' => 'BOXER',
            ],
            4 => [
                'name' => 'BOY JACKTE',
            ],
            5 => [
                'name' => 'BOYS L/S SHIRT',
                'gmt_item' => 'BOYS L/S SHIRT',
            ],
            6 => [
                'name' => 'BOYS PANT',
                'gmt_item' => 'Boys Pant',
            ],
            7 => [
                'name' => 'BOYS PYJAMAS SET',
                'gmt_item' => 'BOYS PYJAMAS SET',
            ],
            8 => [
                'name' => 'BOYS S/S SHIRT',
                'gmt_item' => 'BOYS S/S SHIRT',
            ],
            9 => [
                'name' => 'BOYS SHORT',
                'gmt_item' => 'BOYS SHORT',
            ],
            10 => [
                'name' => 'BTM',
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
