using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;
using Microsoft.Reporting.WinForms;
using System.IO;
using System.Data.SqlClient;
using System.Configuration;
namespace School_Management_System.Student
{
    public partial class Academic_yearReport : Form
    {
        SqlConnection conn;

        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();
        SqlDataAdapter adapter;
        DataSet ds; int rno = 0;

        public Academic_yearReport()
        {
            InitializeComponent();
        }

        private void Academic_yearReport_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'reportDataSet.student' table. You can move, or remove it, as needed.
          //  this.studentTableAdapter.AllStudent(this.reportDataSet.student);

           // this.reportViewer1.RefreshReport();
        }

        private void button4_Click(object sender, EventArgs e)
        {
            this.studentTableAdapter.AcademicYear(this.reportDataSet.student, admyearcom.Text);

            this.reportViewer1.RefreshReport();
            SavePDF(this.reportViewer1, "C:\\Users\\admin\\Downloads\\abc.xlsx");//xls

            loaddata();




        }
        public void loaddata()
        {
            conn = new SqlConnection(connstring1);
            adapter = new SqlDataAdapter("select class_id,name, no_of_std, no_of_chairs, no_of_tables, section_ from class ", conn);
            adapter.MissingSchemaAction = MissingSchemaAction.AddWithKey;
            ds = new DataSet();
            int i = adapter.Fill(ds, "class");
            MessageBox.Show(i.ToString());
        }


        public void SavePDF(ReportViewer viewer, string savePath)

        {
            //byte[] Bytes = viewer.LocalReport.Render(format: "xls", deviceInfo: "");

            //using (FileStream stream = new FileStream(savePath, FileMode.Create))
            //{
            //    stream.Write(Bytes, 0, Bytes.Length);
            //}
            Warning[] warnings;
            string[] streamids;
            string mimeType, encoding, extension;
            string filenameToSave = savePath;//"test.xlsx";

            LocalReport report = new LocalReport();
            /*
             define here everything about your report: rdlc file, parameters, options etc.
            */

            FileStream newFile = new FileStream(filenameToSave, FileMode.Create);
            string renderFormat = (filenameToSave.EndsWith(".xlsx") ? "EXCELOPENXML" : "Excel");
            byte[] bytes = viewer.LocalReport.Render(renderFormat, null, out mimeType, out encoding, out extension, out streamids, out warnings);
            newFile.Write(bytes, 0, bytes.Length);
            newFile.Close();
        }

    }
}
