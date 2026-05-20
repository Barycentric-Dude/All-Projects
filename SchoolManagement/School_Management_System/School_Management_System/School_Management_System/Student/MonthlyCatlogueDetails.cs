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
using System.Windows.Forms;
using Microsoft;

namespace School_Management_System.Student
{
    public partial class MonthlyCatlogueDetails : Form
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


        public MonthlyCatlogueDetails()
        {
            InitializeComponent();
        }

        private void MonthlyCatlogueDetails_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet._class' table. You can move, or remove it, as needed.
            this.classTableAdapter.Fill(this.publicDataSet._class);
            // TODO: This line of code loads data into the 'publicDataSet._class' table. You can move, or remove it, as needed.
            this.classTableAdapter.Fill(this.publicDataSet._class);

        }

        private void label4_Click(object sender, EventArgs e)
        {

        }

        private void admclasstcom_SelectedIndexChanged(object sender, EventArgs e)
        {

        }

        private void label10_Click(object sender, EventArgs e)
        {

        }

        private void monthcom_SelectedIndexChanged(object sender, EventArgs e)
        {

        }

        private void label11_Click(object sender, EventArgs e)
        {

        }

        private void yearcom_SelectedIndexChanged(object sender, EventArgs e)
        {

        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            conn = new SqlConnection(connstring1);
            DataTable dt = new DataTable();
            string query = "select Monthname as Month,Year as Year,classid as Class,Rollno as RollNo,Fname as [First Name] ,Lname as [Last Name],Dob as [Date Of Birth],castId as Cast,d1 as [1],d2 as [2],	d3 as [3],	d4 as [4],	d5 as [5],	d6 as [6],	d7 as [7],	d8 as [8],	d9 as [9],	d10 as [10],	d11 as [11],d12 as [12],	d13 as [13],	d14 as [14],	d15 as [15],	d16 as [16],	d17 as [17],	d18 as [18],	d19 as [19],	d20 as [20],	d21 as [21],	d22 as [22],	d23 as [23],	d24 as [24],	d25 as [25],	d26 as [26],	d27 as [27],	d28 as [28],	d29 as [29],	d30 as [30],	d31 as [31]from MonthlyCatlogue  where   classid=@class  and     (MonthName=@monthname and Year=@year) ";
            SqlCommand cmd = new SqlCommand(query, conn);
            cmd.Parameters.AddWithValue("@monthname", monthcom.Text);
            cmd.Parameters.AddWithValue("@year", yearcom.Text);
            cmd.Parameters.AddWithValue("@class", admclasstcom.Text);
            conn.Open();
            cmd.ExecuteNonQuery();

            using (SqlDataAdapter adap = new SqlDataAdapter(cmd))
            {
                // DataTable dt = new DataTable();
                adap.Fill(dt);
                dataGridView1.DataSource = dt;
            }
            conn.Close();


        }

        private void button1_Click(object sender, EventArgs e)
        {

        }
    }
    
}
