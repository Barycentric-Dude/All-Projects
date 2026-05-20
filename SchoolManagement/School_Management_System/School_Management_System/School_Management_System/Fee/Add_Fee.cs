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
    public partial class Add_Fee : Form
    {

        SqlConnection conn;

        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        public string recpno;

        public Add_Fee()
        {
            InitializeComponent();
        }

        public string lbl;
        private void Add_Fee_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet1.ExpenseType' table. You can move, or remove it, as needed.
            this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
            // TODO: This line of code loads data into the 'publicDataSet.ClassFeeMaster' table. You can move, or remove it, as needed.
            this.classFeeMasterTableAdapter.Fill(this.publicDataSet.ClassFeeMaster);
            // TODO: This line of code loads data into the 'publicDataSet.student' table. You can move, or remove it, as needed.
           // this.studentTableAdapter.Fill(this.publicDataSet.student);
            // TODO: This line of code loads data into the 'publicDataSet._class' table. You can move, or remove it, as needed.
           // this.classTableAdapter.Fill(this.publicDataSet._class);
            // TODO: This line of code loads data into the 'publicDataSet._class' table. You can move, or remove it, as needed.
           // this.classTableAdapter.Fill(this.publicDataSet._class);
            // TODO: This line of code loads data into the 'publicDataSet1.student' table. You can move, or remove it, as needed.
            // this.studentTableAdapter.Fill(this.publicDataSet1.student);
            // TODO: This line of code loads data into the 'publicDataSet1.student' table. You can move, or remove it, as needed.
            // this.studentTableAdapter.Fill(this.publicDataSet1.student);
            // TODO: This line of code loads data into the 'publicDataSet.student' table. You can move, or remove it, as needed.

            // TODO: This line of code loads data into the 'publicDataSet.ClassFeeMaster' table. You can move, or remove it, as needed.
            ///this.classFeeMasterTableAdapter.Fill(this.publicDataSet.ClassFeeMaster);
            // TODO: This line of code loads data into the 'publicDataSet._class' table. You can move, or remove it, as needed.
            // this.studentTableAdapter.Fill(this.publicDataSet.student);

            lblfee.Text = lbl;
            if (lblfee.Text=="Add New Fee")
            {
                btnadd.Text = "Add Fee";
            }
            else if (lblfee.Text=="Update Fee")
            {
                btnadd.Text = "Update Fee";
            }

        }

        private void label1_Click(object sender, EventArgs e)
        {

        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            this.validationProvider2.ValidationMessages(!this.validationProvider2.Validate());
            if (!this.validationProvider2.Validate())
            {
                MessageBox.Show("Error");
            }
            else
            {
                conn = new SqlConnection(connstring1);

                string message;

                SqlCommand cmd = new SqlCommand("InsertStudentFee", conn);
                cmd.CommandType = System.Data.CommandType.StoredProcedure;
                try
                {
                    cmd.Parameters.AddWithValue("@transdate", dateTimePicker2.Value.Date);

                    cmd.Parameters.AddWithValue("@feetype", comboBox1.Text);
                    cmd.Parameters.AddWithValue("@classid", cmbClassId.Text);//comboBox2
                    cmd.Parameters.AddWithValue("@studid", comboBox2.SelectedValue.ToString());    //comboBox2.Text);//textBox7
                    cmd.Parameters.AddWithValue("@Fname", textBox7.Text);
                    cmd.Parameters.AddWithValue("@amount", Convert.ToDouble(textBox5.Text));
                    cmd.Parameters.AddWithValue("@Lname", textBox1.Text);
                    cmd.Parameters.AddWithValue("@refno", reftxt.Text);
                    cmd.Parameters.AddWithValue("@transtype", TransactionType.Text);
                    cmd.Parameters.AddWithValue("@bankname", BankUPItxt.Text);
                    cmd.Parameters.AddWithValue("@transtxt", transtxt.Text);
                    cmd.Parameters.Add("@msg", SqlDbType.Char, 500);
                    cmd.Parameters.Add("@recpno", SqlDbType.Char, 500);
                    cmd.Parameters["@msg"].Direction = ParameterDirection.Output;
                    cmd.Parameters["@recpno"].Direction = ParameterDirection.Output;
                    conn.Open();
                    cmd.ExecuteNonQuery();
                    message = (string)cmd.Parameters["@msg"].Value;
                    recpno= (string)cmd.Parameters["@recpno"].Value;
                    conn.Close();
                    MessageBox.Show(message);
                    this.Close();

                }
                catch (SqlException ex)
                {
                    MessageBox.Show("Error Generated. Details: " + ex.ToString());
                }
                finally
                {
                    conn.Close();

                    //ReceiptPrint receiptPrint = new ReceiptPrint();
                    //receiptPrint.Show();
                    PrintReceipt receipt = new PrintReceipt();
                    receipt.recpno = recpno;
                    receipt.Show();
                }

                //MessageBox.Show(comboBox2.SelectedValue.ToString()) ;
            }
        }

        private void cmbClassId_SelectedIndexChanged(object sender, EventArgs e)
        {
            this.studentTableAdapter.FillBy(this.publicDataSet.student, cmbClassId.Text);
        }

        private void comboBox2_SelectedIndexChanged(object sender, EventArgs e)
        {
         
        }

        private void fillByToolStripButton_Click(object sender, EventArgs e)
        {
            try
            {
               // this.feesSumAdapter.FillBy(this.publicDataSet.FeesSum, new System.Nullable<int>(((int)(System.Convert.ChangeType(paramToolStripTextBox.Text, typeof(int))))));
            }
            catch (System.Exception ex)
            {
                System.Windows.Forms.MessageBox.Show(ex.Message);
            }

        }

        private void comboBox1_SelectedIndexChanged(object sender, EventArgs e)
        {

        }

        private void textBox1_TextChanged(object sender, EventArgs e)
        {

        }

        private void label2_Click(object sender, EventArgs e)
        {

        }

        private void label8_Click(object sender, EventArgs e)
        {

        }
    }
}
