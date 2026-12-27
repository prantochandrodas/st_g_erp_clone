<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class PackTypeSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'pack_types',
        'model' => 'PackType',
        'title' => 'Pack Type',
        'children' => [
        ],
        'fields' => [
            'no' => [
                'label' => 'Pack No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Pack Type',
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
        $this->seedRows('pack_types', [
            0 => [
                'no' => '1',
                'name' => 'Stand Up Pack',
                'is_active' => 'Yes',
            ],
            1 => [
                'no' => '2',
                'name' => 'Flat Pack',
                'is_active' => 'Yes',
            ],
            2 => [
                'no' => '3',
                'name' => 'Hanging Pack',
                'is_active' => 'Yes',
            ],
            3 => [
                'no' => '4',
                'name' => 'Three Fold Pack',
                'is_active' => 'Yes',
            ],
            4 => [
                'no' => '5',
                'name' => 'Double Pack',
                'is_active' => 'Yes',
            ],
            5 => [
                'no' => '6',
                'name' => 'CA (A PLAT)',
                'is_active' => 'Yes',
            ],
            6 => [
                'no' => '7',
                'name' => 'Roll Pack',
                'is_active' => 'Yes',
            ],
            7 => [
                'no' => '8',
                'name' => 'Box & Tie pack',
                'is_active' => 'Yes',
            ],
            8 => [
                'no' => '9',
                'name' => 'Half Fold',
                'is_active' => 'Yes',
            ],
            9 => [
                'no' => '10',
                'name' => 'Deadman Fold',
                'is_active' => 'Yes',
            ],
            10 => [
                'no' => '11',
                'name' => 'Semi Stand Up',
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
