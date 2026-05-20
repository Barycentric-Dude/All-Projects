import os
from datetime import datetime
from reportlab.lib import colors
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.units import inch, mm
from reportlab.platypus import SimpleDocTemplate, Table, TableStyle, Paragraph, Spacer
from reportlab.lib.enums import TA_CENTER, TA_LEFT, TA_RIGHT
from app.extensions import db
from app.models.employee import Employee
from app.models.payroll import PayrollRecord, PayrollComponentValue, Payslip
from app.models.company import Company


class PayslipService:
    MONTH_NAMES = {
        1: 'January', 2: 'February', 3: 'March', 4: 'April',
        5: 'May', 6: 'June', 7: 'July', 8: 'August',
        9: 'September', 10: 'October', 11: 'November', 12: 'December'
    }
    
    def __init__(self):
        self.upload_folder = os.path.join(os.path.dirname(os.path.dirname(os.path.dirname(__file__))), 'uploads', 'payslips')
        os.makedirs(self.upload_folder, exist_ok=True)
    
    def generate_payslip(self, payroll_record_id):
        record = PayrollRecord.query.get(payroll_record_id)
        if not record:
            raise ValueError("Payroll record not found")
        
        employee = Employee.query.get(record.employee_id)
        payroll_run = record.payroll_run
        company = Company.query.get(payroll_run.company_id)
        
        month_name = self.MONTH_NAMES.get(payroll_run.month, 'Unknown')
        
        filename = f"payslip_{employee.employee_code}_{payroll_run.month}_{payroll_run.year}.pdf"
        filepath = os.path.join(self.upload_folder, filename)
        
        doc = SimpleDocTemplate(
            filepath,
            pagesize=A4,
            rightMargin=30,
            leftMargin=30,
            topMargin=30,
            bottomMargin=30
        )
        
        styles = getSampleStyleSheet()
        styles.add(ParagraphStyle(
            name='CompanyHeader',
            fontName='Helvetica-Bold',
            fontSize=16,
            textColor=colors.HexColor('#1a365d'),
            alignment=TA_CENTER,
            spaceAfter=2
        ))
        styles.add(ParagraphStyle(
            name='PayslipTitle',
            fontName='Helvetica-Bold',
            fontSize=12,
            textColor=colors.HexColor('#2d3748'),
            alignment=TA_CENTER,
            spaceAfter=10
        ))
        styles.add(ParagraphStyle(
            name='SectionHeader',
            fontName='Helvetica-Bold',
            fontSize=10,
            textColor=colors.white,
            backgroundColor=colors.HexColor('#1a365d')
        ))
        styles.add(ParagraphStyle(
            name='NormalSmall',
            fontName='Helvetica',
            fontSize=9
        ))
        styles.add(ParagraphStyle(
            name='BoldSmall',
            fontName='Helvetica-Bold',
            fontSize=9
        ))
        styles.add(ParagraphStyle(
            name='RightAlign',
            fontName='Helvetica',
            fontSize=9,
            alignment=TA_RIGHT
        ))
        styles.add(ParagraphStyle(
            name='NetPayStyle',
            fontName='Helvetica-Bold',
            fontSize=11,
            textColor=colors.HexColor('#1a365d')
        ))
        
        story = []
        
        story.append(Paragraph(company.name, styles['CompanyHeader']))
        story.append(Paragraph(f"{company.address}, {company.city} - {company.pincode}", styles['NormalSmall']))
        story.append(Paragraph(f"PAN: {company.pan} | TAN: {company.tan}", styles['NormalSmall']))
        story.append(Spacer(1, 10))
        story.append(Paragraph(f"PAYSLIP FOR THE MONTH OF {month_name.upper()} {payroll_run.year}", styles['PayslipTitle']))
        
        emp_info_data = [
            [Paragraph('Employee Details', styles['SectionHeader']), '', Paragraph('Bank Details', styles['SectionHeader']), ''],
            [Paragraph('Employee Code:', styles['BoldSmall']), Paragraph(employee.employee_code, styles['NormalSmall']),
             Paragraph('Bank Name:', styles['BoldSmall']), Paragraph(employee.bank_name or '-', styles['NormalSmall'])],
            [Paragraph('Employee Name:', styles['BoldSmall']), Paragraph(f"{employee.first_name} {employee.last_name or ''}", styles['NormalSmall']),
             Paragraph('Account No:', styles['BoldSmall']), Paragraph(employee.account_number or '-', styles['NormalSmall'])],
            [Paragraph('Designation:', styles['BoldSmall']), Paragraph(employee.designation.name if employee.designation else '-', styles['NormalSmall']),
             Paragraph('IFSC Code:', styles['BoldSmall']), Paragraph(employee.ifsc_code or '-', styles['NormalSmall'])],
            [Paragraph('Department:', styles['BoldSmall']), Paragraph(employee.department.name if employee.department else '-', styles['NormalSmall']),
             Paragraph('UAN:', styles['BoldSmall']), Paragraph(employee.uan or '-', styles['NormalSmall'])],
            [Paragraph('Date of Joining:', styles['BoldSmall']), Paragraph(employee.date_of_joining.strftime('%d-%b-%Y') if employee.date_of_joining else '-', styles['NormalSmall']),
             Paragraph('ESI No:', styles['BoldSmall']), Paragraph(employee.esi_number or '-', styles['NormalSmall'])],
        ]
        
        emp_table = Table(emp_info_data, colWidths=[1.5*inch, 2.5*inch, 1.5*inch, 2*inch])
        emp_table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#1a365d')),
            ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
            ('ALIGN', (0, 0), (-1, -1), 'LEFT'),
            ('FONTNAME', (0, 0), (-1, 0), 'Helvetica-Bold'),
            ('FONTSIZE', (0, 0), (-1, -1), 9),
            ('BOTTOMPADDING', (0, 0), (-1, 0), 8),
            ('BACKGROUND', (0, 1), (-1, -1), colors.HexColor('#f7fafc')),
            ('GRID', (0, 0), (-1, -1), 0.5, colors.HexColor('#e2e8f0')),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('TOPPADDING', (0, 1), (-1, -1), 4),
            ('BOTTOMPADDING', (0, 1), (-1, -1), 4),
        ]))
        story.append(emp_table)
        story.append(Spacer(1, 10))
        
        attendance_data = [
            [Paragraph('Attendance Summary', styles['SectionHeader']), '', '', ''],
            [Paragraph('Days in Month:', styles['BoldSmall']), Paragraph(str(record.days_worked + record.days_absent + record.days_leave), styles['NormalSmall']),
             Paragraph('Days Present:', styles['BoldSmall']), Paragraph(str(record.days_present), styles['NormalSmall'])],
            [Paragraph('Days Absent:', styles['BoldSmall']), Paragraph(str(record.days_absent), styles['NormalSmall']),
             Paragraph('Days on Leave:', styles['BoldSmall']), Paragraph(str(record.days_leave), styles['NormalSmall'])],
            [Paragraph('LOP Days:', styles['BoldSmall']), Paragraph(str(record.lop_days), styles['NormalSmall']),
             Paragraph('LOP Amount:', styles['BoldSmall']), Paragraph(f"Rs. {record.lop_amount:,.2f}", styles['NormalSmall'])],
        ]
        
        att_table = Table(attendance_data, colWidths=[1.5*inch, 2*inch, 1.5*inch, 2*inch])
        att_table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#1a365d')),
            ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
            ('FONTSIZE', (0, 0), (-1, -1), 9),
            ('BACKGROUND', (0, 1), (-1, -1), colors.HexColor('#f7fafc')),
            ('GRID', (0, 0), (-1, -1), 0.5, colors.HexColor('#e2e8f0')),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('TOPPADDING', (0, 1), (-1, -1), 4),
            ('BOTTOMPADDING', (0, 1), (-1, -1), 4),
        ]))
        story.append(att_table)
        story.append(Spacer(1, 15))
        
        component_values = PayrollComponentValue.query.filter_by(payroll_record_id=payroll_record_id).all()
        
        earnings = []
        deductions = []
        for cv in component_values:
            if cv.component:
                if cv.component.type == 'earning':
                    earnings.append([
                        Paragraph(cv.component.name, styles['NormalSmall']),
                        Paragraph(f"Rs. {float(cv.value):,.2f}", styles['RightAlign'])
                    ])
                else:
                    deductions.append([
                        Paragraph(cv.component.name, styles['NormalSmall']),
                        Paragraph(f"Rs. {float(cv.value):,.2f}", styles['RightAlign'])
                    ])
        
        max_rows = max(len(earnings), len(deductions), 1)
        while len(earnings) < max_rows:
            earnings.append([Paragraph('', styles['NormalSmall']), Paragraph('', styles['RightAlign'])])
        while len(deductions) < max_rows:
            deductions.append([Paragraph('', styles['NormalSmall']), Paragraph('', styles['RightAlign'])])
        
        earnings.append([
            Paragraph('<b>Total Earnings</b>', styles['BoldSmall']),
            Paragraph(f'<b>Rs. {record.total_earnings:,.2f}</b>', styles['RightAlign'])
        ])
        deductions.append([
            Paragraph('<b>Total Deductions</b>', styles['BoldSmall']),
            Paragraph(f'<b>Rs. {record.total_deductions:,.2f}</b>', styles['RightAlign'])
        ])
        
        salary_header = [
            Paragraph('Earnings', styles['SectionHeader']),
            Paragraph('Amount (Rs.)', styles['SectionHeader']),
            Paragraph('Deductions', styles['SectionHeader']),
            Paragraph('Amount (Rs.)', styles['SectionHeader'])
        ]
        
        salary_data = [salary_header]
        for i in range(max_rows + 1):
            row = [
                earnings[i][0], earnings[i][1],
                deductions[i][0], deductions[i][1]
            ]
            salary_data.append(row)
        
        salary_table = Table(salary_data, colWidths=[2*inch, 1.5*inch, 2*inch, 1.5*inch])
        salary_table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (-1, 0), colors.HexColor('#1a365d')),
            ('TEXTCOLOR', (0, 0), (-1, 0), colors.white),
            ('FONTSIZE', (0, 0), (-1, -1), 9),
            ('BACKGROUND', (0, 1), (1, -2), colors.HexColor('#f0fff4')),
            ('BACKGROUND', (2, 1), (3, -2), colors.HexColor('#fff5f5')),
            ('BACKGROUND', (0, -1), (-1, -1), colors.HexColor('#e6fffa')),
            ('GRID', (0, 0), (-1, -1), 0.5, colors.HexColor('#e2e8f0')),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('TOPPADDING', (0, 1), (-1, -1), 4),
            ('BOTTOMPADDING', (0, 1), (-1, -1), 4),
        ]))
        story.append(salary_table)
        story.append(Spacer(1, 15))
        
        net_data = [
            [Paragraph('NET SALARY', styles['SectionHeader']), Paragraph(f"Rs. {record.net_salary:,.2f}", styles['NetPayStyle'])]
        ]
        net_table = Table(net_data, colWidths=[3*inch, 4*inch])
        net_table.setStyle(TableStyle([
            ('BACKGROUND', (0, 0), (0, 0), colors.HexColor('#1a365d')),
            ('TEXTCOLOR', (0, 0), (0, 0), colors.white),
            ('BACKGROUND', (1, 0), (1, 0), colors.HexColor('#e6fffa')),
            ('FONTSIZE', (0, 0), (-1, -1), 11),
            ('GRID', (0, 0), (-1, -1), 1, colors.HexColor('#1a365d')),
            ('ALIGN', (1, 0), (1, 0), 'RIGHT'),
            ('VALIGN', (0, 0), (-1, -1), 'MIDDLE'),
            ('TOPPADDING', (0, 0), (-1, -1), 8),
            ('BOTTOMPADDING', (0, 0), (-1, -1), 8),
        ]))
        story.append(net_table)
        story.append(Spacer(1, 30))
        
        story.append(Paragraph("_" * 80, styles['NormalSmall']))
        story.append(Paragraph("This is a computer generated payslip and does not require signature.", styles['NormalSmall']))
        story.append(Spacer(1, 5))
        story.append(Paragraph(f"Generated on: {datetime.now().strftime('%d-%b-%Y %H:%M:%S')}", styles['NormalSmall']))
        
        doc.build(story)
        
        payslip = Payslip.query.filter_by(
            employee_id=employee.id,
            month=payroll_run.month,
            year=payroll_run.year
        ).first()
        
        if not payslip:
            payslip = Payslip(
                payroll_record_id=payroll_record_id,
                employee_id=employee.id,
                month=payroll_run.month,
                year=payroll_run.year,
                file_path=filepath
            )
            db.session.add(payslip)
        else:
            payslip.file_path = filepath
        
        db.session.commit()
        
        return {
            'payslip_id': payslip.id,
            'file_path': filepath,
            'filename': filename
        }
    
    def get_payslip_path(self, payslip_id):
        payslip = Payslip.query.get(payslip_id)
        if not payslip or not payslip.file_path:
            return None
        return payslip.file_path
