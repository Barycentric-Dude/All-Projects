using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace School_Management_System.Teacher
{
    public partial class Teacher_Details : Form
    {
        public Teacher_Details()
        {
            InitializeComponent();
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            using (Teacher tchr = new Teacher())
            {
                tchr.lbl = "Add New Teacher";
                tchr.ShowDialog();
                this.teacherTableAdapter.Fill(this.publicDataSet2.teacher);
            }
        }

        private void btnupdate_Click(object sender, EventArgs e)
        {
            using (Teacher tchr = new Teacher())
            {
                tchr.lbl = "Update Teacher";
                tchr.id = Convert.ToInt32(dataGridView1.CurrentRow.Cells[0].Value.ToString());
                tchr.ShowDialog();
                this.teacherTableAdapter.Fill(this.publicDataSet2.teacher);
            }
        }

        private void Teacher_Details_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet2.teacher' table. You can move, or remove it, as needed.
            this.teacherTableAdapter.Fill(this.publicDataSet2.teacher);
            // TODO: This line of code loads data into the 'publicDataSet2.teacher' table. You can move, or remove it, as needed.
            this.teacherTableAdapter.Fill(this.publicDataSet2.teacher);

        }

        private void button4_Click(object sender, EventArgs e)
        {

        }
    }
}
