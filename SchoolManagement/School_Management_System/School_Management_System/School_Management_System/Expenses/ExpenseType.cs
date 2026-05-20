using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data.SqlClient;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;
using System.Configuration;
using System.Windows.Forms;

namespace School_Management_System.Expenses
{
    public partial class ExpenseType : Form
    {
        SqlConnection conn;

        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();

        public ExpenseType()
        {
            InitializeComponent();
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            conn = new SqlConnection(connstring1);
            //string query = "INSERT INTO class (class_id,name, no_of_std, no_of_chairs, no_of_tables, section_) VALUES (" + +"'"+textBox6.Text + ',' + textBox1.Text + ',' + textBox2.Text + ',' + textBox3.Text + ',' + textBox4.Text + ',' + textBox5.Text + ')';
            // textBox1.Validating += new CancelEventHandler(TextBox_Validating1);

            //ValidateForm();


            string query = "Insert into ExpenseType (ExpenseType,Description) " +
                    "values (@id,@name)";
            SqlCommand cmd = new SqlCommand(query, conn);
            try
            {
                conn.Open();
                cmd.Parameters.AddWithValue("@id", textBox3.Text);
                cmd.Parameters.AddWithValue("@name", textBox1.Text);
               
                cmd.ExecuteNonQuery();
                Console.WriteLine("Records Inserted Successfully");
              
                this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
               //this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);


            }
            catch (SqlException ex)
            {
                MessageBox.Show("Error Generated. Details: " + ex.ToString());
            }
            finally
            {
                conn.Close();
                // Console.ReadKey();
            }


        }
        public string lbl;
        private void ExpenseType_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet1.ExpenseType' table. You can move, or remove it, as needed.
            this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
            // TODO: This line of code loads data into the 'publicDataSet1.ExpenseType' table. You can move, or remove it, as needed.
            this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
            lblexp.Text = lbl;
           
        }

        private void label1_Click(object sender, EventArgs e)
        {

        }

        private void textBox3_TextChanged(object sender, EventArgs e)
        {

        }

        private void label2_Click(object sender, EventArgs e)
        {

        }

        private void textBox1_TextChanged(object sender, EventArgs e)
        {

        }

        private void dataGridView1_CellContentClick(object sender, DataGridViewCellEventArgs e)
        {

        }

        private void lblexp_Click(object sender, EventArgs e)
        {

        }
    }
}
