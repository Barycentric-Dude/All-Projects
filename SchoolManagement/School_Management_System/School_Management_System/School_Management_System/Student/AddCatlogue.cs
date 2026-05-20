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

namespace School_Management_System.Student
{
    public partial class AddCatlogue : Form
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

        public AddCatlogue()
        {
            InitializeComponent();
        }

        private void dataGridView1_CellContentClick(object sender, DataGridViewCellEventArgs e)
        {

        }

        private void textBox15_TextChanged(object sender, EventArgs e)
        {

        }

        private void label20_Click(object sender, EventArgs e)
        {

        }

        private void textBox16_TextChanged(object sender, EventArgs e)
        {

        }

        private void label21_Click(object sender, EventArgs e)
        {

        }

        private void textBox17_TextChanged(object sender, EventArgs e)
        {

        }

        private void textBox18_TextChanged(object sender, EventArgs e)
        {

        }

        private void label22_Click(object sender, EventArgs e)
        {

        }

        private void label23_Click(object sender, EventArgs e)
        {

        }

        private void button1_Click(object sender, EventArgs e)
        {

        }

        private void label10_Click(object sender, EventArgs e)
        {

        }

        private void textBox1_TextChanged(object sender, EventArgs e)
        {

        }

        private void label1_Click(object sender, EventArgs e)
        {

        }

        private void AddCatlogue_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet._class' table. You can move, or remove it, as needed.
            this.classTableAdapter.Fill(this.publicDataSet._class);
            // TODO: This line of code loads data into the 'publicDataSet.AddStudentCatlog' table. You can move, or remove it, as needed.
            this.addStudentCatlogTableAdapter.Fill(this.publicDataSet.AddStudentCatlog);
            // TODO: This line of code loads data into the 'publicDataSet.AddStudentCatlog' table. You can move, or remove it, as needed.
            this.addStudentCatlogTableAdapter.Fill(this.publicDataSet.AddStudentCatlog);



        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            this.validationProvider1.ValidationMessages(!this.validationProvider1.Validate());
            if (this.validationProvider1.Validate())
            {
                conn = new SqlConnection(connstring1);

                cmd = new SqlCommand("AddCatlog", conn);
                cmd.CommandType = System.Data.CommandType.StoredProcedure;
                cmd.Parameters.AddWithValue("@sysidtxt", sysidtxt.Text);
                cmd.Parameters.AddWithValue("@fname", fnametxt.Text);
                cmd.Parameters.AddWithValue("@lname", Lnametxt.Text);
                cmd.Parameters.AddWithValue("@admyear", admyearcom.Text);
                cmd.Parameters.AddWithValue("@admclasstcom", admclasstcom.Text);
                cmd.Parameters.AddWithValue("@admdate", admdate.Value.Date);
                cmd.Parameters.AddWithValue("@catdate", catloguedate.Value.Date);
                cmd.Parameters.AddWithValue("@monthcom", monthcom.Text);
                cmd.Parameters.AddWithValue("@yearcom", yearcom.Text);
                cmd.Parameters.AddWithValue("@teachname", teachername.Text);
                conn.Open();
                cmd.ExecuteNonQuery();
                conn.Close();
                this.addStudentCatlogTableAdapter.Fill(this.publicDataSet.AddStudentCatlog);
                sysidtxt.Text = "";
                fnametxt.Text = "";
                Lnametxt.Text = "";
                monthcom.Text = "";
                yearcom.Text = "";
                teachername.Text = "";
            }
        }

        private void dataGridView1_CellEnter(object sender, DataGridViewCellEventArgs e)
        {
            fnametxt.Text = dataGridView1.CurrentRow.Cells[1].Value.ToString();
            Lnametxt.Text = dataGridView1.CurrentRow.Cells[2].Value.ToString();
            admclasstcom.Text = dataGridView1.CurrentRow.Cells[3].Value.ToString();
            //admyearcom.Text = dataGridView1.CurrentRow.Cells[4].Value.ToString();
            if (dataGridView1.CurrentRow.Cells[5].Value.ToString()!="")
            admdate.Value = Convert.ToDateTime(dataGridView1.CurrentRow.Cells[5].Value.ToString());
            sysidtxt.Text = dataGridView1.CurrentRow.Cells[0].Value.ToString();

        }

        private void admdate_ValueChanged(object sender, EventArgs e)
        {

        }

        private void label7_Click(object sender, EventArgs e)
        {

        }
    }
}
