<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class PbuyerSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'pbuyers',
        'model' => 'Pbuyer',
        'title' => 'Buyer',
        'children' => [
            0 => [
                0 => 'buyer_depts',
                1 => 'pbuyer_id',
            ],
            1 => [
                0 => 'seasons',
                1 => 'pbuyer_id',
            ],
        ],
        'fields' => [
            'no' => [
                'label' => 'Buyer No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'short_name' => [
                'label' => 'Buyer',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'name' => [
                'label' => 'Buyer Name',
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
        $this->seedRows('pbuyers', [
            0 => [
                'no' => '6760841',
                'short_name' => '(YOUCOM)',
                'name' => '(YOUCOM) FASHION BUSINESS COMÉRCIO DE ROUPAS LTDA',
                'is_active' => 'Yes',
            ],
            1 => [
                'no' => '6760742',
                'short_name' => 'A.M. LONDON FASHION LTD',
                'name' => 'A.M. LONDON FASHION LTD',
                'is_active' => 'Yes',
            ],
            2 => [
                'no' => '6760699',
                'short_name' => 'ACOOLA',
                'name' => 'ACOOLA',
                'is_active' => 'Yes',
            ],
            3 => [
                'no' => '6760790',
                'short_name' => 'ACTUAL FASHION',
                'name' => 'ACTUAL FASHION',
                'is_active' => 'Yes',
            ],
            4 => [
                'no' => '6760820',
                'short_name' => 'AEON',
                'name' => 'AEON',
                'is_active' => 'Yes',
            ],
            5 => [
                'no' => '6760490',
                'short_name' => 'AEQUO- TEX S.L',
                'name' => 'AEQUO- TEX S.L',
                'is_active' => 'Yes',
            ],
            6 => [
                'no' => '6760603',
                'short_name' => 'AEROPOSTALE',
                'name' => 'AEROPOSTALE',
                'is_active' => 'Yes',
            ],
            7 => [
                'no' => '6760875',
                'short_name' => 'AEROPOSTALE FS',
                'name' => 'AEROPOSTALE FS',
                'is_active' => 'Yes',
            ],
            8 => [
                'no' => '6760911',
                'short_name' => 'AL DAFFAH COMPANY',
                'name' => 'AL DAFFAH COMPANY',
                'is_active' => 'Yes',
            ],
            9 => [
                'no' => '6760683',
                'short_name' => 'ALCOTT',
                'name' => 'ALCOTT',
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
