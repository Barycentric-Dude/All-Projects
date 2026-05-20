//using Devart.Data.PostgreSql;
using System;
using System.Collections.Generic;
using System.ComponentModel;
using System.Data.SqlClient;
using System.Drawing;
using System.Linq;
using System.Text;
using System.Threading.Tasks;
using System.Windows.Forms;
using System.Configuration;
using System.Data;


namespace School_Management_System.Class
{
    public partial class Add_Class : Form
    {
        SqlConnection conn;
        
        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        ErrorProvider m_ErrorProvider= new System.Windows.Forms.ErrorProvider();
        SqlDataAdapter adapter;
        DataSet ds; int rno = 0;
        public Add_Class()
        {
            InitializeComponent();
        }
        public string lbl;
        public string classid;
        
        private void Add_Class_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet._class' table. You can move, or remove it, as needed.
            //errorProvider1.ContainerControl = this;
            this.classTableAdapter.Fill(this.publicDataSet._class);
            textBox6.Text = classid;
            lblclass.Text = lbl;
            if (lblclass.Text== "Add New Class")
            {
                btnadd.Text = "Add Class";
            }
            else if (lblclass.Text== "Update Class")
            {
                btnadd.Text = "Update Class";
                loaddata();
                showdata();
            }
          


           // this.Parent.Parent.Controls["panel22"].Text = "Class room data entry";

         
        }

        public void loaddata()
        {
            conn = new SqlConnection(connstring1);
            adapter = new SqlDataAdapter("select class_id,name, no_of_std, no_of_chairs, no_of_tables, section_ from class where class_id=" + "'" + textBox6.Text + "'", conn);
            adapter.MissingSchemaAction = MissingSchemaAction.AddWithKey;
            ds = new DataSet(); 
            int i=adapter.Fill(ds, "student");
            MessageBox.Show(i.ToString());
        }
        public void showdata()
        {
            if (ds.Tables[0].Rows.Count > 0)
            {
                textBox6.Text = ds.Tables[0].Rows[rno][0].ToString();
                textBox1.Text = ds.Tables[0].Rows[rno][1].ToString();
                textBox2.Text = ds.Tables[0].Rows[rno][2].ToString();
                textBox4.Text = ds.Tables[0].Rows[rno][3].ToString();
                textBox3.Text = ds.Tables[0].Rows[rno][4].ToString();
                textBox5.Text = ds.Tables[0].Rows[rno][5].ToString();
            }
        }



        // remove this from there and add in new class also remove both buttons
          
        private void button1_Click(object sender, EventArgs e)
        {
            conn = new SqlConnection(connstring);
            try
            {
                conn.Open();
                MessageBox.Show("Successfully connected with DataBase");
                conn.Close();
            }
            catch (Exception)
            {
                conn.Close();
                MessageBox.Show("Error while connecting with DataBase");

            }

        }

        private void button2_Click(object sender, EventArgs e)
        {
            try
            {
                conn.Close();
                MessageBox.Show("Successfully Disconnected with DataBase");

            }
            catch (Exception)
            {
                MessageBox.Show("Error while Disconnecting From DataBase");

            }
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            Boolean valfalse;
            this.validationProvider2.ValidationMessages(!this.validationProvider2.Validate());
            if (!this.validationProvider2.Validate())
            {
                MessageBox.Show("Error");
            }
            else
            {
                if (lblclass.Text == "Update Class")
                {

                    conn = new SqlConnection(connstring1);
                    //string query = "INSERT INTO class (class_id,name, no_of_std, no_of_chairs, no_of_tables, section_) VALUES (" + +"'"+textBox6.Text + ',' + textBox1.Text + ',' + textBox2.Text + ',' + textBox3.Text + ',' + textBox4.Text + ',' + textBox5.Text + ')';
                    // textBox1.Validating += new CancelEventHandler(TextBox_Validating1);

                    //  ValidateForm();


                    string query = "update  class Set name=@name, no_of_std=@stud, no_of_chairs=@chair, no_of_tables=@tab, section_=@sect  where class_id=@id";  //" + "'" + textBox6.Text + "'";
                    SqlCommand cmd = new SqlCommand(query, conn);
                    try
                    {
                        conn.Open();
                        cmd.Parameters.AddWithValue("@id", textBox6.Text);
                        cmd.Parameters.AddWithValue("@name", textBox1.Text);
                        cmd.Parameters.AddWithValue("@stud", textBox2.Text);
                        cmd.Parameters.AddWithValue("@chair", textBox4.Text);
                        cmd.Parameters.AddWithValue("@tab", textBox3.Text);
                        cmd.Parameters.AddWithValue("@sect", textBox5.Text);
                        cmd.ExecuteNonQuery();
                        Console.WriteLine("Records Inserted Successfully");
                        //   Class_Details cls = new Class_Details();
                        conn.Close();
                        MessageBox.Show("Record Updated");
                    }
                    catch (SqlException ex)
                    {
                        MessageBox.Show("Error Generated. Details: " + ex.ToString());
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
                    //string query = "INSERT INTO class (class_id,name, no_of_std, no_of_chairs, no_of_tables, section_) VALUES (" + +"'"+textBox6.Text + ',' + textBox1.Text + ',' + textBox2.Text + ',' + textBox3.Text + ',' + textBox4.Text + ',' + textBox5.Text + ')';
                    // textBox1.Validating += new CancelEventHandler(TextBox_Validating1);

                    // ValidateForm();


                    string query = "Insert into class (class_id,name, no_of_std, no_of_chairs, no_of_tables, section_) " +
                            "values (@id,@name,@stud,@chair,@tab,@sect)";
                    SqlCommand cmd = new SqlCommand(query, conn);
                    try
                    {
                        conn.Open();
                        cmd.Parameters.AddWithValue("@id", textBox6.Text);
                        cmd.Parameters.AddWithValue("@name", textBox1.Text);
                        cmd.Parameters.AddWithValue("@stud", textBox2.Text);
                        cmd.Parameters.AddWithValue("@chair", textBox3.Text);
                        cmd.Parameters.AddWithValue("@tab", textBox4.Text);
                        cmd.Parameters.AddWithValue("@sect", textBox5.Text);
                        cmd.ExecuteNonQuery();
                        Console.WriteLine("Records Inserted Successfully");
                        //   Class_Details cls = new Class_Details();



                    }
                    catch (SqlException ex)
                    {
                        MessageBox.Show("Error Generated. Details: " + ex.ToString());
                    }
                    finally
                    {
                        conn.Close();
                        // Console.ReadKey();
                    }

                }
            }
            
        }

        protected override bool ProcessCmdKey(ref Message msg, Keys keyData)
        {
            if (keyData == (Keys.Enter))
            {
                SendKeys.Send("{TAB}");
            }

            return base.ProcessCmdKey(ref msg, keyData);
        }
        //private void ValidateForm()
        //{

        //    bool bValidName = ValidateName();
        //    bool bValidAge = ValidateAge();
        //    // bool bValidTestDate = ValidateTestDate();
        //    if (bValidName && bValidAge)
        //        MessageBox.Show("Appointment will be created now");
        //    else
        //        MessageBox.Show("Please enter valid data");


        //}

        //private bool ValidateName()
        //{
        //    bool bStatus = true;
        //    if (textBox1.Text == "")
        //    {
        //        errorProvider1.SetError(textBox1, "Please enter your Name");
        //        bStatus = false;
        //    }
        //    else
        //        errorProvider1.SetError(textBox1, "");
        //    return bStatus;
        //}
        //private bool ValidateAge()
        //{
        //    bool bStatus = true;
        //    if (textBox2.Text == "")
        //    {
        //        errorProvider1.SetError(textBox2, "Please enter your Age");
        //        bStatus = false;
        //    }
        //    else
        //    {
        //        errorProvider1.SetError(textBox2, "");
        //        try
        //        {
        //            int temp = int.Parse(textBox2.Text);
        //            errorProvider1.SetError(textBox2, "");
        //            if (temp < 0)
        //            {
        //                errorProvider1.SetError(textBox2, "You must be atleast 18 years old to setup a test");
        //                bStatus = false;
        //            }
        //            else
        //            {
        //                errorProvider1.SetError(textBox2, "");
        //            }
        //        }
        //        catch
        //        {
        //            errorProvider1.SetError(textBox2, "Please enter your age as a number");
        //            bStatus = false;
        //        }
        //    }
        //    return bStatus;
        //}

      /*  private bool ValidateTestDate()
        {
            bool bStatus = true;
            if ((dateTimePicker1.Value.DayOfWeek == DayOfWeek.Sunday) ||
            (dateTimePicker1.Value.DayOfWeek == DayOfWeek.Saturday))
            {
                errorProvider1.SetError(dateTimePicker1, "Appointment cannot be scheduled in the weekend. Please select a weekday");
                bStatus = false;
            }
            else
                errorProvider1.SetError(dateTimePicker1, "");
            return bStatus;
        }*/

        public bool TextBox_Validating1(object sender,string errmsg)
        {
            TextBox textBox = sender as TextBox;

            if (textBox.Text.Length == 0)
                m_ErrorProvider.SetError(textBox, errmsg + textBox.Name);
            return false;

            // m_TextBox1 is always valid, the others are valid if they have text.
            bool valid = textBox.TabIndex == 1 || textBox.Text.Length > 0;

            if (!valid)
                m_ErrorProvider.SetError(textBox, "Error " + textBox.Name);
            else
                m_ErrorProvider.Clear();

            //e.Cancel = !valid;
        }

        private void textBox1_Validating(object sender, CancelEventArgs e)
        {
            //ValidateName();
        }

        private void textBox2_Validating(object sender, CancelEventArgs e)
        {
          //  ValidateAge();
        }
    }
}
