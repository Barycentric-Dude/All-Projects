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
using System.Data;


namespace School_Management_System.Fee
{
    public partial class FeeMaster : Form
    {

        SqlConnection conn;

        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();


        public FeeMaster()
        {
            InitializeComponent();
        }

        private void label1_Click(object sender, EventArgs e)
        {

        }

        private void comboBox2_SelectedIndexChanged(object sender, EventArgs e)
        {

        }

        private void FeeMaster_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet1.FeeMaster' table. You can move, or remove it, as needed.
            this.feeMasterTableAdapter.Fill(this.publicDataSet1.FeeMaster);

            this.classTableAdapter.Fill(this.publicDataSet1._class);

        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            this.validationProvider2.ValidationMessages(!this.validationProvider2.Validate());
            if (!this.validationProvider2.Validate())
            {
                MessageBox.Show("Invalid Data Entry");
            }
            else
            {
                conn = new SqlConnection(connstring1);

                string message;
                //string query = "Insert into FeeMaster (ClassId ,Year,Amount,Active) " +
                //  "values (@id,@year,@amount,@active)";
                //SqlCommand cmd = new SqlCommand(query, conn);
                // int id = Convert.ToInt32(dataGridView1.CurrentRow.Cells[0].ToString());
                SqlCommand cmd = new SqlCommand("InsertFeeMaster", conn);
                cmd.CommandType = System.Data.CommandType.StoredProcedure;
                try
                {
                    //conn.Open();
                    cmd.Parameters.AddWithValue("@id", comboBox2.Text.Trim());
                    cmd.Parameters.AddWithValue("@year", comboBox1.Text.Trim());
                    cmd.Parameters.AddWithValue("@amount", Convert.ToDouble(textBox4.Text.Trim()));
                    // cmd.Parameters.AddWithValue("@active", comboBox3.Text);
                    cmd.Parameters.Add("@msg", SqlDbType.Char, 500);
                    cmd.Parameters["@msg"].Direction = ParameterDirection.Output;
                    conn.Open();
                    cmd.ExecuteNonQuery();
                    message = (string)cmd.Parameters["@msg"].Value;
                    conn.Close();
                    MessageBox.Show(message);

                    // Console.WriteLine("Records Inserted Successfully");

                    //this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
                    //this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
                    this.feeMasterTableAdapter.Fill(this.publicDataSet1.FeeMaster);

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
        }

        private void dataGridView1_CellEnter(object sender, DataGridViewCellEventArgs e)
        {
            comboBox1.Text = dataGridView1.CurrentRow.Cells[2].Value.ToString().Trim();
            comboBox2.Text = dataGridView1.CurrentRow.Cells[1].Value.ToString().Trim();
              textBox4.Text = dataGridView1.CurrentRow.Cells[3].Value.ToString().Trim();
           // comboBox3.Text = dataGridView1.CurrentRow.Cells[4].Value.ToString();
        }
    }
}
