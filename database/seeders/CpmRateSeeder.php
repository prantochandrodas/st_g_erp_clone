<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class CpmRateSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'cpm_rates',
        'model' => 'CpmRate',
        'title' => 'CPM & Working Hour',
        'children' => [
        ],
        'fields' => [
            'factory_id' => [
                'label' => 'Factory',
                'type' => 'select',
                'required' => true,
                'options' => 'factories',
            ],
            'effective_from' => [
                'label' => 'Effective From',
                'type' => 'date',
                'required' => true,
                'options' => null,
            ],
            'cpm' => [
                'label' => 'CPM (USD/min)',
                'type' => 'number',
                'required' => true,
                'options' => null,
            ],
            'regular_hours' => [
                'label' => 'Regular Hours',
                'type' => 'number',
                'required' => true,
                'options' => null,
            ],
        ],
    ];

    public function run(): void
    {
        $this->seedRows('cpm_rates', [
            0 => [
                'factory_id' => 'Farseeing Knit Composite Ltd.',
                'effective_from' => '2025-12-01',
                'cpm' => '0.0331',
                'regular_hours' => '8.0',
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
