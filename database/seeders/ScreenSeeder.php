<?php

namespace Database\Seeders;

use App\Models\Screen;
use Illuminate\Database\Seeder;

class ScreenSeeder extends Seeder
{
    public function run(): void
    {
        $screens = [
            ['Dashboard', 'Production Command Center: KPIs, charts, alerts.', true],
            ['Order Sheet', 'Buyer Â· style Â· item Â· order qty Â· extra % Â· SMV Â· CM. Edit = add / change orders.', false],
            ['Cutting entry', 'Daily cutting sheet. Edit = add / change / delete cutting rows (also in the Cutting register).', false],
            ['Input entry', 'Daily line input sheet. Edit = add / change input rows (also in the Input register).', false],
            ['Sewing entry', 'Daily line production, hourly output, manpower. Edit = add / change sewing rows.', false],
            ['Finishing entry', 'Daily finishing RCV and poly. Edit = add / change finishing rows.', false],
            ['Outsourcing Work', 'Send / receive of print, embroidery, wash, smocking and other outside work. Edit = add / change rows.', false],
            ['Production Planning', 'Planning board: sewing lines x days, allocate orders, daily targets, calendar. Edit = change the plan.', false],
            ['Registers', 'Date-wise registers with Excel export. Editing a row follows the stage permission above.', true],
            ['Reports & Efficiency', 'Efficiency, section, style, monthly / yearly, P/L and WIP reports.', true],
            ['IE & SAM', 'Critical operations and line layout. Edit = save IE data.', false],
            ['Master Data Setup', 'Factory, floors, lines, PM, buyers, items, CPM. Edit = change master data.', false],
            ['Unlock old dates', 'Allows changing entries older than 48 hours (normally IE manager / admin).', false],
            ['Admin Panel', 'Users, roles & access, company name, backup / restore, audit log.', false],
            ['Store', 'Receive (MRR), requisition, issue, stock and ledger. Edit = receive / issue / cancel and store settings.', false],
            ['HR & Payroll', 'Employee files with salary and payment details, salary rules. Edit = change files.', false],
            ['Commercial', 'Export files, LC / sales contracts, amendments, BTB limit. Edit = enter / submit / amend.', false],
            ['Accounts', 'Chart of accounts, vouchers, ledger, trial balance, periods. Edit = enter and post vouchers.', false],
            ['Gate Pass', 'Gate passes, approval, print with QR, security scan. Edit = raise / cancel a pass.', false],
            ['Quality', 'Final Inspection (AQL), register, defect analysis. Edit = enter results and change the defect list.', false],
            ['Quality approval', 'Quality Manager approves or returns a Pass of Final Inspection.', false],
            ['Data Archive', 'Read-only: every dataset from the old system, searchable inside the ERP.', true],
        ];

        foreach ($screens as $sort => [$name, $description, $viewOnly]) {
            Screen::updateOrCreate(['name' => $name], [
                'description' => $description,
                'view_only' => $viewOnly,
                'sort' => $sort,
            ]);
        }
    }
}
