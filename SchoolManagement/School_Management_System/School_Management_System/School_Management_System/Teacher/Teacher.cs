using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data.SqlClient;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Data;
using System.Drawing;
using System.Drawing.Imaging;
using System.IO;
using System.Threading.Tasks;
using System.Windows.Forms;
using System.Configuration;
using System.Windows.Forms;


namespace School_Management_System.Teacher
{
    public partial class Teacher : Form
    {
        SqlConnection conn;

        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        SqlCommand cmd = new SqlCommand();
        ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();
        SqlDataAdapter adapter;
        DataSet ds; int rno = 0;
        MemoryStream ms;
        byte[] photo_aray;

     

        public Teacher()
        {
            InitializeComponent();
            terminateDate.Format = DateTimePickerFormat.Custom;
            terminateDate.CustomFormat = " "; //a string with one whitespace
        }

        public string lbl;
        public int id;
        private void Teacher_Load(object sender, EventArgs e)
        {
            toolStripStatusLabel1.Text = toolStripStatusLabel2.Text =" ";
            lbltchr.Text = lbl;
            if (lbltchr.Text== "Add New Teacher")
            {
                btnadd.Text = "Add Teacher";
            }
            else if (lbltchr.Text== "Update Teacher")
            {
                btnadd.Text = "Update";
                loaddata();
                ShowData();
            }
        }

        public void loaddata()
        {
            conn = new SqlConnection(connstring1);
            adapter = new SqlDataAdapter("select  t_id, name, EmployeeType, Gender, Category, subject, dob, join_date, qualification, cell_no, experience,Panno,Adharcard, Address, terminateDate from teacher where t_id=" + id, conn);
            adapter.MissingSchemaAction = MissingSchemaAction.AddWithKey;
            ds = new DataSet(); adapter.Fill(ds, "teach");
        }
        public void ShowData()
        {
            if (ds.Tables[0].Rows.Count > 0)
            {
                fullnametxt.Text = ds.Tables[0].Rows[rno][1].ToString();
                emptype.Text= ds.Tables[0].Rows[rno][2].ToString();
                gendercmb.Text = ds.Tables[0].Rows[rno][3].ToString();
                categorytxt.Text= ds.Tables[0].Rows[rno][4].ToString();
                subjectxt.Text= ds.Tables[0].Rows[rno][5].ToString();
                Dobcmb.Value = Convert.ToDateTime(ds.Tables[0].Rows[rno][6].ToString());
                joindatecmb.Value = Convert.ToDateTime(ds.Tables[0].Rows[rno][7].ToString());
                qualificationtxt.Text= ds.Tables[0].Rows[rno][8].ToString();
                cellnotxt.Text= ds.Tables[0].Rows[rno][9].ToString();
                expertxt.Text= ds.Tables[0].Rows[rno][10].ToString();
                pantxt.Text= ds.Tables[0].Rows[rno][11].ToString();
                aadhartxt.Text= ds.Tables[0].Rows[rno][12].ToString();
                addresstxt.Text= ds.Tables[0].Rows[rno][13].ToString();
                if (ds.Tables[0].Rows[rno][14].ToString() != null && ds.Tables[0].Rows[rno][14].ToString() != "")
                terminateDate.Value=Convert.ToDateTime(ds.Tables[0].Rows[rno][14].ToString());
            }
        }



        private void label2_Click(object sender, EventArgs e)
        {

        }


        byte[] FileName;

        byte[] ImageToByteArray(Image img, PictureBox px)
        {

            System.IO.MemoryStream ms = new System.IO.MemoryStream();
            if (px != null)
            {
                img.Save(ms, System.Drawing.Imaging.ImageFormat.Jpeg);

            }
            return ms.ToArray();

        }


        private void button1_Click(object sender, EventArgs e)
        {
            //OpenFileDialog fileDialog = new OpenFileDialog();
            //DialogResult result = fileDialog.ShowDialog();
            //if (result == DialogResult.OK)
            //{
            //    pictureBox1.BackgroundImage = Image.FromFile(fileDialog.FileName);
            //    pictureBox1.BackgroundImageLayout = ImageLayout.Zoom;
            //    FileName = ImageToByteArray(pictureBox1.BackgroundImage, pictureBox1);
            //}
        }

        private void btnadd_Click(object sender, EventArgs e)
        {

            this.validationProvider2.ValidationMessages(!this.validationProvider2.Validate());
            if (!this.validationProvider2.Validate())
            {
                MessageBox.Show("Error");
            }
            else
            {

                if (lbltchr.Text == "Add New Teacher")
                {
                    conn = new SqlConnection(connstring1);
                    string query = "Insert into teacher (name,EmployeeType,Gender,Category,subject, dob,join_date,qualification,cell_no,experience,Panno,Adharcard,Address)                        values(@fullname, @emptype, @gender, @category, @subject, @dob, @joindate, @quilification, @cell, @expreience,@pan,@aadhar, @address)";// @terminateDate)";

                    SqlCommand cmd = new SqlCommand(query, conn);
                    try
                    {
                        conn.Open();
                        cmd.Parameters.AddWithValue("@fullname", fullnametxt.Text);
                        cmd.Parameters.AddWithValue("@emptype", emptype.Text);
                        cmd.Parameters.AddWithValue("@gender", gendercmb.Text);
                        cmd.Parameters.AddWithValue("@category", categorytxt.Text);
                        cmd.Parameters.AddWithValue("@subject", subjectxt.Text);
                        cmd.Parameters.AddWithValue("@dob", Dobcmb.Value.Date);
                        cmd.Parameters.AddWithValue("@joindate", joindatecmb.Value.Date);
                        cmd.Parameters.AddWithValue("@quilification", qualificationtxt.Text);
                        cmd.Parameters.AddWithValue("@cell", cellnotxt.Text);
                        cmd.Parameters.AddWithValue("@expreience", expertxt.Text);
                        cmd.Parameters.AddWithValue("@pan", cellnotxt.Text);
                        cmd.Parameters.AddWithValue("@aadhar", expertxt.Text);
                        cmd.Parameters.AddWithValue("@address", addresstxt.Text);
                       // cmd.Parameters.AddWithValue("@terminateDate", terminateDate.Value.Date);
                        cmd.ExecuteNonQuery();
                        MessageBox.Show("Records Inserted Successfully");
                        //   Class_Details cls = new Class_Details();



                    }
                    catch (SqlException ex)
                    {
                        MessageBox.Show("Error Generated. Details: " + ex.Message);
                    }
                    finally
                    {
                        conn.Close();
                        // Console.ReadKey();
                    }
                }
                else
                {

                    conn = new SqlConnection(connstring1);
                    string query = "update  teacher set name=@fullname,EmployeeType=@emptype,Gender=@gender,Category=@category,subject=@subject, dob=@dob,join_date=@joindate,qualification=@quilification,cell_no=@cell,experience=@expreience,Panno=@pan,Adharcard=@aadhar,Address=@address,terminateDate=@terminateDate  where t_id=" + id;                      /* values(@fullname, @emptype, @gender, @category, @subject, @dob, @joindate, @quilification, @cell, @expreience,@pan,@aadhar @address, @terminateDate)";*/

                    SqlCommand cmd = new SqlCommand(query, conn);
                    try
                    {
                        conn.Open();
                        cmd.Parameters.AddWithValue("@fullname", fullnametxt.Text);
                        cmd.Parameters.AddWithValue("@emptype", emptype.Text);
                        cmd.Parameters.AddWithValue("@gender", gendercmb.Text);
                        cmd.Parameters.AddWithValue("@category", categorytxt.Text);
                        cmd.Parameters.AddWithValue("@subject", subjectxt.Text);
                        cmd.Parameters.AddWithValue("@dob", Dobcmb.Value.Date);
                        cmd.Parameters.AddWithValue("@joindate", joindatecmb.Value.Date);
                        cmd.Parameters.AddWithValue("@quilification", qualificationtxt.Text);
                        cmd.Parameters.AddWithValue("@cell", cellnotxt.Text);
                        cmd.Parameters.AddWithValue("@expreience", expertxt.Text);
                        cmd.Parameters.AddWithValue("@pan", cellnotxt.Text);
                        cmd.Parameters.AddWithValue("@aadhar", expertxt.Text);
                        cmd.Parameters.AddWithValue("@address", addresstxt.Text);
                        cmd.Parameters.AddWithValue("@terminateDate", terminateDate.Value.Date);
                        cmd.ExecuteNonQuery();
                        MessageBox.Show("Records Updated Successfully");
                        //   Class_Details cls = new Class_Details();



                    }
                    catch (SqlException ex)
                    {
                        MessageBox.Show("Error Generated. Details: " + ex.Message);
                    }
                    finally
                    {
                        conn.Close();
                        // Console.ReadKey();
                    }








                }
            }
        }

        private void terminateDate_ValueChanged(object sender, EventArgs e)
        {
            terminateDate.CustomFormat = "dd/MM/yyyy";
        }

        private void label4_Click(object sender, EventArgs e)
        {

        }
    }
}
