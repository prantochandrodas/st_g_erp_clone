<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class MerchandiserSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'merchandisers',
        'model' => 'Merchandiser',
        'title' => 'Merchandiser',
        'children' => [
        ],
        'fields' => [
            'name' => [
                'label' => 'Name',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'user_no' => [
                'label' => 'User No',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'user_name' => [
                'label' => 'User Name',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'emp_id' => [
                'label' => 'Emp ID',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'designation' => [
                'label' => 'Designation',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'department' => [
                'label' => 'Department',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'acc_holder' => [
                'label' => 'A/C Holder',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'phone' => [
                'label' => 'Phone',
                'type' => 'text',
                'required' => false,
                'options' => null,
            ],
            'email' => [
                'label' => 'Email',
                'type' => 'email',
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
        $this->seedRows('merchandisers', [
            0 => [
                'name' => 'ABU MD MORSALIN',
                'user_no' => '261130672',
                'user_name' => 'MORSALIN',
                'emp_id' => 'FKCPS16580',
                'designation' => 'ASST. MANAGER',
                'department' => 'IE DEPARTMENT',
                'is_active' => 'Yes',
            ],
            1 => [
                'name' => 'ABU SAYED PHALOWAN',
                'user_no' => '190418054',
                'user_name' => 'abusayed',
                'emp_id' => 'VALIE06642',
                'designation' => 'Senior Manager IE',
                'department' => 'IE DEPARTMENT',
                'is_active' => 'Yes',
            ],
            2 => [
                'name' => 'ABU YUNUS',
                'user_no' => '241025578',
                'user_name' => 'abuyunus',
                'emp_id' => 'FKCCOO00494',
                'designation' => 'Chief Operating Officer',
                'department' => 'FACTORY MANAGEMENT',
                'is_active' => 'No',
            ],
            3 => [
                'name' => 'Aftab Khan',
                'user_no' => '250326642',
                'user_name' => 'AFTAB',
                'emp_id' => '10150',
                'designation' => 'TRAINEE (MERCHANDISER)',
                'department' => 'MERCHANDISING',
                'is_active' => 'Yes',
            ],
            4 => [
                'name' => 'Akter Hossein',
                'user_no' => '191222020',
                'user_name' => 'AKTERHOSSEIN',
                'emp_id' => 'PRI8207',
                'designation' => 'EXTERNAL',
                'department' => 'External',
                'is_active' => 'Yes',
            ],
            5 => [
                'name' => 'Amoy De Cruze',
                'user_no' => '250626889',
                'user_name' => 'AMOY',
                'emp_id' => '10152',
                'designation' => 'SR. MERCHANDISER',
                'department' => 'MERCHANDISING',
                'is_active' => 'No',
            ],
            6 => [
                'name' => 'Arif',
                'user_no' => '260629021',
                'user_name' => 'ARIF61',
                'emp_id' => '10161',
                'designation' => 'MERCHANDISER',
                'department' => 'MERCHANDISING',
                'is_active' => 'No',
            ],
            7 => [
                'name' => 'Arif Moinuddin',
                'user_no' => '91116750',
                'user_name' => 'arif',
                'emp_id' => '10003',
                'designation' => 'DIRECTOR',
                'department' => 'ADMINISTRATION',
                'is_active' => 'No',
            ],
            8 => [
                'name' => 'Arman Hossain',
                'user_no' => '241226240',
                'user_name' => 'Arman',
                'emp_id' => '10146',
                'designation' => 'MERCHANDISER',
                'department' => 'MERCHANDISING',
                'is_active' => 'No',
            ],
            9 => [
                'name' => 'Arshad ul Azim',
                'user_no' => '14548',
                'user_name' => 'arshad',
                'emp_id' => '10037',
                'designation' => 'ASST. MANAGER',
                'department' => 'COMMERCIAL',
                'is_active' => 'Yes',
            ],
            10 => [
                'name' => 'Arshil Azim',
                'user_no' => '220821348',
                'user_name' => 'AZIM',
                'emp_id' => '10118',
                'designation' => 'SR. MERCHANDISER',
                'department' => 'MERCHANDISING',
                'is_active' => 'No',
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
