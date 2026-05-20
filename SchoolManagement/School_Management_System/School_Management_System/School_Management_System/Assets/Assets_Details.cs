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
    public partial class Assets_Details : Form
    {
        public Assets_Details()
        {
            InitializeComponent();
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            using (add_assets add = new add_assets())
            {
                add.lbl = "Add New Assets";
                add.ShowDialog();
                this.assetsTableAdapter.Fill(this.publicDataSet1.assets);
            }
        }

        private void btnupdate_Click(object sender, EventArgs e)
        {
            using (AssetsType add = new AssetsType())
            {
               // add.lbl = "Update Assets";
                add.ShowDialog();
            }
        }

        private void Assets_Details_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet1.assets' table. You can move, or remove it, as needed.
          //  this.assetsTableAdapter.Fill(this.publicDataSet1.assets);
            // TODO: This line of code loads data into the 'publicDataSet1.assets' table. You can move, or remove it, as needed.
            //this.assetsTableAdapter.Fill(this.publicDataSet1.assets);
            // TODO: This line of code loads data into the 'publicDataSet11.assets' table. You can move, or remove it, as needed.
            
            // TODO: This line of code loads data into the 'publicDataSet1.assets' table. You can move, or remove it, as needed.
            this.assetsTableAdapter.Fill(this.publicDataSet1.assets);

        }

        private void button3_Click(object sender, EventArgs e)
        {
            using (UpdateAssets add = new UpdateAssets())
            {
               
                add.ShowDialog();
               // this.assetsTableAdapter.Fill(this.publicDataSet1.assets);
            }
        }

        private void button4_Click(object sender, EventArgs e)
        {
            if (button4.Text == "Search" && comboBox1.Text == "ItemGroup")
            {
                this.assetsTableAdapter.FillBy(this.publicDataSet1.assets, comboBox2.Text);
                button4.Text = "Refresh";
            }
            else if (button4.Text == "Search" && comboBox1.Text == "Active")
            {
                button4.Text = "Refresh";
                this.assetsTableAdapter.FillBy2(this.publicDataSet1.assets, "Yes");
            }
            else if (button4.Text == "Search" && comboBox1.Text == "Deactive")
            {
                button4.Text = "Refresh";
                this.assetsTableAdapter.FillBy2(this.publicDataSet1.assets, "NO");
            }
            else
            {
                this.assetsTableAdapter.Fill(this.publicDataSet1.assets);
                button4.Text = "Search";
            }
        }
    }
}
