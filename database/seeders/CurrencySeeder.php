<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'currencies',
        'model' => 'Currency',
        'title' => 'Currency',
        'children' => [
        ],
        'fields' => [
            'no' => [
                'label' => 'Currency No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Currency',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'iso' => [
                'label' => 'ISO',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'rate' => [
                'label' => 'Rate',
                'type' => 'number',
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
        $this->seedRows('currencies', [
            0 => [
                'no' => '1',
                'name' => 'Taka [ Tk ]',
                'iso' => 'TK',
                'rate' => '1',
                'is_active' => 'Yes',
            ],
            1 => [
                'no' => '2',
                'name' => 'US Dollar [ $ ]',
                'iso' => 'US',
                'rate' => '120',
                'is_active' => 'Yes',
            ],
            2 => [
                'no' => '3',
                'name' => 'EURO [ E ]',
                'iso' => 'ER',
                'rate' => '95',
                'is_active' => 'Yes',
            ],
            3 => [
                'no' => '4',
                'name' => 'Yen [ ¥ ]',
                'iso' => 'JP',
                'rate' => '0.7',
                'is_active' => 'Yes',
            ],
            4 => [
                'no' => '5',
                'name' => 'Swiss Frank [ ]',
                'iso' => 'fr',
                'rate' => '81',
                'is_active' => 'Yes',
            ],
            5 => [
                'no' => '6',
                'name' => 'Singapore Dollar [ $ ]',
                'rate' => '60',
                'is_active' => 'Yes',
            ],
            6 => [
                'no' => '7',
                'name' => 'POUND [ £ ]',
                'rate' => '109',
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
