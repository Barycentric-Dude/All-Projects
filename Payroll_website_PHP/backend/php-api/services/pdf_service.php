<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class PdfService {
    private $monthNames = [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
    ];

    public function generatePayslip(int $payrollRecordId): array {
        $record = fetchOne("SELECT pr.*, e.employee_code, e.first_name, e.last_name, e.department_id, e.designation_id, e.bank_name, e.account_number, e.ifsc_code, e.uan, e.esi_number, e.date_of_joining, e.pan, e.aadhaar, e.company_id, prun.month, prun.year, prun.company_id as run_company_id, c.name as company_name, c.address, c.city, c.pincode, c.pan as company_pan, c.tan as company_tan FROM payroll_records pr JOIN employees e ON e.id = pr.employee_id JOIN payroll_runs prun ON prun.id = pr.payroll_run_id JOIN companies c ON c.id = prun.company_id WHERE pr.id = ?", [$payrollRecordId]);
        if (!$record) throw new \Exception("Payroll record not found");

        $dept = fetchOne("SELECT name FROM departments WHERE id = ?", [$record['department_id']]);
        $desig = fetchOne("SELECT name FROM designations WHERE id = ?", [$record['designation_id']]);

        $cv = fetchAll("SELECT sc.name, sc.code, sc.type, pcv.value FROM payroll_component_values pcv JOIN salary_components sc ON sc.id = pcv.component_id WHERE pcv.payroll_record_id = ?", [$payrollRecordId]);

        $monthName = $this->monthNames[(int)$record['month']] ?? 'Unknown';

        $earningsRows = '';
        $deductionsRows = '';
        $totalEarnings = 0;
        $totalDeductions = 0;

        foreach ($cv as $v) {
            $amt = number_format((float)$v['value'], 2);
            if ($v['type'] === 'earning') {
                $earningsRows .= "<tr><td>{$v['name']}</td><td style='text-align:right'>Rs. $amt</td></tr>";
                $totalEarnings += (float)$v['value'];
            } else {
                $deductionsRows .= "<tr><td>{$v['name']}</td><td style='text-align:right'>Rs. $amt</td></tr>";
                $totalDeductions += (float)$v['value'];
            }
        }

        $doj = $record['date_of_joining'] ? date('d-M-Y', strtotime($record['date_of_joining'])) : '-';
        $netSalary = number_format((float)$record['net_salary'], 2);
        $grossSalary = number_format((float)$record['gross_salary'], 2);
        $totalEarningsFmt = number_format($totalEarnings, 2);
        $totalDeductionsFmt = number_format($totalDeductions, 2);

        $html = "
        <style>
            body { font-family: DejaVu Sans, sans-serif; font-size: 10px; }
            .header { text-align:center; margin-bottom:15px; }
            .header h1 { color:#1a365d; font-size:16px; margin:0 0 2px 0; }
            .header p { margin:1px 0; font-size:9px; }
            .title { text-align:center; font-size:12px; font-weight:bold; color:#2d3748; margin:10px 0; }
            table { width:100%; border-collapse:collapse; margin-bottom:10px; }
            th { background:#1a365d; color:white; padding:6px 4px; font-size:9px; text-align:left; }
            td { padding:4px; border:0.5px solid #e2e8f0; font-size:9px; }
            .section-header { background:#1a365d; color:white; padding:6px 4px; font-weight:bold; font-size:9px; }
            .net-row td { font-weight:bold; font-size:11px; background:#e6fffa; padding:8px 4px; }
            .earnings td { background:#f0fff4; }
            .deductions td { background:#fff5f5; }
            .footer { text-align:center; font-size:8px; color:#666; margin-top:20px; }
            .label { font-weight:bold; }
        </style>
        <div class='header'>
            <h1>{$record['company_name']}</h1>
            <p>{$record['address']}, {$record['city']} - {$record['pincode']}</p>
            <p>PAN: {$record['company_pan']} | TAN: {$record['company_tan']}</p>
        </div>
        <div class='title'>PAYSLIP FOR THE MONTH OF " . strtoupper($monthName) . " {$record['year']}</div>
        <table>
            <tr><th colspan='2'>Employee Details</th><th colspan='2'>Bank Details</th></tr>
            <tr><td class='label'>Code:</td><td>{$record['employee_code']}</td><td class='label'>Bank:</td><td>" . ($record['bank_name'] ?: '-') . "</td></tr>
            <tr><td class='label'>Name:</td><td>{$record['first_name']} {$record['last_name']}</td><td class='label'>Account:</td><td>" . ($record['account_number'] ?: '-') . "</td></tr>
            <tr><td class='label'>Designation:</td><td>" . ($desig['name'] ?? '-') . "</td><td class='label'>IFSC:</td><td>" . ($record['ifsc_code'] ?: '-') . "</td></tr>
            <tr><td class='label'>Department:</td><td>" . ($dept['name'] ?? '-') . "</td><td class='label'>UAN:</td><td>" . ($record['uan'] ?: '-') . "</td></tr>
            <tr><td class='label'>DOJ:</td><td>$doj</td><td class='label'>ESI:</td><td>" . ($record['esi_number'] ?: '-') . "</td></tr>
        </table>
        <table>
            <tr><th colspan='4'>Attendance Summary</th></tr>
            <tr><td class='label'>Days in Month:</td><td>" . ((int)$record['days_worked'] + (int)$record['days_absent'] + (int)$record['days_leave']) . "</td><td class='label'>Present:</td><td>{$record['days_present']}</td></tr>
            <tr><td class='label'>Absent:</td><td>{$record['days_absent']}</td><td class='label'>Leave:</td><td>{$record['days_leave']}</td></tr>
            <tr><td class='label'>LOP Days:</td><td>{$record['lop_days']}</td><td class='label'>LOP Amount:</td><td>Rs. " . number_format((float)$record['lop_amount'], 2) . "</td></tr>
        </table>
        <table>
            <tr><th>Earnings</th><th>Amount (Rs.)</th><th>Deductions</th><th>Amount (Rs.)</th></tr>";

        $maxRows = max(substr_count($earningsRows, '<tr>'), substr_count($deductionsRows, '<tr>'), 1);
        $earningsArr = array_filter(explode('</tr>', $earningsRows));
        $deductionsArr = array_filter(explode('</tr>', $deductionsRows));
        while (count($earningsArr) < $maxRows) $earningsArr[] = '<tr><td></td><td></td>';
        while (count($deductionsArr) < $maxRows) $deductionsArr[] = '<tr><td></td><td></td>';

        for ($i = 0; $i < $maxRows; $i++) {
            $html .= "<tr class='earnings'>{$earningsArr[$i]}</tr><tr class='deductions'>{$deductionsArr[$i]}</tr>";
        }

        $html .= "
            <tr class='net-row'><td><b>Total Earnings</b></td><td style='text-align:right'><b>Rs. $totalEarningsFmt</b></td><td><b>Total Deductions</b></td><td style='text-align:right'><b>Rs. $totalDeductionsFmt</b></td></tr>
        </table>
        <table>
            <tr class='net-row'><td style='width:40%'><b>NET SALARY</b></td><td style='text-align:right'><b>Rs. $netSalary</b></td></tr>
        </table>
        <div class='footer'>
            <hr>
            <p>This is a computer generated payslip and does not require signature.</p>
            <p>Generated on: " . date('d-M-Y H:i:s') . "</p>
        </div>";

        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4');
        $dompdf->render();

        $filename = "payslip_{$record['employee_code']}_{$record['month']}_{$record['year']}.pdf";
        $filepath = PAYSLIP_DIR . '/' . $filename;
        if (!is_dir(PAYSLIP_DIR)) mkdir(PAYSLIP_DIR, 0777, true);
        file_put_contents($filepath, $dompdf->output());

        $existing = fetchOne("SELECT id FROM payslips WHERE employee_id = ? AND month = ? AND year = ?", [$record['employee_id'], $record['month'], $record['year']]);
        if ($existing) {
            executeSQL("UPDATE payslips SET file_path = ?, payroll_record_id = ? WHERE id = ?", [$filepath, $payrollRecordId, $existing['id']]);
            $payslipId = $existing['id'];
        } else {
            executeSQL("INSERT INTO payslips (payroll_record_id, employee_id, month, year, file_path) VALUES (?, ?, ?, ?, ?)", [$payrollRecordId, $record['employee_id'], $record['month'], $record['year'], $filepath]);
            $payslipId = lastInsertId();
        }

        return ['payslip_id' => (int)$payslipId, 'file_path' => $filepath, 'filename' => $filename];
    }

    public function getPayslipPath(int $payslipId): ?string {
        $p = fetchOne("SELECT file_path FROM payslips WHERE id = ?", [$payslipId]);
        return $p ? $p['file_path'] : null;
    }
}
