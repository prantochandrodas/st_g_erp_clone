<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class FloorSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'floors',
        'model' => 'Floor',
        'title' => 'Floor',
        'children' => [
            0 => [
                0 => 'lines',
                1 => 'floor_id',
            ],
        ],
        'fields' => [
            'factory_id' => [
                'label' => 'Factory',
                'type' => 'select',
                'required' => true,
                'options' => 'factories',
            ],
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
            'sort' => [
                'label' => 'Sort',
                'type' => 'number',
                'required' => false,
                'options' => null,
            ],
        ],
    ];

    public function run(): void
    {
        $this->seedRows('floors', [
            0 => [
                'factory_id' => 'Farseeing Knit Composite Ltd.',
                'code' => '1F',
                'name' => '1st Floor',
                'sort' => '1',
            ],
            1 => [
                'factory_id' => 'Farseeing Knit Composite Ltd.',
                'code' => '2F',
                'name' => '2nd Floor',
                'sort' => '2',
            ],
            2 => [
                'factory_id' => 'Farseeing Knit Composite Ltd.',
                'code' => '3F',
                'name' => '3rd Floor (Hanger)',
                'sort' => '3',
            ],
            3 => [
                'factory_id' => 'Voyager Apparels Ltd',
                'code' => 'VAL',
                'name' => 'VAL',
                'sort' => '9',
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
