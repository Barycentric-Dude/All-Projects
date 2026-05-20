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
using System.Windows.Forms;
namespace School_Management_System.Assets
{
    public partial class AssetsType : Form
    {
        SqlConnection conn;

        string connstring = "Data Source=DESKTOP-43O7DVM\\SQLEXPRESS;Initial Catalog=public;Integrated Security=True";
        string connstring1 = ConfigurationManager.ConnectionStrings["SchoolDB"].ConnectionString;
        ErrorProvider m_ErrorProvider = new System.Windows.Forms.ErrorProvider();
        public AssetsType()
        {
            InitializeComponent();
        }

        private void btnadd_Click(object sender, EventArgs e)
        {
            conn = new SqlConnection(connstring1);
            string query = "Insert into AssetsType (AssetsType,Description) " +
                 "values (@id,@name)";
            SqlCommand cmd = new SqlCommand(query, conn);
            try
            {
                conn.Open();
                cmd.Parameters.AddWithValue("@id", textBox2.Text);
                cmd.Parameters.AddWithValue("@name", textBox1.Text);

                cmd.ExecuteNonQuery();
                MessageBox.Show("Assets Type Records Inserted Successfully");
                this.assetsTypeTableAdapter.Fill(this.publicDataSet1.AssetsType);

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

        private void AssetsType_Load(object sender, EventArgs e)
        {
            // TODO: This line of code loads data into the 'publicDataSet1.AssetsType' table. You can move, or remove it, as needed.
            this.assetsTypeTableAdapter.Fill(this.publicDataSet1.AssetsType);

        }
    }
}
