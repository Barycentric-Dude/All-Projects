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
    public partial class PrintReceipt : Form
    {
        public string recpno;
        public PrintReceipt()
        {
            InitializeComponent();
        }

        private void PrintReceipt_Load(object sender, EventArgs e)
        {

            // this.feeCollectionTableAdapter.Fill(this.publicDataSet.FeeCollection);
            this.feeCollectionTableAdapter.Fill(this.reportDataSet.FeeCollection, recpno);
            this.reportViewer1.RefreshReport();
            //this.reportViewer1.RefreshReport();
            //this.reportViewer1.RefreshReport();
        }
    }
}
