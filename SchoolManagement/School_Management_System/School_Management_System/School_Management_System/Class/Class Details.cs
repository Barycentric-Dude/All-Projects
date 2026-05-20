using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace School_Management_System.Class
{
    public partial class Class_Details : Form
    {
        public Class_Details()
        {
            InitializeComponent();
            //this.IsMdiChild = 1;

        }

        private void button1_Click(object sender, EventArgs e)
        {
            using (Add_Class cls = new Add_Class())
            {
                cls.lbl = "Add New Class";
                cls.ShowDialog();
                this.classTableAdapter.Fill(this.publicDataSet1._class);
                dataGridView1.Refresh();
                
               
              

            }
        }

        private void button2_Click(object sender, EventArgs e)
        {
            using (Add_Class cls = new Add_Class())
            {
                cls.classid = dataGridView1.CurrentRow.Cells[0].Value.ToString();
                cls.lbl = "Update Class";
                cls.ShowDialog();
                this.classTableAdapter.Fill(this.publicDataSet1._class);
                dataGridView1.Refresh();

            }
        }

        private void panel1_Paint(object sender, PaintEventArgs e)
        {

        }

        private void Class_Details_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet1._class' table. You can move, or remove it, as needed.
            this.classTableAdapter.Fill(this.publicDataSet1._class);

        }

        private void button4_Click(object sender, EventArgs e)
        {
            //this.classTableAdapter.Fill(this.publicDataSet1._class);
            if(textBox1.Text=="")
                this.classTableAdapter.Fill(this.publicDataSet1._class);
            else
            this.classTableAdapter.FillBy(this.publicDataSet1._class,textBox1.Text);


        }

        private void dataGridView1_CellContentClick(object sender, DataGridViewCellEventArgs e)
        {

        }
    }
}
