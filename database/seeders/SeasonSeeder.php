<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class SeasonSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'seasons',
        'model' => 'Season',
        'title' => 'Season',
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
                'label' => 'Season No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Season',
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
        $this->seedRows('seasons', [
            0 => [
                'no' => '28',
                'name' => 'Auttum',
                'is_active' => 'Yes',
            ],
            1 => [
                'no' => '78',
                'name' => 'SPRING',
                'is_active' => 'Yes',
            ],
            2 => [
                'no' => '278',
                'name' => 'SUMMER',
                'is_active' => 'Yes',
            ],
            3 => [
                'no' => '288',
                'name' => 'SUMMER',
                'is_active' => 'Yes',
            ],
            4 => [
                'no' => '312',
                'name' => 'SUMMER',
                'is_active' => 'Yes',
            ],
            5 => [
                'no' => '338',
                'name' => 'SUMMER',
                'is_active' => 'Yes',
            ],
            6 => [
                'no' => '147',
                'name' => 'SUMMER',
                'is_active' => 'Yes',
            ],
            7 => [
                'no' => '163',
                'name' => 'SUMMER',
                'is_active' => 'Yes',
            ],
            8 => [
                'no' => '167',
                'name' => 'SUMMER',
                'is_active' => 'Yes',
            ],
            9 => [
                'no' => '171',
                'name' => 'SUMMER',
                'is_active' => 'Yes',
            ],
            10 => [
                'no' => '173',
                'name' => 'SUMMER',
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
