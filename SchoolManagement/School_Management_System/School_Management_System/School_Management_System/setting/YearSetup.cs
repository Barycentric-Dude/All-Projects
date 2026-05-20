using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace School_Management_System.setting
{
    public partial class YearSetup : Form
    {
        public YearSetup()
        {
            InitializeComponent();
        }

        private void New_Click(object sender, EventArgs e)
        {
            var picker = new DateTimePicker();
            Form f = new Form();
            f.Controls.Add(picker);

            var result = f.ShowDialog();
            if (result == DialogResult.OK)
            {
                //get selected date
            }
        }
    }
}
