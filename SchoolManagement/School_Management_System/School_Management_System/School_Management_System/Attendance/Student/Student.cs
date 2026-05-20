using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data.SqlClient;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Data;
using System.Drawing;
using System.Drawing.Imaging;
using System.IO;
using System.Threading.Tasks;
using System.Windows.Forms;
using System.Configuration;
using System.Windows.Forms;

namespace School_Management_System.Attendance.Student
{
    public partial class Student : Form
    {
        SqlConnection conn;

        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        SqlCommand cmd = new SqlCommand();
        ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();
        SqlDataAdapter adapter;
        DataSet ds; int rno = 0;
        MemoryStream ms;
        byte[] photo_aray;
        public Student()
        {
            InitializeComponent();
        }

        private void Student_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet._class' table. You can move, or remove it, as needed.
            this.classTableAdapter.Fill(this.publicDataSet._class);

        }

        private void comboBox2_SelectedIndexChanged(object sender, EventArgs e)
        {
            conn = new SqlConnection(connstring1);
            DataTable dt = new DataTable();
           
            SqlCommand cmd = new SqlCommand("select classid as Class ,RollNo as [Roll No],Fname as [Name],LName as [Last Name],MonthName as Month,Year as [Year] from MonthlyCatlogue  where   classid=@class  and     (MonthName=@monthname and Year=@year) ", conn);
            cmd.Parameters.AddWithValue("@monthname", monthcom.Text);
            cmd.Parameters.AddWithValue("@year", yearcom.Text);
            cmd.Parameters.AddWithValue("@class", classid.Text);
            conn.Open();
            cmd.ExecuteNonQuery();
                      
            using (SqlDataAdapter adap = new SqlDataAdapter(cmd))
            {
                // DataTable dt = new DataTable();
                adap.Fill(dt);
              //  dataGridView1
                dataGridView1.DataSource = dt;
            }
            conn.Close();
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            conn = new SqlConnection(connstring1);
            conn.Open();
            for (int i = 0; i < dataGridView1.Rows.Count; i++)
            {
                var cell = dataGridView1.Rows[i].Cells[0].Value;
                if (cell==null)
                {

                }
                else
                {
                    cmd = new SqlCommand("UpdateAttendance", conn);
                    cmd.CommandType = System.Data.CommandType.StoredProcedure;
                    cmd.Parameters.AddWithValue("@status", dataGridView1.Rows[i].Cells[0].Value.ToString());
                    cmd.Parameters.AddWithValue("@class", dataGridView1.Rows[i].Cells[1].Value.ToString());
                    cmd.Parameters.AddWithValue("@rollno", Convert.ToInt16(dataGridView1.Rows[i].Cells[2].Value.ToString()));
                    cmd.Parameters.AddWithValue("@month", dataGridView1.Rows[i].Cells[5].Value.ToString());
                    cmd.Parameters.AddWithValue("@year", dataGridView1.Rows[i].Cells[6].Value.ToString());
                    cmd.Parameters.AddWithValue("@admdate", attendDate.Value.Date);

                    //cmd.Parameters.AddWithValue("@monthcom", monthcom.Text);


                    cmd.ExecuteNonQuery();
                }
            }
            conn.Close();
        }

        private void dataGridView1_DefaultValuesNeeded(object sender, DataGridViewRowEventArgs e)
        {
            e.Row.Cells[0].Value = "PP";
        }
    }
}
