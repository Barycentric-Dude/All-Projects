using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace School_Management_System.Fee
{
    public partial class Fee_Details : Form
    {
        public Fee_Details()
        {
            InitializeComponent();
        }

        private void dataGridView1_CellContentClick(object sender, DataGridViewCellEventArgs e)
        {

        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            using (Add_Fee fee = new Add_Fee())
            {
                fee.lbl = "Add New Fee";
                fee.ShowDialog();
                this.feeCollectionTableAdapter.Fill(this.publicDataSet.FeeCollection);

            }

        }

        private void btnupdate_Click(object sender, EventArgs e)
        {
            //using (Add_Fee fee = new Add_Fee())
            //{
            //    fee.lbl = "Update Fee";
            //    fee.ShowDialog();
            //}
            ReceiptPrint receiptPrint = new ReceiptPrint();
            receiptPrint.Show();
        }

        private void button3_Click(object sender, EventArgs e)
        {
            using (FeeMaster fee = new FeeMaster())
            {

                fee.ShowDialog();
            }
        }

        private void Fee_Details_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet.FeeCollection' table. You can move, or remove it, as needed.
            this.feeCollectionTableAdapter.Fill(this.publicDataSet.FeeCollection);
            // TODO: This line of code loads data into the 'publicDataSet.FeeCollection' table. You can move, or remove it, as needed.
            this.feeCollectionTableAdapter.Fill(this.publicDataSet.FeeCollection);
            // TODO: This line of code loads data into the 'publicDataSet.FeeCollection' table. You can move, or remove it, as needed.
            this.feeCollectionTableAdapter.Fill(this.publicDataSet.FeeCollection);

        }

        private void button1_Click(object sender, EventArgs e)
        {

            
            PrintReceipt receipt = new PrintReceipt();
            receipt.recpno = dataGridView1.CurrentRow.Cells[6].Value.ToString();
            receipt.Show();
        }
    }
}
