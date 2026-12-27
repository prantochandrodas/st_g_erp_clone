<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'employees',
        'model' => 'Employee',
        'title' => 'Employee',
        'children' => [
        ],
        'fields' => [
            'employee_id' => [
                'label' => 'Employee ID',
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
            'designation' => [
                'label' => 'Designation',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'grade' => [
                'label' => 'Grade',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'section' => [
                'label' => 'Section',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'floor' => [
                'label' => 'Floor',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'line' => [
                'label' => 'Line',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'join_date' => [
                'label' => 'Join date',
                'type' => 'date',
                'required' => false,
                'options' => null,
            ],
            'phone' => [
                'label' => 'Phone',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'status' => [
                'label' => 'Status',
                'type' => 'list',
                'required' => false,
                'options' => [
                    0 => 'Active',
                    1 => 'Inactive',
                ],
            ],
        ],
    ];

    public function run(): void
    {
        $this->seedRows('employees', [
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
