<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class GmtItemSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'gmt_items',
        'model' => 'GmtItem',
        'title' => 'GMT Item',
        'children' => [
        ],
        'fields' => [
            'no' => [
                'label' => 'GMT Item No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'GMT Item',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'title' => [
                'label' => 'Title',
                'type' => 'text',
                'required' => false,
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
        $this->seedRows('gmt_items', [
            0 => [
                'no' => '40287',
                'title' => 'MENS KOREAN COLLAR LONG SLEEVE SHIRT',
                'is_active' => 'Yes',
            ],
            1 => [
                'no' => '40960',
                'title' => 'COVER',
                'is_active' => 'Yes',
            ],
            2 => [
                'no' => '41742',
                'title' => 'Bathrobe',
                'is_active' => 'Yes',
            ],
            3 => [
                'no' => '41797',
                'title' => 'Hair Turbans',
                'is_active' => 'Yes',
            ],
            4 => [
                'no' => '41851',
                'title' => 'Swimsuit',
                'is_active' => 'Yes',
            ],
            5 => [
                'no' => '40286',
                'title' => 'MENS FRENCH COLLAR LONG SLEEVE SHIRT',
                'is_active' => 'Yes',
            ],
            6 => [
                'no' => '41771',
                'title' => 'Men\'s Panjabi with Embroidary',
                'is_active' => 'Yes',
            ],
            7 => [
                'no' => '41770',
                'title' => 'Men\'s Panjabi',
                'is_active' => 'Yes',
            ],
            8 => [
                'no' => '42053',
                'title' => 'KID\'S LONG PANT',
                'is_active' => 'Yes',
            ],
            9 => [
                'no' => '42234',
                'title' => 'Uniform',
                'is_active' => 'Yes',
            ],
            10 => [
                'no' => '42301',
                'title' => 'Ladies Hiking Shorts',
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
