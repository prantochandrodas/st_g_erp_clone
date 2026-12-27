<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class UomSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'uoms',
        'model' => 'Uom',
        'title' => 'UOM',
        'children' => [
        ],
        'fields' => [
            'no' => [
                'label' => 'UOM No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Unit',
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
        $this->seedRows('uoms', [
            0 => [
                'no' => '53',
                'name' => 'BOX',
                'is_active' => 'Yes',
            ],
            1 => [
                'no' => '28',
                'name' => 'Bag',
                'is_active' => 'Yes',
            ],
            2 => [
                'no' => '68',
                'name' => 'Bale',
                'is_active' => 'Yes',
            ],
            3 => [
                'no' => '60',
                'name' => 'Book',
                'is_active' => 'Yes',
            ],
            4 => [
                'no' => '69',
                'name' => 'Btl',
                'is_active' => 'Yes',
            ],
            5 => [
                'no' => '70',
                'name' => 'CASE',
                'is_active' => 'Yes',
            ],
            6 => [
                'no' => '83',
                'name' => 'CM',
                'is_active' => 'Yes',
            ],
            7 => [
                'no' => '73',
                'name' => 'CMTR',
                'is_active' => 'Yes',
            ],
            8 => [
                'no' => '80',
                'name' => 'CONTAINER',
                'is_active' => 'Yes',
            ],
            9 => [
                'no' => '71',
                'name' => 'CYLINDER',
                'is_active' => 'Yes',
            ],
            10 => [
                'no' => '11',
                'name' => 'Can',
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
