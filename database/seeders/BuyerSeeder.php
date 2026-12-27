<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class BuyerSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'buyers',
        'model' => 'Buyer',
        'title' => 'Buyer',
        'children' => [
        ],
        'fields' => [
            'name' => [
                'label' => 'Name',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'short_name' => [
                'label' => 'Short Name',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'master_buyer' => [
                'label' => 'Master Buyer',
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
        $this->seedRows('buyers', [
            0 => [
                'name' => '(TAG) PIAZZA ITALIA S.P.A',
                'short_name' => '(TAG) PIAZZA I',
                'master_buyer' => 'PIAZZA (TAG) · 6760634',
                'is_active' => 'Yes',
            ],
            1 => [
                'name' => '(YOUCOM) FASHION BUSINESS COMÉRCIO DE ROUPAS LTDA',
                'short_name' => '(YOUCOM) FASHION BUSINESS COMÉRCIO DE RO',
                'master_buyer' => '(YOUCOM) · 6760841',
                'is_active' => 'Yes',
            ],
            2 => [
                'name' => 'A.M. LONDON FASHION LTD',
                'short_name' => 'A.M. LONDON FASHION LTD',
                'master_buyer' => 'A.M. LONDON FASHION LTD · 6760742',
                'is_active' => 'Yes',
            ],
            3 => [
                'name' => 'ACOOLA',
                'short_name' => 'ACOOLA',
                'master_buyer' => 'ACOOLA · 6760699',
                'is_active' => 'Yes',
            ],
            4 => [
                'name' => 'AEON',
                'short_name' => 'AEON',
                'master_buyer' => 'AEON · 6760820',
                'is_active' => 'Yes',
            ],
            5 => [
                'name' => 'AEQUO- TEX S.L',
                'short_name' => 'AEQUO- TEX S.L',
                'master_buyer' => 'AEQUO- TEX S.L · 6760490',
                'is_active' => 'Yes',
            ],
            6 => [
                'name' => 'AEROPOSTALE',
                'short_name' => 'AEROPOSTALE',
                'master_buyer' => 'AEROPOSTALE · 6760603',
                'is_active' => 'Yes',
            ],
            7 => [
                'name' => 'AEROPOSTALE FS',
                'master_buyer' => 'AEROPOSTALE FS · 6760875',
                'is_active' => 'Yes',
            ],
            8 => [
                'name' => 'AL DAFFAH COMPANY',
                'short_name' => 'AL DAFFAH COMPANY',
                'master_buyer' => 'AL DAFFAH COMPANY · 6760911',
                'is_active' => 'Yes',
            ],
            9 => [
                'name' => 'ALCOTT',
                'short_name' => 'ALCOTT',
                'master_buyer' => 'ALCOTT · 6760683',
                'is_active' => 'Yes',
            ],
            10 => [
                'name' => 'ARCADIA FASHION S.P.A.',
                'short_name' => 'ARCADIA FASHIO',
                'master_buyer' => 'ARCADIA FASHION S.P.A. · 6760928',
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
