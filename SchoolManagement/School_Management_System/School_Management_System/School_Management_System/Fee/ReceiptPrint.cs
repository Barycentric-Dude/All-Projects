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
    public partial class ReceiptPrint : Form
    {
        public ReceiptPrint()
        {
            InitializeComponent();
        }

        private void ReceiptPrint_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet.FeeCollection' table. You can move, or remove it, as needed.
            this.feeCollectionTableAdapter.Fill(this.publicDataSet.FeeCollection);

            this.reportViewer1.RefreshReport();
            
        }
    }
}
