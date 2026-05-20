using School_Management_System.Class;
using School_Management_System.Employee;
using School_Management_System.Expenses;
using School_Management_System.Parent;
using School_Management_System.Student;
using School_Management_System.Subjects;
using School_Management_System.Teacher;
using School_Management_System.Fee;
using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;
using System.Windows.Forms.Layout;
using School_Management_System.Salary;
using School_Management_System.Paper;
using School_Management_System.Examination;







namespace School_Management_System
{
    public partial class Form1 : Form
    {
        public StatusBarPanel panel22;
        public Form1()
        {
            InitializeComponent();
            panel22.Width = 300;
            panel22.Text = "Hear Goes the Message";
           
        }

        private void menuStrip1_ItemClicked(object sender, ToolStripItemClickedEventArgs e)
        {

        }

        private void addClassToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Class_Details cls = new Class_Details();
            cls.MdiParent = Form1.ActiveForm;
            cls.Show();
        }

        private void addParentToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Parent_Details prnt = new Parent_Details();
            prnt.MdiParent = Form1.ActiveForm;
            prnt.Show();
        }

        private void addStudentToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Student_Details std = new Student_Details();
            std.MdiParent = Form1.ActiveForm;
            std.Show();
        }

        private void newSubjectToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Subjects_Details sub = new Subjects_Details();
            sub.MdiParent = Form1.ActiveForm;
            sub.Show();

        }

        private void addTeacherToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Teacher_Details teacher = new Teacher_Details();
            teacher.MdiParent = Form1.ActiveForm;
            teacher.Show();
        }

        private void staffEmployeeToolStripMenuItem_Click(object sender, EventArgs e)
        {

        }

        private void addNewEmployeeToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Employee_Details emp = new Employee_Details();
            emp.MdiParent = Form1.ActiveForm;
            emp.Show();

        }

        private void addExpenseToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Expenses_Details exp = new Expenses_Details();
            exp.MdiParent = Form1.ActiveForm;
            exp.Show();
        }

        private void newFeeToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Fee_Details fe = new Fee_Details();
            fe.MdiParent = Form1.ActiveForm;
            fe.Show();

        }

        private void newSalaryToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Salary_Details sal = new Salary_Details();
            sal.MdiParent = Form1.ActiveForm;
            sal.Show();
        }

        private void addPaperToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Paper_Details paper_Detials = new Paper_Details();
            paper_Detials.MdiParent = Form1.ActiveForm;
            paper_Detials.Show();
        }

        private void newExamToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Exam_Details ex = new Exam_Details();
            ex.MdiParent = Form1.ActiveForm;
            ex.Show();
        }

        private void newNoticesToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Noticses.Notices_DEtails ns = new Noticses.Notices_DEtails();
            ns.MdiParent = Form1.ActiveForm;
            ns.Show();
        }

        private void newTestToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Test.Test_Details td = new Test.Test_Details();
            td.MdiParent = Form1.ActiveForm;
            td.Show();
        }

        private void attendanceDetailsToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Attendance.Staff_Attendance.Staff_Attendance sa = new Attendance.Staff_Attendance.Staff_Attendance();
            sa.MdiParent = Form1.ActiveForm;
            sa.Show();
        }

        private void studentAttendanceToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Attendance.Student.Student_attendance sa = new Attendance.Student.Student_attendance();
            sa.MdiParent = Form1.ActiveForm;
            sa.Show();
        }

        private void addAssetsToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Assets.Assets_Details ass = new Assets.Assets_Details();
            ass.MdiParent = Form1.ActiveForm;
            ass.Show();
        }

        private void userToolStripMenuItem_Click(object sender, EventArgs e)
        {
            setting.Users usr = new setting.Users();
            usr.MdiParent = Form1.ActiveForm;
            usr.Show();
        }

        private void reportsToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Reporting rp = new Reporting();
            rp.MdiParent = Form1.ActiveForm;
            rp.Show();
        }

        private void Form1_Load(object sender, EventArgs e)
        {
            this.CreateMyStatusBar();
        }

        private void addCatalogueToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Student.AddCatlogue addcat= new AddCatlogue();
            addcat.MdiParent = Form1.ActiveForm;
            addcat.Show();

        }

        private void monthlyCatalogueToolStripMenuItem_Click(object sender, EventArgs e)
        {
            Student.MonthlyCatlogueDetails mthcat = new MonthlyCatlogueDetails();
            mthcat.MdiParent = Form1.ActiveForm;
            mthcat.Show();
        }

        private void yearSetupToolStripMenuItem_Click(object sender, EventArgs e)
        {
            setting.YearSetup yearset = new setting.YearSetup();
            yearset.MdiParent = Form1.ActiveForm;
            yearset.Show();


        }
        private void CreateMyStatusBar()
        {
            // Create a StatusBar control.
            StatusBar statusBar1 = new StatusBar();
            // Create two StatusBarPanel objects to display in the StatusBar.
            StatusBarPanel panel1 = new StatusBarPanel();
            StatusBarPanel panel2 = new StatusBarPanel();
            StatusBarPanel panel3 = new StatusBarPanel();
            StatusBarPanel panel4 = new StatusBarPanel();

            
            panel1.BorderStyle = StatusBarPanelBorderStyle.Sunken;
            panel1.Text = "Ready...";
            panel1.AutoSize = StatusBarPanelAutoSize.Spring;

            panel2.BorderStyle = StatusBarPanelBorderStyle.Raised;
            panel2.ToolTipText = "Started: " + System.DateTime.Now.ToShortTimeString();
            panel2.Text = System.DateTime.Today.ToLongDateString();
            panel2.AutoSize = StatusBarPanelAutoSize.Spring;

            panel3.BorderStyle = StatusBarPanelBorderStyle.Sunken;
            panel3.Text = "Caps";
            panel3.AutoSize = StatusBarPanelAutoSize.Spring;

            panel4.BorderStyle = StatusBarPanelBorderStyle.Sunken;
            panel4.Text = "Num";
            panel4.AutoSize = StatusBarPanelAutoSize.Spring;

            statusBar1.ShowPanels = true;
            statusBar1.Panels.Add(panel1);
            statusBar1.Panels.Add(panel2); 
            statusBar1.Panels.Add(panel3);
            statusBar1.Panels.Add(panel4);
            StatusBar statusBar2 = new StatusBar();
            // Create two StatusBarPanel objects to display in the StatusBar.
            //StatusBarPanel panel22 = new StatusBarPanel();
            statusBar2.ShowPanels = true;
            statusBar2.Panels.Add(panel22);
            // Add the StatusBar to the form.
            this.Controls.Add(statusBar1);
            this.Controls.Add(statusBar2);
        }

        private void showMessage1ToolStripMenuItem_Click(object sender, EventArgs e)
        {
            
        }
    }
}
