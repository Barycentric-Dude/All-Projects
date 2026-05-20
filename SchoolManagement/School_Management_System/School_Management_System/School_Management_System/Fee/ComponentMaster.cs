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
    public partial class ComponentMaster : Form
    {
        public ComponentMaster()
        {
            InitializeComponent();
        }

        private void ComponentMaster_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet.ComponentMaster' table. You can move, or remove it, as needed.
            this.componentMasterTableAdapter.Fill(this.publicDataSet.ComponentMaster);

        }

        private void btnadd_Click(object sender, EventArgs e)
        {

        }
    }
}
