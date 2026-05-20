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

namespace School_Management_System.Assets
{
    public partial class add_assets : Form
    {
        SqlConnection conn;

        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();

        public add_assets()
        {
            InitializeComponent();
        }
        public string lbl;
        private void add_assets_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet1.AssetsType' table. You can move, or remove it, as needed.
            this.assetsTypeTableAdapter.Fill(this.publicDataSet1.AssetsType);
            lblast.Text = lbl;
            if (lblast.Text == "Add New Assets")
            {
                btnadd.Text = "Add Assets";
            }
            else if (lblast.Text == "Update Assets")
            {
                btnadd.Text = "Update Assets";

            }

        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            int qt, openqy;
            qt = 0;
            openqy = 0;


            this.validationProvider2.ValidationMessages(!this.validationProvider2.Validate());
            if (!this.validationProvider2.Validate())
            {
                MessageBox.Show("Error");
            }
            else
            {
                openqy = Convert.ToInt32(openqty.Text);
                if (comboBox2.Text == "Outward" )//|| comboBox2.Text == "Reverse")
                {
                    MessageBox.Show("Outward Entry");

                    
                    qt= Convert.ToInt32(textBox3.Text);
                    textBox3.Text = "-" + textBox3.Text;
                }
                conn = new SqlConnection(connstring1);
                //     as_id, type_, name_, date_, amount, descripition, Qty, NumberSeq
                string query = "Insert into assets (type_,name_,date_,amount,descripition,Qty,NumberSeq,Active,ItemType) " +
                      "values (@id,@name,@date,@amount,@description,@qty,@numcode,@active,@ItemType)";
                SqlCommand cmd = new SqlCommand(query, conn);
                try
                {
                    conn.Open();
                    cmd.Parameters.AddWithValue("@id", comboBox1.Text);
                    cmd.Parameters.AddWithValue("@name", textBox1.Text);
                    cmd.Parameters.AddWithValue("@date", dateTimePicker1.Value.Date);
                    cmd.Parameters.AddWithValue("@amount", Convert.ToDecimal(textBox2.Text));
                    cmd.Parameters.AddWithValue("@description", richTextBox1.Text);
                    cmd.Parameters.AddWithValue("@qty", textBox3.Text);
                    cmd.Parameters.AddWithValue("@numcode", textBox4.Text);
                    cmd.Parameters.AddWithValue("@active", "YES");
                    cmd.Parameters.AddWithValue("@ItemType", comboBox2.Text);
                    if(openqy>=qt  && 0 <= qt)
                    {
                        cmd.ExecuteNonQuery();
                        MessageBox.Show("Assets Records Inserted Successfully");
                        conn.Close();
                        this.Close();
                    }
                    else
                    {
                        MessageBox.Show("Invalid Data Entry");
                        conn.Close();
                    }
                    //cmd.ExecuteNonQuery();
                   // MessageBox.Show("Assets Records Inserted Successfully");
                 //   this.Close();
                    // cmd.Parameters.AddWithValue("@billdate", dateTimePicker2.Value.Date);

                    // this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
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
        }

        private void lblast_Click(object sender, EventArgs e)
        {

        }

        private void comboBox1_SelectedIndexChanged(object sender, EventArgs e)
        {
           // this.assetsTypeTableAdapter.Fill(this.publicDataSet1.AssetsType);
        }
    }
}
