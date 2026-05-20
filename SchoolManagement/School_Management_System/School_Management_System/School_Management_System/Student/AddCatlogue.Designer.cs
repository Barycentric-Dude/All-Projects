namespace School_Management_System.Student
{
    partial class AddCatlogue
    {
        /// <summary>
        /// Required designer variable.
        /// </summary>
        private System.ComponentModel.IContainer components = null;

        /// <summary>
        /// Clean up any resources being used.
        /// </summary>
        /// <param name="disposing">true if managed resources should be disposed; otherwise, false.</param>
        protected override void Dispose(bool disposing)
        {
            if (disposing && (components != null))
            {
                components.Dispose();
            }
            base.Dispose(disposing);
        }

        #region Windows Form Designer generated code

        /// <summary>
        /// Required method for Designer support - do not modify
        /// the contents of this method with the code editor.
        /// </summary>
        private void InitializeComponent()
        {
            this.components = new System.ComponentModel.Container();
            Noogen.Validation.ValidationRule validationRule1 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule2 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule3 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule4 = new Noogen.Validation.ValidationRule();
            System.ComponentModel.ComponentResourceManager resources = new System.ComponentModel.ComponentResourceManager(typeof(AddCatlogue));
            this.btnadd = new System.Windows.Forms.Button();
            this.sysidtxt = new System.Windows.Forms.TextBox();
            this.label28 = new System.Windows.Forms.Label();
            this.admyearcom = new System.Windows.Forms.ComboBox();
            this.fnametxt = new System.Windows.Forms.TextBox();
            this.label1 = new System.Windows.Forms.Label();
            this.label5 = new System.Windows.Forms.Label();
            this.label3 = new System.Windows.Forms.Label();
            this.label4 = new System.Windows.Forms.Label();
            this.admclasstcom = new System.Windows.Forms.ComboBox();
            this.label6 = new System.Windows.Forms.Label();
            this.admdate = new System.Windows.Forms.DateTimePicker();
            this.label7 = new System.Windows.Forms.Label();
            this.Lnametxt = new System.Windows.Forms.TextBox();
            this.catloguedate = new System.Windows.Forms.DateTimePicker();
            this.label2 = new System.Windows.Forms.Label();
            this.label8 = new System.Windows.Forms.Label();
            this.teachername = new System.Windows.Forms.ComboBox();
            this.dataGridView1 = new System.Windows.Forms.DataGridView();
            this.stdidDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.studFnameDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.studLnameDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.admissionforclassDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.academicyearDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.admissiondateDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.tcInNoDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.dobDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.castDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.genederDataGridViewTextBoxColumn = new System.Windows.Forms.DataGridViewTextBoxColumn();
            this.addStudentCatlogBindingSource = new System.Windows.Forms.BindingSource(this.components);
            this.publicDataSet = new School_Management_System.publicDataSet();
            this.label9 = new System.Windows.Forms.Label();
            this.monthcom = new System.Windows.Forms.ComboBox();
            this.label10 = new System.Windows.Forms.Label();
            this.yearcom = new System.Windows.Forms.ComboBox();
            this.label11 = new System.Windows.Forms.Label();
            this.addStudentCatlogTableAdapter = new School_Management_System.publicDataSetTableAdapters.AddStudentCatlogTableAdapter();
            this.classBindingSource = new System.Windows.Forms.BindingSource(this.components);
            this.classTableAdapter = new School_Management_System.publicDataSetTableAdapters.classTableAdapter();
            this.validationProvider1 = new Noogen.Validation.ValidationProvider(this.components);
            ((System.ComponentModel.ISupportInitialize)(this.dataGridView1)).BeginInit();
            ((System.ComponentModel.ISupportInitialize)(this.addStudentCatlogBindingSource)).BeginInit();
            ((System.ComponentModel.ISupportInitialize)(this.publicDataSet)).BeginInit();
            ((System.ComponentModel.ISupportInitialize)(this.classBindingSource)).BeginInit();
            this.SuspendLayout();
            // 
            // btnadd
            // 
            this.btnadd.BackColor = System.Drawing.Color.SteelBlue;
            this.btnadd.FlatStyle = System.Windows.Forms.FlatStyle.Popup;
            this.btnadd.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.btnadd.ForeColor = System.Drawing.Color.White;
            this.btnadd.Location = new System.Drawing.Point(834, 23);
            this.btnadd.Margin = new System.Windows.Forms.Padding(5);
            this.btnadd.Name = "btnadd";
            this.btnadd.Size = new System.Drawing.Size(199, 63);
            this.btnadd.TabIndex = 41;
            this.btnadd.Text = "Update Catlogue";
            this.btnadd.UseVisualStyleBackColor = false;
            this.btnadd.Click += new System.EventHandler(this.btnadd_Click);
            // 
            // sysidtxt
            // 
            this.sysidtxt.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.sysidtxt.ForeColor = System.Drawing.Color.Red;
            this.sysidtxt.Location = new System.Drawing.Point(177, 59);
            this.sysidtxt.Margin = new System.Windows.Forms.Padding(5);
            this.sysidtxt.Name = "sysidtxt";
            this.sysidtxt.ReadOnly = true;
            this.sysidtxt.Size = new System.Drawing.Size(150, 27);
            this.sysidtxt.TabIndex = 138;
            this.sysidtxt.TextChanged += new System.EventHandler(this.textBox1_TextChanged);
            // 
            // label28
            // 
            this.label28.AutoSize = true;
            this.label28.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label28.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label28.Location = new System.Drawing.Point(86, 63);
            this.label28.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label28.Name = "label28";
            this.label28.Size = new System.Drawing.Size(89, 19);
            this.label28.TabIndex = 141;
            this.label28.Text = "Student Id:";
            // 
            // admyearcom
            // 
            this.admyearcom.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.admyearcom.FormattingEnabled = true;
            this.admyearcom.Items.AddRange(new object[] {
            "",
            "2014-2015",
            "2015-2016",
            "2016-2017",
            "2017-2018",
            "2018-2019",
            "2019-2020",
            "2020-2021",
            "2021-2022",
            "2022-2023",
            "2023-2024",
            "2024-2025",
            "2025-2026",
            "2026-2027",
            "2027-2028",
            "2028-2029",
            "2029-2030",
            "2030-2031"});
            this.admyearcom.Location = new System.Drawing.Point(604, 174);
            this.admyearcom.Margin = new System.Windows.Forms.Padding(5);
            this.admyearcom.Name = "admyearcom";
            this.admyearcom.Size = new System.Drawing.Size(137, 29);
            this.admyearcom.TabIndex = 128;
            // 
            // fnametxt
            // 
            this.fnametxt.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.fnametxt.Location = new System.Drawing.Point(177, 96);
            this.fnametxt.Margin = new System.Windows.Forms.Padding(5);
            this.fnametxt.Name = "fnametxt";
            this.fnametxt.Size = new System.Drawing.Size(242, 27);
            this.fnametxt.TabIndex = 122;
            // 
            // label1
            // 
            this.label1.AutoSize = true;
            this.label1.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label1.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label1.Location = new System.Drawing.Point(74, 96);
            this.label1.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label1.Name = "label1";
            this.label1.Size = new System.Drawing.Size(93, 19);
            this.label1.TabIndex = 121;
            this.label1.Text = "First Name:";
            // 
            // label5
            // 
            this.label5.AutoSize = true;
            this.label5.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label5.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label5.Location = new System.Drawing.Point(457, 178);
            this.label5.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label5.Name = "label5";
            this.label5.Size = new System.Drawing.Size(137, 19);
            this.label5.TabIndex = 120;
            this.label5.Text = "Academic Year:";
            // 
            // label3
            // 
            this.label3.AutoSize = true;
            this.label3.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label3.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label3.Location = new System.Drawing.Point(500, 96);
            this.label3.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label3.Name = "label3";
            this.label3.Size = new System.Drawing.Size(94, 19);
            this.label3.TabIndex = 127;
            this.label3.Text = "Last Name:";
            // 
            // label4
            // 
            this.label4.AutoSize = true;
            this.label4.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label4.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label4.Location = new System.Drawing.Point(15, 137);
            this.label4.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label4.Name = "label4";
            this.label4.Size = new System.Drawing.Size(156, 19);
            this.label4.TabIndex = 126;
            this.label4.Text = "Admission for class:";
            // 
            // admclasstcom
            // 
            this.admclasstcom.DataSource = this.classBindingSource;
            this.admclasstcom.DisplayMember = "class_id";
            this.admclasstcom.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.admclasstcom.FormattingEnabled = true;
            this.admclasstcom.Location = new System.Drawing.Point(177, 133);
            this.admclasstcom.Margin = new System.Windows.Forms.Padding(5);
            this.admclasstcom.Name = "admclasstcom";
            this.admclasstcom.Size = new System.Drawing.Size(242, 29);
            this.admclasstcom.TabIndex = 124;
            validationRule1.ErrorMessage = "%ControlName% cannot be empty.";
            validationRule1.IsRequired = true;
            this.validationProvider1.SetValidationRule(this.admclasstcom, validationRule1);
            // 
            // label6
            // 
            this.label6.AutoSize = true;
            this.label6.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label6.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label6.Location = new System.Drawing.Point(663, 234);
            this.label6.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label6.Name = "label6";
            this.label6.Size = new System.Drawing.Size(13, 19);
            this.label6.TabIndex = 131;
            this.label6.Text = " ";
            // 
            // admdate
            // 
            this.admdate.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.admdate.Format = System.Windows.Forms.DateTimePickerFormat.Short;
            this.admdate.Location = new System.Drawing.Point(604, 55);
            this.admdate.Margin = new System.Windows.Forms.Padding(5);
            this.admdate.Name = "admdate";
            this.admdate.Size = new System.Drawing.Size(137, 27);
            this.admdate.TabIndex = 125;
            this.admdate.ValueChanged += new System.EventHandler(this.admdate_ValueChanged);
            // 
            // label7
            // 
            this.label7.AutoSize = true;
            this.label7.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label7.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label7.Location = new System.Drawing.Point(460, 59);
            this.label7.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label7.Name = "label7";
            this.label7.Size = new System.Drawing.Size(132, 19);
            this.label7.TabIndex = 129;
            this.label7.Text = "Admission Date:";
            this.label7.Click += new System.EventHandler(this.label7_Click);
            // 
            // Lnametxt
            // 
            this.Lnametxt.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.Lnametxt.Location = new System.Drawing.Point(604, 96);
            this.Lnametxt.Margin = new System.Windows.Forms.Padding(5);
            this.Lnametxt.Name = "Lnametxt";
            this.Lnametxt.Size = new System.Drawing.Size(201, 27);
            this.Lnametxt.TabIndex = 123;
            // 
            // catloguedate
            // 
            this.catloguedate.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.catloguedate.Format = System.Windows.Forms.DateTimePickerFormat.Short;
            this.catloguedate.Location = new System.Drawing.Point(177, 172);
            this.catloguedate.Margin = new System.Windows.Forms.Padding(5);
            this.catloguedate.Name = "catloguedate";
            this.catloguedate.Size = new System.Drawing.Size(137, 27);
            this.catloguedate.TabIndex = 142;
            // 
            // label2
            // 
            this.label2.AutoSize = true;
            this.label2.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label2.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label2.Location = new System.Drawing.Point(46, 180);
            this.label2.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label2.Name = "label2";
            this.label2.Size = new System.Drawing.Size(125, 19);
            this.label2.TabIndex = 143;
            this.label2.Text = "Catlogue Date:";
            // 
            // label8
            // 
            this.label8.AutoSize = true;
            this.label8.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label8.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label8.Location = new System.Drawing.Point(469, 137);
            this.label8.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label8.Name = "label8";
            this.label8.Size = new System.Drawing.Size(129, 19);
            this.label8.TabIndex = 144;
            this.label8.Text = "Teacher Name:";
            // 
            // teachername
            // 
            this.teachername.FormattingEnabled = true;
            this.teachername.Location = new System.Drawing.Point(606, 133);
            this.teachername.Name = "teachername";
            this.teachername.Size = new System.Drawing.Size(162, 29);
            this.teachername.TabIndex = 145;
            validationRule2.ErrorMessage = "%ControlName% cannot be empty.";
            validationRule2.IsRequired = true;
            this.validationProvider1.SetValidationRule(this.teachername, validationRule2);
            // 
            // dataGridView1
            // 
            this.dataGridView1.AutoGenerateColumns = false;
            this.dataGridView1.AutoSizeColumnsMode = System.Windows.Forms.DataGridViewAutoSizeColumnsMode.Fill;
            this.dataGridView1.ColumnHeadersHeightSizeMode = System.Windows.Forms.DataGridViewColumnHeadersHeightSizeMode.AutoSize;
            this.dataGridView1.Columns.AddRange(new System.Windows.Forms.DataGridViewColumn[] {
            this.stdidDataGridViewTextBoxColumn,
            this.studFnameDataGridViewTextBoxColumn,
            this.studLnameDataGridViewTextBoxColumn,
            this.admissionforclassDataGridViewTextBoxColumn,
            this.academicyearDataGridViewTextBoxColumn,
            this.admissiondateDataGridViewTextBoxColumn,
            this.tcInNoDataGridViewTextBoxColumn,
            this.dobDataGridViewTextBoxColumn,
            this.castDataGridViewTextBoxColumn,
            this.genederDataGridViewTextBoxColumn});
            this.dataGridView1.DataSource = this.addStudentCatlogBindingSource;
            this.dataGridView1.Location = new System.Drawing.Point(15, 250);
            this.dataGridView1.Name = "dataGridView1";
            this.dataGridView1.Size = new System.Drawing.Size(1020, 195);
            this.dataGridView1.TabIndex = 146;
            this.dataGridView1.CellEnter += new System.Windows.Forms.DataGridViewCellEventHandler(this.dataGridView1_CellEnter);
            // 
            // stdidDataGridViewTextBoxColumn
            // 
            this.stdidDataGridViewTextBoxColumn.DataPropertyName = "std_id";
            this.stdidDataGridViewTextBoxColumn.HeaderText = "Student Id";
            this.stdidDataGridViewTextBoxColumn.Name = "stdidDataGridViewTextBoxColumn";
            this.stdidDataGridViewTextBoxColumn.ReadOnly = true;
            // 
            // studFnameDataGridViewTextBoxColumn
            // 
            this.studFnameDataGridViewTextBoxColumn.DataPropertyName = "studFname";
            this.studFnameDataGridViewTextBoxColumn.HeaderText = "Name";
            this.studFnameDataGridViewTextBoxColumn.Name = "studFnameDataGridViewTextBoxColumn";
            // 
            // studLnameDataGridViewTextBoxColumn
            // 
            this.studLnameDataGridViewTextBoxColumn.DataPropertyName = "studLname";
            this.studLnameDataGridViewTextBoxColumn.HeaderText = "Last Name";
            this.studLnameDataGridViewTextBoxColumn.Name = "studLnameDataGridViewTextBoxColumn";
            // 
            // admissionforclassDataGridViewTextBoxColumn
            // 
            this.admissionforclassDataGridViewTextBoxColumn.DataPropertyName = "admissionforclass";
            this.admissionforclassDataGridViewTextBoxColumn.HeaderText = "Admission for class";
            this.admissionforclassDataGridViewTextBoxColumn.Name = "admissionforclassDataGridViewTextBoxColumn";
            // 
            // academicyearDataGridViewTextBoxColumn
            // 
            this.academicyearDataGridViewTextBoxColumn.DataPropertyName = "academicyear";
            this.academicyearDataGridViewTextBoxColumn.HeaderText = "Academic Year";
            this.academicyearDataGridViewTextBoxColumn.Name = "academicyearDataGridViewTextBoxColumn";
            // 
            // admissiondateDataGridViewTextBoxColumn
            // 
            this.admissiondateDataGridViewTextBoxColumn.DataPropertyName = "admission_date";
            this.admissiondateDataGridViewTextBoxColumn.HeaderText = "Admission Date";
            this.admissiondateDataGridViewTextBoxColumn.Name = "admissiondateDataGridViewTextBoxColumn";
            // 
            // tcInNoDataGridViewTextBoxColumn
            // 
            this.tcInNoDataGridViewTextBoxColumn.DataPropertyName = "tcInNo";
            this.tcInNoDataGridViewTextBoxColumn.HeaderText = "Transfer Certificate No";
            this.tcInNoDataGridViewTextBoxColumn.Name = "tcInNoDataGridViewTextBoxColumn";
            // 
            // dobDataGridViewTextBoxColumn
            // 
            this.dobDataGridViewTextBoxColumn.DataPropertyName = "dob";
            this.dobDataGridViewTextBoxColumn.HeaderText = "Date of Birth";
            this.dobDataGridViewTextBoxColumn.Name = "dobDataGridViewTextBoxColumn";
            // 
            // castDataGridViewTextBoxColumn
            // 
            this.castDataGridViewTextBoxColumn.DataPropertyName = "cast";
            this.castDataGridViewTextBoxColumn.HeaderText = "Cast";
            this.castDataGridViewTextBoxColumn.Name = "castDataGridViewTextBoxColumn";
            // 
            // genederDataGridViewTextBoxColumn
            // 
            this.genederDataGridViewTextBoxColumn.DataPropertyName = "geneder";
            this.genederDataGridViewTextBoxColumn.HeaderText = "Gender";
            this.genederDataGridViewTextBoxColumn.Name = "genederDataGridViewTextBoxColumn";
            // 
            // addStudentCatlogBindingSource
            // 
            this.addStudentCatlogBindingSource.DataMember = "AddStudentCatlog";
            this.addStudentCatlogBindingSource.DataSource = this.publicDataSet;
            // 
            // publicDataSet
            // 
            this.publicDataSet.DataSetName = "publicDataSet";
            this.publicDataSet.SchemaSerializationMode = System.Data.SchemaSerializationMode.IncludeSchema;
            // 
            // label9
            // 
            this.label9.AutoSize = true;
            this.label9.Font = new System.Drawing.Font("Century Gothic", 18F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label9.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label9.Location = new System.Drawing.Point(488, 9);
            this.label9.Name = "label9";
            this.label9.Size = new System.Drawing.Size(177, 28);
            this.label9.TabIndex = 147;
            this.label9.Text = "Add Catlogue";
            // 
            // monthcom
            // 
            this.monthcom.FormattingEnabled = true;
            this.monthcom.Items.AddRange(new object[] {
            "January",
            "February",
            "March",
            "April",
            "May",
            "June",
            "July",
            "August",
            "September",
            "October",
            "November",
            "December"});
            this.monthcom.Location = new System.Drawing.Point(177, 215);
            this.monthcom.Name = "monthcom";
            this.monthcom.Size = new System.Drawing.Size(137, 29);
            this.monthcom.TabIndex = 149;
            validationRule3.ErrorMessage = "%ControlName% cannot be empty.";
            validationRule3.IsRequired = true;
            this.validationProvider1.SetValidationRule(this.monthcom, validationRule3);
            // 
            // label10
            // 
            this.label10.AutoSize = true;
            this.label10.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label10.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label10.Location = new System.Drawing.Point(106, 215);
            this.label10.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label10.Name = "label10";
            this.label10.Size = new System.Drawing.Size(61, 19);
            this.label10.TabIndex = 148;
            this.label10.Text = "Month:";
            // 
            // yearcom
            // 
            this.yearcom.FormattingEnabled = true;
            this.yearcom.Items.AddRange(new object[] {
            "2023",
            "2024",
            "2025",
            "2026",
            "2027",
            "2028",
            "2029",
            "2030",
            ""});
            this.yearcom.Location = new System.Drawing.Point(604, 211);
            this.yearcom.Name = "yearcom";
            this.yearcom.Size = new System.Drawing.Size(162, 29);
            this.yearcom.TabIndex = 151;
            validationRule4.ErrorMessage = "%ControlName% cannot be empty.";
            validationRule4.IsRequired = true;
            this.validationProvider1.SetValidationRule(this.yearcom, validationRule4);
            // 
            // label11
            // 
            this.label11.AutoSize = true;
            this.label11.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label11.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label11.Location = new System.Drawing.Point(549, 215);
            this.label11.Margin = new System.Windows.Forms.Padding(5, 0, 5, 0);
            this.label11.Name = "label11";
            this.label11.Size = new System.Drawing.Size(49, 19);
            this.label11.TabIndex = 150;
            this.label11.Text = "Year:";
            // 
            // addStudentCatlogTableAdapter
            // 
            this.addStudentCatlogTableAdapter.ClearBeforeFill = true;
            // 
            // classBindingSource
            // 
            this.classBindingSource.DataMember = "class";
            this.classBindingSource.DataSource = this.publicDataSet;
            // 
            // classTableAdapter
            // 
            this.classTableAdapter.ClearBeforeFill = true;
            // 
            // validationProvider1
            // 
            this.validationProvider1.BlinkStyle = System.Windows.Forms.ErrorBlinkStyle.NeverBlink;
            this.validationProvider1.Icon = ((System.Drawing.Icon)(resources.GetObject("validationProvider1.Icon")));
            // 
            // AddCatlogue
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(10F, 21F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.ClientSize = new System.Drawing.Size(1047, 526);
            this.Controls.Add(this.yearcom);
            this.Controls.Add(this.label11);
            this.Controls.Add(this.monthcom);
            this.Controls.Add(this.label10);
            this.Controls.Add(this.label9);
            this.Controls.Add(this.dataGridView1);
            this.Controls.Add(this.teachername);
            this.Controls.Add(this.label8);
            this.Controls.Add(this.catloguedate);
            this.Controls.Add(this.label2);
            this.Controls.Add(this.sysidtxt);
            this.Controls.Add(this.label28);
            this.Controls.Add(this.admyearcom);
            this.Controls.Add(this.fnametxt);
            this.Controls.Add(this.label1);
            this.Controls.Add(this.label5);
            this.Controls.Add(this.label3);
            this.Controls.Add(this.label4);
            this.Controls.Add(this.admclasstcom);
            this.Controls.Add(this.label6);
            this.Controls.Add(this.admdate);
            this.Controls.Add(this.label7);
            this.Controls.Add(this.Lnametxt);
            this.Controls.Add(this.btnadd);
            this.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.Margin = new System.Windows.Forms.Padding(5);
            this.Name = "AddCatlogue";
            this.Text = "AddCatlogue";
            this.Load += new System.EventHandler(this.AddCatlogue_Load);
            ((System.ComponentModel.ISupportInitialize)(this.dataGridView1)).EndInit();
            ((System.ComponentModel.ISupportInitialize)(this.addStudentCatlogBindingSource)).EndInit();
            ((System.ComponentModel.ISupportInitialize)(this.publicDataSet)).EndInit();
            ((System.ComponentModel.ISupportInitialize)(this.classBindingSource)).EndInit();
            this.ResumeLayout(false);
            this.PerformLayout();

        }

        #endregion
        private System.Windows.Forms.Button btnadd;
        private System.Windows.Forms.TextBox sysidtxt;
        private System.Windows.Forms.Label label28;
        private System.Windows.Forms.ComboBox admyearcom;
        private System.Windows.Forms.TextBox fnametxt;
        private System.Windows.Forms.Label label1;
        private System.Windows.Forms.Label label5;
        private System.Windows.Forms.Label label3;
        private System.Windows.Forms.Label label4;
        private System.Windows.Forms.ComboBox admclasstcom;
        private System.Windows.Forms.Label label6;
        private System.Windows.Forms.DateTimePicker admdate;
        private System.Windows.Forms.Label label7;
        private System.Windows.Forms.TextBox Lnametxt;
        private System.Windows.Forms.DateTimePicker catloguedate;
        private System.Windows.Forms.Label label2;
        private System.Windows.Forms.Label label8;
        private System.Windows.Forms.ComboBox teachername;
        private System.Windows.Forms.DataGridView dataGridView1;
        private System.Windows.Forms.Label label9;
        private System.Windows.Forms.ComboBox monthcom;
        private System.Windows.Forms.Label label10;
        private System.Windows.Forms.ComboBox yearcom;
        private System.Windows.Forms.Label label11;
        private publicDataSet publicDataSet;
        private System.Windows.Forms.BindingSource addStudentCatlogBindingSource;
        private publicDataSetTableAdapters.AddStudentCatlogTableAdapter addStudentCatlogTableAdapter;
        private System.Windows.Forms.DataGridViewTextBoxColumn stdidDataGridViewTextBoxColumn;
        private System.Windows.Forms.DataGridViewTextBoxColumn studFnameDataGridViewTextBoxColumn;
        private System.Windows.Forms.DataGridViewTextBoxColumn studLnameDataGridViewTextBoxColumn;
        private System.Windows.Forms.DataGridViewTextBoxColumn admissionforclassDataGridViewTextBoxColumn;
        private System.Windows.Forms.DataGridViewTextBoxColumn academicyearDataGridViewTextBoxColumn;
        private System.Windows.Forms.DataGridViewTextBoxColumn admissiondateDataGridViewTextBoxColumn;
        private System.Windows.Forms.DataGridViewTextBoxColumn tcInNoDataGridViewTextBoxColumn;
        private System.Windows.Forms.DataGridViewTextBoxColumn dobDataGridViewTextBoxColumn;
        private System.Windows.Forms.DataGridViewTextBoxColumn castDataGridViewTextBoxColumn;
        private System.Windows.Forms.DataGridViewTextBoxColumn genederDataGridViewTextBoxColumn;
        private System.Windows.Forms.BindingSource classBindingSource;
        private publicDataSetTableAdapters.classTableAdapter classTableAdapter;
        private Noogen.Validation.ValidationProvider validationProvider1;
    }
}