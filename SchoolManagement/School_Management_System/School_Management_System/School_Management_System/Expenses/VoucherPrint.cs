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
    public partial class VoucherPrint : Form
    {
        public string recpno;
        public VoucherPrint()
        {
            InitializeComponent();
        }

        private void VoucherPrint_Load(object sender, EventArgs e)
        {
            this.expenseTableAdapter.Fill(this.reportDataSet.expense,recpno);
            this.reportViewer1.RefreshReport();
          
        }
    }
}
