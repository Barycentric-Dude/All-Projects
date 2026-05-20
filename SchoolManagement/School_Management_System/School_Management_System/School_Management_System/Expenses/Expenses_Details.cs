using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace School_Management_System.Expenses
{
    public partial class Expenses_Details : Form
    {
        public Expenses_Details()
        {
            InitializeComponent();
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            using (Expense exp = new Expense())
            {
                exp.lbl = "Add New Expense";
                
                exp.ShowDialog();
                this.expenseTableAdapter.Fill(this.publicDataSet1.expense);
            }
        }

        private void btnupdate_Click(object sender, EventArgs e)
        {
            /*using (Expense exp = new Expense())
            {
                exp.lbl = "Update Expense";
                exp.ShowDialog();
            }*/
            using (ExpenseType  exp = new ExpenseType())
            {
                exp.lbl = "Add Expense Type";
                // = "Update Expense";
                exp.ShowDialog();
            }

        }

        private void Expenses_Details_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet1.ExpenseType' table. You can move, or remove it, as needed.
            this.expenseTypeTableAdapter.Fill(this.publicDataSet1.ExpenseType);
            // TODO: This line of code loads data into the 'publicDataSet1.expense' table. You can move, or remove it, as needed.
            this.expenseTableAdapter.Fill(this.publicDataSet1.expense);
           
        }

        private void comboBox1_SelectedIndexChanged(object sender, EventArgs e)
        {

            if (comboBox1.SelectedItem == "Date")
            {
                textBox1.Visible = false;
                comboBox2.Visible = false;
                dateTimePicker1.Visible = true;
                dateTimePicker1.Location = new Point(899, 23);
            }
            else if(comboBox1.SelectedItem== "Expense type")
            {
                comboBox2.Visible = true;
                comboBox2.Location = new Point(899, 19);
                
                textBox1.Visible = false;
                dateTimePicker1.Visible = false;

            }
            else
            {
                comboBox2.Visible = false;
                textBox1.Visible = true;
                textBox1.Location = new Point(899, 23);
                dateTimePicker1.Visible = false;
            }
        }
        ///
        public DateTimePicker Datecontrol()
        {
            // Creating and setting the
            // properties of the Label
            Label l = new Label();
            l.Location = new Point(183, 162);
            l.Size = new Size(172, 20);
            l.Text = "Select Date and Time";
            l.Font = new Font("Comic Sans MS", 12);

            // Adding this control
            // to the form
            this.Controls.Add(l);

            // Creating and setting the
            // properties of the DateTimePicker
            DateTimePicker d = new DateTimePicker();
            d.Location = new Point(899, 23);
            d.Size = new Size(292, 26);
            d.MaxDate = new DateTime(2500, 12, 20);
            d.MinDate = new DateTime(1753, 1, 1);
            d.Format = DateTimePickerFormat.Long;
            d.Name = "MyPicker";
            d.Font = new Font("Comic Sans MS", 12);
            d.Visible = true;
            d.Value = DateTime.Today;

            // Adding this control
            // to the form
            this.Controls.Add(d);
            return d;
        }

        private void button4_Click(object sender, EventArgs e)
        {
            string parm = comboBox2.Text;
            this.expenseTableAdapter.FillBy(this.publicDataSet1.expense,parm);
        }

        private void panel1_Paint(object sender, PaintEventArgs e)
        {

        }

        private void comboBox2_SelectedIndexChanged(object sender, EventArgs e)
        {
            string parm = comboBox2.Text;
            this.expenseTableAdapter.FillBy(this.publicDataSet1.expense, parm);
        }

        private void textBox1_TextChanged(object sender, EventArgs e)
        {
            string parm = textBox1.Text;
            this.expenseTableAdapter.FillBy1(this.publicDataSet1.expense, parm);
        }

        private void dateTimePicker1_ValueChanged(object sender, EventArgs e)
        {
            string parm =Convert.ToString(dateTimePicker1.Value.ToString("yyyy-MM-dd"));
            this.expenseTableAdapter.FillBy2(this.publicDataSet1.expense, parm);
        }

        private void button3_Click(object sender, EventArgs e)
        {
            VoucherPrint voucher = new VoucherPrint();
            voucher.recpno = dataGridView1.CurrentRow.Cells[0].Value.ToString();
            voucher.Show();
        }
        //
    }
}
