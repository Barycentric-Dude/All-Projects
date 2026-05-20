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
    public partial class Expense : Form
    {
        SqlConnection conn;

        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();

        public Expense()
        {
            InitializeComponent();
        }

        public string lbl;
        private void Expense_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet1.ExpenseType' table. You can move, or remove it, as needed.
            this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
            lblexp.Text = lbl;
            if (lblexp.Text== "Add New Expense")
            {
                btnadd.Text = "Add Expense";

            }
            else if (lblexp.Text== "Add New Expense")
            {
                btnadd.Text = "Update Expense";
            }
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            string recno=(DateTime.Now.ToString("yyyyMMddHHmmss"));
            this.validationProvider2.ValidationMessages(!this.validationProvider2.Validate());
            if (!this.validationProvider2.Validate())
            {
                MessageBox.Show("Error");
            }
            else
            {
                if(vouchertype.Text=="Payment")
                {
                    decimal amt;
                    decimal.TryParse(textBox2.Text,out amt);
                    if(amt<0)
                    {

                    }
                    else
                    {
                        textBox2.Text = "-" + textBox2.Text;
                    }
                }
                conn = new SqlConnection(connstring1);
                //VoucherType   BankAppname   RefNo   PaymentMode
               
                string query = "Insert into Expense ( ex_type,name_,date_,amount,descripition,Billno,BillAddress,BillDate,VoucherType,PaymentMode,RefNo,BankAppname,RecNo ) " +
                    "values (@id,@name,@date,@amount,@description,@billno,@billaddress,@billdate,@vouchertype,@paymode,@Refno,@bankaap,@recno)";
                SqlCommand cmd = new SqlCommand(query, conn);
                try
                {
                    conn.Open();
                    cmd.Parameters.AddWithValue("@id", comboBox1.Text);
                    cmd.Parameters.AddWithValue("@name", textBox1.Text);
                    cmd.Parameters.AddWithValue("@date", dateTimePicker1.Value.Date);
                    cmd.Parameters.AddWithValue("@amount", Convert.ToDecimal(textBox2.Text));
                    cmd.Parameters.AddWithValue("@description", richTextBox1.Text);
                    cmd.Parameters.AddWithValue("@billno", textBox3.Text);
                    cmd.Parameters.AddWithValue("@billaddress", textBox4.Text);
                    cmd.Parameters.AddWithValue("@billdate", dateTimePicker2.Value.Date);
                    cmd.Parameters.AddWithValue("@vouchertype", vouchertype.Text);
                    cmd.Parameters.AddWithValue("@paymode", paymode.Text);
                    cmd.Parameters.AddWithValue("@Refno", reftxt.Text);
                    cmd.Parameters.AddWithValue("@bankaap", BankUPItxt.Text);
                    cmd.Parameters.AddWithValue("@recno",recno);
                    cmd.ExecuteNonQuery();
                    MessageBox.Show("Expense Records Inserted Successfully");

                    this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
                    this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);


                }
                catch (SqlException ex)
                {
                    MessageBox.Show("Error Generated. Details: " + ex.ToString());
                }
                finally
                {
                    conn.Close();
                    VoucherPrint vouch = new VoucherPrint();
                    vouch.recpno = recno;
                    vouch.Show();
                    // Console.ReadKey();
                }
            }

        }

        private void label12_Click(object sender, EventArgs e)
        {

        }

        private void label4_Click(object sender, EventArgs e)
        {

        }

        private void dateTimePicker1_ValueChanged(object sender, EventArgs e)
        {

        }

        private void label5_Click(object sender, EventArgs e)
        {

        }
    }
}
