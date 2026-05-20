using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;

namespace School_Management_System.Student
{
    public partial class Student_Details : Form
    {
        public Student_Details()
        {
            InitializeComponent();
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            using (Student std = new Student())
            {
                std.lbl = "Add New Student";
                std.ShowDialog();
            }
        }

        private void btnupdate_Click(object sender, EventArgs e)
        {
            using (Student std = new Student())
            {
                std.stuid = dataGridView1.CurrentRow.Cells[0].Value.ToString();
                std.lbl = "Update Student";
                std.ShowDialog();
            }
        }

        private void Student_Details_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet.student' table. You can move, or remove it, as needed.
            this.studentTableAdapter.Fill(this.publicDataSet.student);

        }

        private void button4_Click(object sender, EventArgs e)
        {
           
            if (button4.Text == "Search" && comboBox1.Text == "Name")
            {
                this.studentTableAdapter.SearchByName(this.publicDataSet.student, textBox1.Text);
                button4.Text = "Refresh";
            }
            else if (button4.Text == "Search" && comboBox1.Text == "Class")
            {
                this.studentTableAdapter.SearchByClass(this.publicDataSet.student, textBox1.Text);
                button4.Text = "Refresh";
            }
            else if (button4.Text == "Search" && comboBox1.Text == "Academic Year")
            {
                this.studentTableAdapter.SearchbyAdmYear(this.publicDataSet.student, textBox1.Text);
                button4.Text = "Refresh";
            }
            else
            {
                this.studentTableAdapter.Fill(this.publicDataSet.student);
                button4.Text = "Search";
            }
        }

        private void button3_Click(object sender, EventArgs e)
        {
            Academic_yearReport acdreport = new Academic_yearReport();
            acdreport.Show();
        }
    }
}
