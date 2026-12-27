<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class LineSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'lines',
        'model' => 'Line',
        'title' => 'Sewing Line',
        'children' => [
        ],
        'fields' => [
            'floor_id' => [
                'label' => 'Floor',
                'type' => 'select',
                'required' => true,
                'options' => 'floors',
            ],
            'code' => [
                'label' => 'Line Code',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'Name',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'type' => [
                'label' => 'Type',
                'type' => 'list',
                'required' => false,
                'options' => [
                    0 => 'Manual',
                    1 => 'Hanger',
                ],
            ],
            'report_sheet' => [
                'label' => 'Report Sheet',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'production_manager_id' => [
                'label' => 'Production Manager',
                'type' => 'select',
                'required' => false,
                'options' => 'production_managers',
            ],
            'sort' => [
                'label' => 'Sort',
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
        $this->seedRows('lines', [
            0 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-3',
                'name' => '3F-3',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'BIJOY',
                'sort' => '24',
                'is_active' => 'Yes',
            ],
            1 => [
                'floor_id' => '1st Floor',
                'code' => '1F-1',
                'name' => 'Line 1F-1',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '107',
                'is_active' => 'Yes',
            ],
            2 => [
                'floor_id' => '1st Floor',
                'code' => '1F-10',
                'name' => 'Line 1F-10',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '108',
                'is_active' => 'Yes',
            ],
            3 => [
                'floor_id' => '1st Floor',
                'code' => '1F-11',
                'name' => 'Line 1F-11',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '109',
                'is_active' => 'Yes',
            ],
            4 => [
                'floor_id' => '1st Floor',
                'code' => '1F-12',
                'name' => 'Line 1F-12',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '110',
                'is_active' => 'Yes',
            ],
            5 => [
                'floor_id' => '1st Floor',
                'code' => '1F-2',
                'name' => 'Line 1F-2',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '111',
                'is_active' => 'Yes',
            ],
            6 => [
                'floor_id' => '1st Floor',
                'code' => '1F-3',
                'name' => 'Line 1F-3',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '112',
                'is_active' => 'Yes',
            ],
            7 => [
                'floor_id' => '1st Floor',
                'code' => '1F-4',
                'name' => 'Line 1F-4',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '113',
                'is_active' => 'Yes',
            ],
            8 => [
                'floor_id' => '1st Floor',
                'code' => '1F-5',
                'name' => 'Line 1F-5',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '114',
                'is_active' => 'Yes',
            ],
            9 => [
                'floor_id' => '1st Floor',
                'code' => '1F-6',
                'name' => 'Line 1F-6',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '115',
                'is_active' => 'Yes',
            ],
            10 => [
                'floor_id' => '1st Floor',
                'code' => '1F-7',
                'name' => 'Line 1F-7',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '116',
                'is_active' => 'Yes',
            ],
            11 => [
                'floor_id' => '1st Floor',
                'code' => '1F-8',
                'name' => 'Line 1F-8',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '117',
                'is_active' => 'Yes',
            ],
            12 => [
                'floor_id' => '1st Floor',
                'code' => '1F-9',
                'name' => 'Line 1F-9',
                'type' => 'Manual',
                'report_sheet' => '1st FLOOR',
                'production_manager_id' => 'SOHEL',
                'sort' => '118',
                'is_active' => 'Yes',
            ],
            13 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-1',
                'name' => 'Line 2F-1',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '201',
                'is_active' => 'Yes',
            ],
            14 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-2',
                'name' => 'Line 2F-2',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '202',
                'is_active' => 'Yes',
            ],
            15 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-3',
                'name' => 'Line 2F-3',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '203',
                'is_active' => 'Yes',
            ],
            16 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-4',
                'name' => 'Line 2F-4',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '204',
                'is_active' => 'Yes',
            ],
            17 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-5',
                'name' => 'Line 2F-5',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '205',
                'is_active' => 'Yes',
            ],
            18 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-6',
                'name' => 'Line 2F-6',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '206',
                'is_active' => 'Yes',
            ],
            19 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-7',
                'name' => 'Line 2F-7',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '207',
                'is_active' => 'Yes',
            ],
            20 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-8',
                'name' => 'Line 2F-8',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '208',
                'is_active' => 'Yes',
            ],
            21 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-9',
                'name' => 'Line 2F-9',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '209',
                'is_active' => 'Yes',
            ],
            22 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-10',
                'name' => 'Line 2F-10',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '210',
                'is_active' => 'Yes',
            ],
            23 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-11',
                'name' => 'Line 2F-11',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '211',
                'is_active' => 'Yes',
            ],
            24 => [
                'floor_id' => '2nd Floor',
                'code' => '2F-12',
                'name' => 'Line 2F-12',
                'type' => 'Manual',
                'report_sheet' => '2nd FLOOR',
                'production_manager_id' => 'DOLY',
                'sort' => '212',
                'is_active' => 'Yes',
            ],
            25 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-1',
                'name' => '3F-1',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '301',
                'is_active' => 'Yes',
            ],
            26 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-2',
                'name' => '3F-2',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '302',
                'is_active' => 'Yes',
            ],
            27 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-4',
                'name' => '3F-4',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '303',
                'is_active' => 'Yes',
            ],
            28 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-5',
                'name' => '3F-5',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '304',
                'is_active' => 'Yes',
            ],
            29 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-6',
                'name' => '3F-6',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '305',
                'is_active' => 'Yes',
            ],
            30 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-7',
                'name' => '3F-7',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '306',
                'is_active' => 'Yes',
            ],
            31 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-8',
                'name' => '3F-8',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '307',
                'is_active' => 'Yes',
            ],
            32 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-9',
                'name' => '3F-9',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '308',
                'is_active' => 'Yes',
            ],
            33 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-10',
                'name' => '3F-10',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '309',
                'is_active' => 'Yes',
            ],
            34 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-11',
                'name' => '3F-11',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '310',
                'is_active' => 'Yes',
            ],
            35 => [
                'floor_id' => '3rd Floor (Hanger)',
                'code' => '3F-12',
                'name' => '3F-12',
                'type' => 'Hanger',
                'report_sheet' => '3rd FLOOR',
                'production_manager_id' => 'MASUD',
                'sort' => '311',
                'is_active' => 'Yes',
            ],
            36 => [
                'floor_id' => 'VAL',
                'code' => 'VAL-1',
                'name' => 'VAL-1',
                'type' => 'Manual',
                'report_sheet' => 'VAL',
                'production_manager_id' => 'BIJOY',
                'sort' => '401',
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
