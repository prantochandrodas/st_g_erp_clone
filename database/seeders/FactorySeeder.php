<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class FactorySeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'factories',
        'model' => 'Factory',
        'title' => 'Company / Factory',
        'children' => [
            0 => [
                0 => 'floors',
                1 => 'factory_id',
            ],
            1 => [
                0 => 'users',
                1 => 'factory_id',
            ],
            2 => [
                0 => 'cpm_rates',
                1 => 'factory_id',
            ],
        ],
        'fields' => [
            'code' => [
                'label' => 'Code',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Name',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'company_no' => [
                'label' => 'Company No',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'day_start' => [
                'label' => 'Day starts',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'lunch_break' => [
                'label' => 'Lunch break',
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
        $this->seedRows('factories', [
            0 => [
                'code' => 'FKCL',
                'name' => 'Farseeing Knit Composite Ltd.',
                'company_no' => 'FKCL · Farseeing Knit Composite Ltd.',
                'day_start' => '8:00 AM',
                'lunch_break' => '1-2 PM',
            ],
            1 => [
                'code' => 'VAL',
                'name' => 'Voyager Apparels Ltd',
                'company_no' => 'VAL · Voyager Apparels Ltd.',
                'day_start' => '8:00 AM',
                'lunch_break' => '1-2 PM',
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
