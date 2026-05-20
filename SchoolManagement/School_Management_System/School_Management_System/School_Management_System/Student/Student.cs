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

namespace School_Management_System.Student
{
    public partial class Student : Form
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
      //  byte[] FileName;
        public Student()
        {
            InitializeComponent();
        }

        public string lbl,stuid;
        private void Student_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet._class' table. You can move, or remove it, as needed.
            this.classTableAdapter.Fill(this.publicDataSet._class);
            lblstd.Text = lbl;
            textBox1.Text = stuid;
            if (lblstd.Text== "Add New Student")
            {
                btnadd.Text = "Add Student";
            }
            else if (lblstd.Text== "Update Student")
            {
             
                btnadd.Text = "Update Student";
                loaddata();
                showdata();

            }
        }
        //load data  function
        void loaddata()
        {
            conn = new SqlConnection(connstring1);
            adapter = new SqlDataAdapter("select   studFname,studLname,admissionforclass,admission_date,academicyear,dob, placeofbirth, state,nationality, religion,cast, geneder, previousschoolname,class,year,grade,bloodgroup,aadharnoStud,regno,studentid,fathername,aadharnoFather,mothername,aadharnoMother,fatherocc,motherocc,docphotostud3,docparentsphoto,docbirthcerti,docparentaadharcard,doclc,docreportcard,address,pincode,identmark,mothertongue,fatmobileno,motmobileno,weight,height,zipcode,studentphoto from student  where std_id="+"'"+textBox1.Text+"'", conn);
            adapter.MissingSchemaAction = MissingSchemaAction.AddWithKey;
            ds = new DataSet(); adapter.Fill(ds, "student");
            
        }
        void showdata()
        {
            if (ds.Tables[0].Rows.Count > 0)
            {
                fnametxt.Text = ds.Tables[0].Rows[rno][0].ToString();
                Lnametxt.Text = ds.Tables[0].Rows[rno][1].ToString();
                admclasstcom.Text = ds.Tables[0].Rows[rno][2].ToString();
                if(ds.Tables[0].Rows[rno][3].ToString()!=null && ds.Tables[0].Rows[rno][3].ToString() !="")
                admdate.Value=Convert.ToDateTime(ds.Tables[0].Rows[rno][3].ToString());
                admyearcom.Text = ds.Tables[0].Rows[rno][4].ToString();
                if(ds.Tables[0].Rows[rno][5].ToString()!=null && ds.Tables[0].Rows[rno][5].ToString()!="")
                dobdate.Value = Convert.ToDateTime(ds.Tables[0].Rows[rno][5].ToString());
                placebirthtxt.Text = ds.Tables[0].Rows[rno][6].ToString();
                statetxt.Text = ds.Tables[0].Rows[rno][7].ToString();
                natitxt.Text = ds.Tables[0].Rows[rno][8].ToString();
                regtxt.Text = ds.Tables[0].Rows[rno][9].ToString();
                casttxt.Text = ds.Tables[0].Rows[rno][10].ToString();
                gendercom.Text = ds.Tables[0].Rows[rno][11].ToString();
                preschooltxt.Text = ds.Tables[0].Rows[rno][12].ToString();
                preclasstxt.Text = ds.Tables[0].Rows[rno][13].ToString();
                preyeartxt.Text = ds.Tables[0].Rows[rno][14].ToString();
                pregradetxt.Text = ds.Tables[0].Rows[rno][15].ToString();
                bloodgptxt.Text = ds.Tables[0].Rows[rno][16].ToString();
                studaadharno.Text = ds.Tables[0].Rows[rno][17].ToString();
                regtxt.Text = ds.Tables[0].Rows[rno][18].ToString();
                studidtxt.Text = ds.Tables[0].Rows[rno][19].ToString();
                fatnametxt.Text = ds.Tables[0].Rows[rno][20].ToString();
                fataadharno.Text = ds.Tables[0].Rows[rno][21].ToString();
                motnametxt.Text = ds.Tables[0].Rows[rno][22].ToString();
                motaadharno.Text = ds.Tables[0].Rows[rno][23].ToString();
                fatocctxt.Text = ds.Tables[0].Rows[rno][24].ToString();
                motocc.Text = ds.Tables[0].Rows[rno][25].ToString();
                studphotochk.Checked = ds.Tables[0].Rows[rno][26].ToString()=="1" ? true:false;
                parphotochk.Checked = ds.Tables[0].Rows[rno][27].ToString() == "1" ? true : false;
                studbiraadharchk.Checked = ds.Tables[0].Rows[rno][28].ToString() == "1" ? true : false;
                paraadharchk.Checked = ds.Tables[0].Rows[rno][29].ToString() == "1" ? true : false;
                tcChk.Checked = ds.Tables[0].Rows[rno][30].ToString() == "1" ? true : false;
                if (tcChk.Checked == true)
                    TCIntxt.Visible = true;
                else
                {
                    TCIntxt.Text = "";
                    TCIntxt.Visible = false;
                }
                reportcardchk.Checked = ds.Tables[0].Rows[rno][31].ToString() == "1" ? true : false;
                addtxt.Text = ds.Tables[0].Rows[rno][32].ToString();
                pintxt.Text = ds.Tables[0].Rows[rno][33].ToString();
                idemarktxt.Text = ds.Tables[0].Rows[rno][34].ToString();
                mothlangtxt.Text = ds.Tables[0].Rows[rno][35].ToString();
                fatmobiletxt.Text = ds.Tables[0].Rows[rno][36].ToString();
                mothmobiletxt.Text = ds.Tables[0].Rows[rno][37].ToString();
                weitxt.Text = ds.Tables[0].Rows[rno][38].ToString();
                heitxt.Text = ds.Tables[0].Rows[rno][39].ToString();
                ziptxt.Text = ds.Tables[0].Rows[rno][40].ToString();
                // parphotochk.Text = ds.Tables[0].Rows[rno][26].ToString();
                pictureBox1.Image = null;
                if (ds.Tables[0].Rows[rno]["studentphoto"] != System.DBNull.Value)
                {
                    photo_aray = (byte[])ds.Tables[0].Rows[rno]["studentphoto"];
                    if (photo_aray[0] == 0)
                        pictureBox1.Image = null;
                    else
                    {
                        //  pictureBox1.BackgroundImageLayout = ImageLayout.Zoom;
                        MemoryStream ms = new MemoryStream(photo_aray);
                        pictureBox1.BackgroundImage = Image.FromStream(ms);
                        pictureBox1.BackgroundImageLayout = ImageLayout.Zoom;
                        FileName = ImageToByteArray(pictureBox1.BackgroundImage, pictureBox1);
                    }
                    // pictureBox1.Image = Image.FromStream(ms);
                }
            }
            else
                MessageBox.Show("No Records");
        }



       byte[] FileName;

        byte[] ImageToByteArray(Image img,PictureBox px)
        {

            ms = new System.IO.MemoryStream();
            if (px!=null)
            {
                img.Save(ms, System.Drawing.Imaging.ImageFormat.Jpeg);

            }
            return ms.ToArray();

        }

        private void button1_Click(object sender, EventArgs e)
        {
            OpenFileDialog fileDialog = new OpenFileDialog();

            DialogResult result = fileDialog.ShowDialog();
            if (result==DialogResult.OK)
            {
                 pictureBox1.BackgroundImage = Image.FromFile(fileDialog.FileName);
                   pictureBox1.BackgroundImageLayout = ImageLayout.Zoom;
                 FileName = ImageToByteArray(pictureBox1.BackgroundImage, pictureBox1);

              

            }
          
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            // SqlConnection conn;
            if (btnadd.Text == "Update Student")
            {
                MessageBox.Show("update information");
                ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();
                conn = new SqlConnection(connstring1);

                cmd = new SqlCommand("UpdateStudent", conn);
                cmd.CommandType = System.Data.CommandType.StoredProcedure;
                cmd.Parameters.AddWithValue("@fname", fnametxt.Text);
                cmd.Parameters.AddWithValue("@lname", Lnametxt.Text);
                cmd.Parameters.AddWithValue("@admclasstcom", admclasstcom.Text);
                cmd.Parameters.AddWithValue("@admdate", admdate.Value.Date);
                cmd.Parameters.AddWithValue("@admyearcom", admyearcom.Text);
                cmd.Parameters.AddWithValue("@dobdate", dobdate.Value.Date);
                cmd.Parameters.AddWithValue("@placebirthtxt", placebirthtxt.Text);
                cmd.Parameters.AddWithValue("@statetxt", statetxt.Text);
                cmd.Parameters.AddWithValue("@natitxt", natitxt.Text);
                cmd.Parameters.AddWithValue("@reltxt", reltxt.Text);
                cmd.Parameters.AddWithValue("@casttxt", casttxt.Text);
                cmd.Parameters.AddWithValue("@gendercom", gendercom.Text);
                cmd.Parameters.AddWithValue("@preschooltxt", preschooltxt.Text);
                cmd.Parameters.AddWithValue("@preclasstxt", preclasstxt.Text);
                cmd.Parameters.AddWithValue("@preyeartxt", preyeartxt.Text);
                cmd.Parameters.AddWithValue("@pregradetxt", pregradetxt.Text);
                cmd.Parameters.AddWithValue("@bloodgptxt", bloodgptxt.Text);
                cmd.Parameters.AddWithValue("@studaadharno", studaadharno.Text);
                cmd.Parameters.AddWithValue("@regtxt", regtxt.Text);
                cmd.Parameters.AddWithValue("@studidtxt", studidtxt.Text);
                cmd.Parameters.AddWithValue("@fatnametxt", fatnametxt.Text);
                cmd.Parameters.AddWithValue("@fataadharno", fataadharno.Text);
                cmd.Parameters.AddWithValue("@motnametxt", motnametxt.Text);
                cmd.Parameters.AddWithValue("@motaadharno", motaadharno.Text);
                cmd.Parameters.AddWithValue("@fatocctxt", fatocctxt.Text);
                cmd.Parameters.AddWithValue("@motocc", motocc.Text);
                cmd.Parameters.AddWithValue("@studphotochk", studphotochk.Checked);
                cmd.Parameters.AddWithValue("@parphotochk", parphotochk.Checked);
                cmd.Parameters.AddWithValue("@studbiraadharchk", studbiraadharchk.Checked);
                cmd.Parameters.AddWithValue("@paraadharchk", paraadharchk.Checked);
                cmd.Parameters.AddWithValue("@tcChk", tcChk.Checked);
                cmd.Parameters.AddWithValue("@reportcardchk", reportcardchk.Checked);
                cmd.Parameters.AddWithValue("@addtxt", addtxt.Text);
                cmd.Parameters.AddWithValue("@pintxt", pintxt.Text);
                cmd.Parameters.AddWithValue("@idemarktxt", idemarktxt.Text);
                cmd.Parameters.AddWithValue("@mothlangtxt", mothlangtxt.Text);
                cmd.Parameters.AddWithValue("@fatmobiletxt", fatmobiletxt.Text);
                cmd.Parameters.AddWithValue("@mothmobiletxt", mothmobiletxt.Text);
                if (weitxt.Text == "")
                    weitxt.Text = "0.0";
                cmd.Parameters.AddWithValue("@weitxt", Convert.ToDouble(weitxt.Text));
                if (heitxt.Text == "")
                    heitxt.Text = "0";
                cmd.Parameters.AddWithValue("@heitxt", heitxt.Text);
                cmd.Parameters.AddWithValue("@zip", ziptxt.Text);
                cmd.Parameters.AddWithValue("@sysid", textBox1.Text);
                cmd.Parameters.AddWithValue("@tcIn", TCIntxt.Text);
                //cmd.Parameters.AddWithValue("@studphoto", FileName);
                if (pictureBox1.BackgroundImage != null)
                {
                    
                    byte[] photo_aray = new byte[ms.Length];
                    ms.Position = 0;
                    ms.Read(photo_aray, 0, photo_aray.Length);
                    cmd.Parameters.AddWithValue("@studphoto", photo_aray);
                }
                else
                {
                    byte[] photo_aray = { 0 };
                    cmd.Parameters.AddWithValue("@studphoto", photo_aray);
                }
                



                conn.Open();
                cmd.ExecuteNonQuery();
                conn.Close();
            }
            else
            {
                //string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated //Security=True";
                //string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
                ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();
                conn = new SqlConnection(connstring1);

                cmd = new SqlCommand("InsertStudent", conn);
                cmd.CommandType = System.Data.CommandType.StoredProcedure;
                cmd.Parameters.AddWithValue("@fname", fnametxt.Text);
                cmd.Parameters.AddWithValue("@lname", Lnametxt.Text);
                cmd.Parameters.AddWithValue("@admclasstcom", admclasstcom.Text);
                cmd.Parameters.AddWithValue("@admdate", admdate.Value.Date);
                cmd.Parameters.AddWithValue("@admyearcom", admyearcom.Text);
                cmd.Parameters.AddWithValue("@dobdate", dobdate.Value.Date);
                cmd.Parameters.AddWithValue("@placebirthtxt", placebirthtxt.Text);
                cmd.Parameters.AddWithValue("@statetxt", statetxt.Text);
                cmd.Parameters.AddWithValue("@natitxt", natitxt.Text);
                cmd.Parameters.AddWithValue("@reltxt", reltxt.Text);
                cmd.Parameters.AddWithValue("@casttxt", casttxt.Text);
                cmd.Parameters.AddWithValue("@gendercom", gendercom.Text);
                cmd.Parameters.AddWithValue("@preschooltxt", preschooltxt.Text);
                cmd.Parameters.AddWithValue("@preclasstxt", preclasstxt.Text);
                cmd.Parameters.AddWithValue("@preyeartxt", preyeartxt.Text);
                cmd.Parameters.AddWithValue("@pregradetxt", pregradetxt.Text);
                cmd.Parameters.AddWithValue("@bloodgptxt", bloodgptxt.Text);
                cmd.Parameters.AddWithValue("@studaadharno", studaadharno.Text);
                cmd.Parameters.AddWithValue("@regtxt", regtxt.Text);
                cmd.Parameters.AddWithValue("@studidtxt", studidtxt.Text);
                cmd.Parameters.AddWithValue("@fatnametxt", fatnametxt.Text);
                cmd.Parameters.AddWithValue("@fataadharno", fataadharno.Text);
                cmd.Parameters.AddWithValue("@motnametxt", motnametxt.Text);
                cmd.Parameters.AddWithValue("@motaadharno", motaadharno.Text);
                cmd.Parameters.AddWithValue("@fatocctxt", fatocctxt.Text);
                cmd.Parameters.AddWithValue("@motocc", motocc.Text);
                cmd.Parameters.AddWithValue("@studphotochk", studphotochk.Checked);
                cmd.Parameters.AddWithValue("@parphotochk", parphotochk.Checked);
                cmd.Parameters.AddWithValue("@studbiraadharchk", studbiraadharchk.Checked);
                cmd.Parameters.AddWithValue("@paraadharchk", paraadharchk.Checked);
                cmd.Parameters.AddWithValue("@tcChk", tcChk.Checked);
                cmd.Parameters.AddWithValue("@reportcardchk", reportcardchk.Checked);
                cmd.Parameters.AddWithValue("@addtxt", addtxt.Text);
                cmd.Parameters.AddWithValue("@pintxt", pintxt.Text);
                cmd.Parameters.AddWithValue("@idemarktxt", idemarktxt.Text);
                cmd.Parameters.AddWithValue("@mothlangtxt", mothlangtxt.Text);
                cmd.Parameters.AddWithValue("@fatmobiletxt", fatmobiletxt.Text);
                cmd.Parameters.AddWithValue("@mothmobiletxt", mothmobiletxt.Text);
                cmd.Parameters.AddWithValue("@weitxt", Convert.ToDouble(weitxt.Text));
                cmd.Parameters.AddWithValue("@heitxt", heitxt.Text);
                cmd.Parameters.AddWithValue("@zip", ziptxt.Text);
                cmd.Parameters.AddWithValue("@tcIn", TCIntxt.Text);
                //cmd.Parameters.AddWithValue("@studphoto", FileName);
                if (pictureBox1.BackgroundImage != null)
                {
                    //using FileStream:(will not work while updating, if image is not changed)
                    //FileStream fs = new FileStream(openFileDialog1.FileName, FileMode.Open, FileAccess.Read);
                    //byte[] photo_aray = new byte[fs.Length];
                    //fs.Read(photo_aray, 0, photo_aray.Length);

                    //using MemoryStream:
                    /// ms = new MemoryStream();
                    //pictureBox1.Image.Save(ms, ImageFormat.Jpeg);
                    byte[] photo_aray = new byte[ms.Length];
                    ms.Position = 0;
                    ms.Read(photo_aray, 0, photo_aray.Length);
                    cmd.Parameters.AddWithValue("@studphoto", photo_aray);
                }





                conn.Open();
                cmd.ExecuteNonQuery();
                conn.Close();
            }
        }
        void conv_photo()
        {
            //converting photo to binary data
            if (pictureBox1.Image != null)
            {
                //using FileStream:(will not work while updating, if image is not changed)
                //FileStream fs = new FileStream(openFileDialog1.FileName, FileMode.Open, FileAccess.Read);
                //byte[] photo_aray = new byte[fs.Length];
                //fs.Read(photo_aray, 0, photo_aray.Length);

                //using MemoryStream:
                ms = new MemoryStream();
                pictureBox1.Image.Save(ms, ImageFormat.Jpeg);
                byte[] photo_aray = new byte[ms.Length];
                ms.Position = 0;
                ms.Read(photo_aray, 0, photo_aray.Length);
                cmd.Parameters.AddWithValue("@photo", photo_aray);
            }
        }

        private void label10_Click(object sender, EventArgs e)
        {

        }

        private void label14_Click(object sender, EventArgs e)
        {

        }

        private void button2_Click(object sender, EventArgs e)
        {

        }

        private void pictureBox2_Click(object sender, EventArgs e)
        {

        }

        private void pictureBox3_Click(object sender, EventArgs e)
        {

        }

        private void button3_Click(object sender, EventArgs e)
        {

        }

        private void textBox18_TextChanged(object sender, EventArgs e)
        {

        }

        private void label20_Click(object sender, EventArgs e)
        {

        }

        private void textBox16_TextChanged(object sender, EventArgs e)
        {

        }

        private void label21_Click(object sender, EventArgs e)
        {

        }

        private void textBox17_TextChanged(object sender, EventArgs e)
        {

        }

        private void textBox15_TextChanged(object sender, EventArgs e)
        {

        }

        private void label22_Click(object sender, EventArgs e)
        {

        }

        private void label23_Click(object sender, EventArgs e)
        {

        }

        private void textBox25_TextChanged(object sender, EventArgs e)
        {

        }

        private void tcChk_CheckedChanged(object sender, EventArgs e)
        {
            if (tcChk.Checked == true)
                TCIntxt.Visible = true;
            else
            {
                TCIntxt.Text = "";
                TCIntxt.Visible = false;
            }
        }

        private void lblstd_Click(object sender, EventArgs e)
        {

        }

        private void button2_Click_1(object sender, EventArgs e)
        {
            OpenFileDialog fileDialog = new OpenFileDialog();

            DialogResult result = fileDialog.ShowDialog();
            if (result == DialogResult.OK)
            {
                pictureBox2.BackgroundImage = Image.FromFile(fileDialog.FileName);
                pictureBox2.BackgroundImageLayout = ImageLayout.Zoom;
                FileName = ImageToByteArray(pictureBox2.BackgroundImage, pictureBox2);
                pictureBox2.Refresh();


            }
        }

        private void button3_Click_1(object sender, EventArgs e)
        {
            //   photo_aray = (byte[])ds.Tables[0].Rows[rno]["studentphoto"];  byte[] FileName;
            // pictureBox2.Load();  
            //pictureBox1.Image.Save()
            string imagepath = pictureBox1.ImageLocation.ToString();
            MessageBox.Show(imagepath);
            //using (SaveFileDialog saveFileDialog = new SaveFileDialog() { Filter = @"PNG|*.png" })
            //{
            //    if (saveFileDialog.ShowDialog() == DialogResult.OK)
            //    {
               //pictureBox2.Image.Save(( saveFileDialog.FileName);
            //    }
            //}

        }

        private void label30_Click(object sender, EventArgs e)
        {

        }
    }

}






















