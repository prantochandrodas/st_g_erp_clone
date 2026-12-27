<?php

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class AccHolderSeeder extends Seeder
{
    private const DEFINITION = [
        'table' => 'acc_holders',
        'model' => 'AccHolder',
        'title' => 'A/C Holder',
        'children' => [
            0 => [
                0 => 'buyer_depts',
                1 => 'acc_holder_id',
            ],
        ],
        'fields' => [
            'no' => [
                'label' => 'A/C Holder No',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'name' => [
                'label' => 'A/C Holder',
                'type' => 'text',
                'required' => true,
                'options' => null,
            ],
            'job_title' => [
                'label' => 'Job Title',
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
        $this->seedRows('acc_holders', [
            0 => [
                'no' => '91116750',
                'name' => 'Arif Moinuddin',
                'job_title' => 'DIRECTOR',
                'department' => 'ADMINISTRATION',
                'is_active' => 'Yes',
            ],
            1 => [
                'no' => '141014439',
                'name' => 'Emran Kibria',
                'job_title' => 'MANAGER',
                'department' => 'MERCHANDISING',
                'is_active' => 'Yes',
            ],
            2 => [
                'no' => '250226567',
                'name' => 'Lima Khatun',
                'job_title' => 'ERP OFFICER',
                'department' => 'ICT',
                'is_active' => 'Yes',
            ],
            3 => [
                'no' => '250927391',
                'name' => 'MAHMUDUR RAHMAN',
                'job_title' => 'Chief Operating Officer',
                'department' => 'FACTORY MANAGEMENT',
                'is_active' => 'Yes',
            ],
            4 => [
                'no' => '260228451',
                'name' => 'MOHAMMED MONIR HOSSAIN',
                'job_title' => 'MANAGER',
                'department' => 'MERCHANDISING',
                'is_active' => 'Yes',
            ],
            5 => [
                'no' => '260930134',
                'name' => 'MUNTASSIR MANNAN',
                'job_title' => 'EXECUTIVE DIRECTOR',
                'department' => 'MANAGEMENT',
                'is_active' => 'Yes',
            ],
            6 => [
                'no' => '121114437',
                'name' => 'Mahbubul Alam',
                'job_title' => 'MANAGER',
                'department' => 'MERCHANDISING',
                'is_active' => 'Yes',
            ],
            7 => [
                'no' => '260629020',
                'name' => 'Maheer',
                'job_title' => 'MANAGER',
                'department' => 'MERCHANDISING',
                'is_active' => 'Yes',
            ],
            8 => [
                'no' => '230623200',
                'name' => 'Mohammad Fazlul Haque',
                'job_title' => 'Marketing Director',
                'department' => 'MERCHANDISING',
                'is_active' => 'Yes',
            ],
            9 => [
                'no' => '80114436',
                'name' => 'Ratan Kanti Kar',
                'job_title' => 'MANAGER',
                'department' => 'MERCHANDISING',
                'is_active' => 'Yes',
            ],
            10 => [
                'no' => '80114438',
                'name' => 'Rupan Kanti Kar',
                'job_title' => 'Sr. Manager',
                'department' => 'MERCHANDISING',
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
