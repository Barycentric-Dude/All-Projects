using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace School_Management_System.Assets
{
    public partial class UpdateAssets : Form
    {
        public UpdateAssets()
        {
            InitializeComponent();
        }

        private void UpdateAssets_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet11.AssetsType' table. You can move, or remove it, as needed.
            this.assetsTypeTableAdapter.Fill(this.publicDataSet11.AssetsType);
            // TODO: This line of code loads data into the 'publicDataSet1.assets' table. You can move, or remove it, as needed.
            this.assetsTableAdapter.Fill(this.publicDataSet1.assets);

        }

        private void btnadd_Click(object sender, EventArgs e)
        {

        }
    }
}
