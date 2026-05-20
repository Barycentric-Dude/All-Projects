namespace School_Management_System.Teacher
{
    partial class Teacher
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
            Noogen.Validation.ValidationRule validationRule8 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule2 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule6 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule9 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule10 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule7 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule4 = new Noogen.Validation.ValidationRule();
            System.ComponentModel.ComponentResourceManager resources = new System.ComponentModel.ComponentResourceManager(typeof(Teacher));
            Noogen.Validation.ValidationRule validationRule1 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule5 = new Noogen.Validation.ValidationRule();
            Noogen.Validation.ValidationRule validationRule3 = new Noogen.Validation.ValidationRule();
            this.lbltchr = new System.Windows.Forms.Label();
            this.subjectxt = new System.Windows.Forms.ComboBox();
            this.fullnametxt = new System.Windows.Forms.TextBox();
            this.Dobcmb = new System.Windows.Forms.DateTimePicker();
            this.label2 = new System.Windows.Forms.Label();
            this.categorytxt = new System.Windows.Forms.TextBox();
            this.label3 = new System.Windows.Forms.Label();
            this.label4 = new System.Windows.Forms.Label();
            this.label5 = new System.Windows.Forms.Label();
            this.joindatecmb = new System.Windows.Forms.DateTimePicker();
            this.label6 = new System.Windows.Forms.Label();
            this.qualificationtxt = new System.Windows.Forms.TextBox();
            this.label7 = new System.Windows.Forms.Label();
            this.label8 = new System.Windows.Forms.Label();
            this.label9 = new System.Windows.Forms.Label();
            this.label10 = new System.Windows.Forms.Label();
            this.btnadd = new System.Windows.Forms.Button();
            this.cellnotxt = new System.Windows.Forms.TextBox();
            this.expertxt = new System.Windows.Forms.TextBox();
            this.aadhartxt = new System.Windows.Forms.TextBox();
            this.pantxt = new System.Windows.Forms.TextBox();
            this.label1 = new System.Windows.Forms.Label();
            this.label11 = new System.Windows.Forms.Label();
            this.label12 = new System.Windows.Forms.Label();
            this.terminateDate = new System.Windows.Forms.DateTimePicker();
            this.validationProvider2 = new Noogen.Validation.ValidationProvider(this.components);
            this.addresstxt = new System.Windows.Forms.TextBox();
            this.emptype = new System.Windows.Forms.ComboBox();
            this.gendercmb = new System.Windows.Forms.ComboBox();
            this.label13 = new System.Windows.Forms.Label();
            this.label14 = new System.Windows.Forms.Label();
            this.tableLayoutPanel1 = new System.Windows.Forms.TableLayoutPanel();
            this.statusStrip1 = new System.Windows.Forms.StatusStrip();
            this.toolStripStatusLabel1 = new System.Windows.Forms.ToolStripStatusLabel();
            this.toolStripStatusLabel2 = new System.Windows.Forms.ToolStripStatusLabel();
            this.tableLayoutPanel1.SuspendLayout();
            this.statusStrip1.SuspendLayout();
            this.SuspendLayout();
            // 
            // lbltchr
            // 
            this.tableLayoutPanel1.SetColumnSpan(this.lbltchr, 4);
            this.lbltchr.Font = new System.Drawing.Font("Verdana", 15.75F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.lbltchr.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.lbltchr.Location = new System.Drawing.Point(3, 0);
            this.lbltchr.Name = "lbltchr";
            this.lbltchr.Size = new System.Drawing.Size(849, 40);
            this.lbltchr.TabIndex = 0;
            this.lbltchr.Text = "Add New Staff ";
            this.lbltchr.TextAlign = System.Drawing.ContentAlignment.MiddleCenter;
            // 
            // subjectxt
            // 
            this.subjectxt.FormattingEnabled = true;
            this.subjectxt.Items.AddRange(new object[] {
            "All Subjecr",
            "Marathi",
            "Hindi",
            "English"});
            this.subjectxt.Location = new System.Drawing.Point(616, 113);
            this.subjectxt.Name = "subjectxt";
            this.subjectxt.Size = new System.Drawing.Size(235, 31);
            this.subjectxt.TabIndex = 5;
            validationRule8.RegExPattern = "([a-zA-Z])$";
            this.validationProvider2.SetValidationRule(this.subjectxt, validationRule8);
            // 
            // fullnametxt
            // 
            this.tableLayoutPanel1.SetColumnSpan(this.fullnametxt, 2);
            this.fullnametxt.Location = new System.Drawing.Point(193, 43);
            this.fullnametxt.Name = "fullnametxt";
            this.fullnametxt.Size = new System.Drawing.Size(417, 32);
            this.fullnametxt.TabIndex = 1;
            validationRule2.IsRequired = true;
            validationRule2.RegExPattern = "([a-zA-Z])$";
            this.validationProvider2.SetValidationRule(this.fullnametxt, validationRule2);
            // 
            // Dobcmb
            // 
            this.Dobcmb.Format = System.Windows.Forms.DateTimePickerFormat.Short;
            this.Dobcmb.Location = new System.Drawing.Point(193, 151);
            this.Dobcmb.Name = "Dobcmb";
            this.Dobcmb.Size = new System.Drawing.Size(168, 32);
            this.Dobcmb.TabIndex = 6;
            // 
            // label2
            // 
            this.label2.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label2.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label2.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label2.Location = new System.Drawing.Point(3, 40);
            this.label2.Name = "label2";
            this.label2.Size = new System.Drawing.Size(184, 30);
            this.label2.TabIndex = 4;
            this.label2.Text = "Full Name:";
            this.label2.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label2.Click += new System.EventHandler(this.label2_Click);
            // 
            // categorytxt
            // 
            this.categorytxt.Location = new System.Drawing.Point(193, 113);
            this.categorytxt.Name = "categorytxt";
            this.categorytxt.Size = new System.Drawing.Size(257, 32);
            this.categorytxt.TabIndex = 4;
            validationRule6.IsRequired = true;
            validationRule6.RegExPattern = "([a-zA-Z])$";
            this.validationProvider2.SetValidationRule(this.categorytxt, validationRule6);
            // 
            // label3
            // 
            this.label3.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label3.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label3.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label3.Location = new System.Drawing.Point(3, 78);
            this.label3.Name = "label3";
            this.label3.Size = new System.Drawing.Size(184, 29);
            this.label3.TabIndex = 4;
            this.label3.Text = "Employee Type:";
            this.label3.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // label4
            // 
            this.label4.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label4.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label4.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label4.Location = new System.Drawing.Point(456, 110);
            this.label4.Name = "label4";
            this.label4.Size = new System.Drawing.Size(154, 30);
            this.label4.TabIndex = 5;
            this.label4.Text = "Subject:";
            this.label4.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label4.Click += new System.EventHandler(this.label4_Click);
            // 
            // label5
            // 
            this.label5.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label5.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label5.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label5.Location = new System.Drawing.Point(3, 148);
            this.label5.Name = "label5";
            this.label5.Size = new System.Drawing.Size(184, 30);
            this.label5.TabIndex = 6;
            this.label5.Text = "Date Of Birth";
            this.label5.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // joindatecmb
            // 
            this.joindatecmb.Format = System.Windows.Forms.DateTimePickerFormat.Short;
            this.joindatecmb.Location = new System.Drawing.Point(616, 151);
            this.joindatecmb.Name = "joindatecmb";
            this.joindatecmb.Size = new System.Drawing.Size(235, 32);
            this.joindatecmb.TabIndex = 7;
            // 
            // label6
            // 
            this.label6.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label6.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label6.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label6.Location = new System.Drawing.Point(456, 148);
            this.label6.Name = "label6";
            this.label6.Size = new System.Drawing.Size(154, 30);
            this.label6.TabIndex = 6;
            this.label6.Text = "Join Date:";
            this.label6.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // qualificationtxt
            // 
            this.qualificationtxt.Location = new System.Drawing.Point(193, 189);
            this.qualificationtxt.Name = "qualificationtxt";
            this.qualificationtxt.Size = new System.Drawing.Size(257, 32);
            this.qualificationtxt.TabIndex = 8;
            validationRule9.IsRequired = true;
            validationRule9.RegExPattern = "([a-zA-Z])$";
            this.validationProvider2.SetValidationRule(this.qualificationtxt, validationRule9);
            // 
            // label7
            // 
            this.label7.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label7.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label7.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label7.Location = new System.Drawing.Point(3, 186);
            this.label7.Name = "label7";
            this.label7.Size = new System.Drawing.Size(184, 30);
            this.label7.TabIndex = 4;
            this.label7.Text = "Qualification:";
            this.label7.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // label8
            // 
            this.label8.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label8.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label8.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label8.Location = new System.Drawing.Point(3, 262);
            this.label8.Name = "label8";
            this.label8.Size = new System.Drawing.Size(184, 30);
            this.label8.TabIndex = 8;
            this.label8.Text = "Mobile No:";
            this.label8.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // label9
            // 
            this.label9.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label9.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label9.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label9.Location = new System.Drawing.Point(456, 186);
            this.label9.Name = "label9";
            this.label9.Size = new System.Drawing.Size(154, 30);
            this.label9.TabIndex = 8;
            this.label9.Text = "Experience:";
            this.label9.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // label10
            // 
            this.label10.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label10.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label10.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label10.Location = new System.Drawing.Point(3, 300);
            this.label10.Name = "label10";
            this.label10.Size = new System.Drawing.Size(184, 33);
            this.label10.TabIndex = 10;
            this.label10.Text = "Address:";
            this.label10.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // btnadd
            // 
            this.btnadd.BackColor = System.Drawing.Color.SteelBlue;
            this.btnadd.FlatStyle = System.Windows.Forms.FlatStyle.Popup;
            this.btnadd.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.btnadd.ForeColor = System.Drawing.Color.White;
            this.btnadd.Location = new System.Drawing.Point(616, 303);
            this.btnadd.Name = "btnadd";
            this.btnadd.Size = new System.Drawing.Size(235, 72);
            this.btnadd.TabIndex = 15;
            this.btnadd.Text = "Save";
            this.btnadd.UseVisualStyleBackColor = false;
            this.btnadd.Click += new System.EventHandler(this.btnadd_Click);
            // 
            // cellnotxt
            // 
            this.cellnotxt.Location = new System.Drawing.Point(193, 265);
            this.cellnotxt.Name = "cellnotxt";
            this.cellnotxt.Size = new System.Drawing.Size(257, 32);
            this.cellnotxt.TabIndex = 9;
            validationRule10.IsRequired = true;
            validationRule10.RegExPattern = "^-?(([1-9]\\d*)|0)(.0*[1-9](0*[1-9])*)?$";
            this.validationProvider2.SetValidationRule(this.cellnotxt, validationRule10);
            // 
            // expertxt
            // 
            this.expertxt.Location = new System.Drawing.Point(616, 189);
            this.expertxt.Name = "expertxt";
            this.expertxt.Size = new System.Drawing.Size(235, 32);
            this.expertxt.TabIndex = 10;
            validationRule7.InitialValue = "0 years";
            this.validationProvider2.SetValidationRule(this.expertxt, validationRule7);
            // 
            // aadhartxt
            // 
            this.aadhartxt.Location = new System.Drawing.Point(616, 227);
            this.aadhartxt.Name = "aadhartxt";
            this.aadhartxt.Size = new System.Drawing.Size(235, 32);
            this.aadhartxt.TabIndex = 12;
            validationRule4.IsRequired = true;
            this.validationProvider2.SetValidationRule(this.aadhartxt, validationRule4);
            // 
            // pantxt
            // 
            this.pantxt.Location = new System.Drawing.Point(193, 227);
            this.pantxt.Name = "pantxt";
            this.pantxt.Size = new System.Drawing.Size(257, 32);
            this.pantxt.TabIndex = 11;
            // 
            // label1
            // 
            this.label1.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label1.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label1.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label1.Location = new System.Drawing.Point(456, 224);
            this.label1.Name = "label1";
            this.label1.Size = new System.Drawing.Size(154, 30);
            this.label1.TabIndex = 16;
            this.label1.Text = "AAdhar no:";
            this.label1.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // label11
            // 
            this.label11.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label11.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label11.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label11.Location = new System.Drawing.Point(3, 224);
            this.label11.Name = "label11";
            this.label11.Size = new System.Drawing.Size(184, 30);
            this.label11.TabIndex = 17;
            this.label11.Text = "PAN No:";
            this.label11.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // label12
            // 
            this.label12.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label12.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label12.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label12.Location = new System.Drawing.Point(456, 262);
            this.label12.Name = "label12";
            this.label12.Size = new System.Drawing.Size(154, 30);
            this.label12.TabIndex = 19;
            this.label12.Text = "Terminate Date";
            this.label12.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // terminateDate
            // 
            this.terminateDate.Format = System.Windows.Forms.DateTimePickerFormat.Short;
            this.terminateDate.Location = new System.Drawing.Point(616, 265);
            this.terminateDate.Name = "terminateDate";
            this.terminateDate.Size = new System.Drawing.Size(235, 32);
            this.terminateDate.TabIndex = 14;
            this.terminateDate.Value = new System.DateTime(2023, 9, 17, 19, 54, 27, 0);
            this.terminateDate.ValueChanged += new System.EventHandler(this.terminateDate_ValueChanged);
            // 
            // validationProvider2
            // 
            this.validationProvider2.BlinkStyle = System.Windows.Forms.ErrorBlinkStyle.NeverBlink;
            this.validationProvider2.Icon = ((System.Drawing.Icon)(resources.GetObject("validationProvider2.Icon")));
            // 
            // addresstxt
            // 
            this.tableLayoutPanel1.SetColumnSpan(this.addresstxt, 2);
            this.addresstxt.Location = new System.Drawing.Point(193, 303);
            this.addresstxt.Multiline = true;
            this.addresstxt.Name = "addresstxt";
            this.addresstxt.Size = new System.Drawing.Size(417, 72);
            this.addresstxt.TabIndex = 13;
            validationRule1.IsRequired = true;
            this.validationProvider2.SetValidationRule(this.addresstxt, validationRule1);
            // 
            // emptype
            // 
            this.emptype.FormattingEnabled = true;
            this.emptype.Items.AddRange(new object[] {
            "Teacher",
            "Admin",
            "Helper",
            "Driver",
            "Security"});
            this.emptype.Location = new System.Drawing.Point(193, 81);
            this.emptype.Name = "emptype";
            this.emptype.Size = new System.Drawing.Size(257, 31);
            this.emptype.TabIndex = 2;
            validationRule5.IsRequired = true;
            this.validationProvider2.SetValidationRule(this.emptype, validationRule5);
            // 
            // gendercmb
            // 
            this.gendercmb.FormattingEnabled = true;
            this.gendercmb.Items.AddRange(new object[] {
            "Male",
            "Female"});
            this.gendercmb.Location = new System.Drawing.Point(616, 81);
            this.gendercmb.Name = "gendercmb";
            this.gendercmb.Size = new System.Drawing.Size(235, 31);
            this.gendercmb.TabIndex = 3;
            validationRule3.IsRequired = true;
            this.validationProvider2.SetValidationRule(this.gendercmb, validationRule3);
            // 
            // label13
            // 
            this.label13.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label13.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label13.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label13.Location = new System.Drawing.Point(456, 78);
            this.label13.Name = "label13";
            this.label13.Size = new System.Drawing.Size(154, 32);
            this.label13.TabIndex = 22;
            this.label13.Text = "Gender:";
            this.label13.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // label14
            // 
            this.label14.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Bold, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.label14.ForeColor = System.Drawing.Color.FromArgb(((int)(((byte)(0)))), ((int)(((byte)(71)))), ((int)(((byte)(163)))));
            this.label14.ImageAlign = System.Drawing.ContentAlignment.MiddleLeft;
            this.label14.Location = new System.Drawing.Point(3, 110);
            this.label14.Name = "label14";
            this.label14.Size = new System.Drawing.Size(184, 32);
            this.label14.TabIndex = 24;
            this.label14.Text = "Category:";
            this.label14.TextAlign = System.Drawing.ContentAlignment.MiddleLeft;
            // 
            // tableLayoutPanel1
            // 
            this.tableLayoutPanel1.ColumnCount = 4;
            this.tableLayoutPanel1.ColumnStyles.Add(new System.Windows.Forms.ColumnStyle(System.Windows.Forms.SizeType.Percent, 42.06009F));
            this.tableLayoutPanel1.ColumnStyles.Add(new System.Windows.Forms.ColumnStyle(System.Windows.Forms.SizeType.Percent, 57.93991F));
            this.tableLayoutPanel1.ColumnStyles.Add(new System.Windows.Forms.ColumnStyle(System.Windows.Forms.SizeType.Absolute, 160F));
            this.tableLayoutPanel1.ColumnStyles.Add(new System.Windows.Forms.ColumnStyle(System.Windows.Forms.SizeType.Absolute, 241F));
            this.tableLayoutPanel1.Controls.Add(this.label2, 0, 2);
            this.tableLayoutPanel1.Controls.Add(this.lbltchr, 0, 0);
            this.tableLayoutPanel1.Controls.Add(this.addresstxt, 1, 9);
            this.tableLayoutPanel1.Controls.Add(this.label14, 0, 4);
            this.tableLayoutPanel1.Controls.Add(this.label10, 0, 9);
            this.tableLayoutPanel1.Controls.Add(this.btnadd, 3, 9);
            this.tableLayoutPanel1.Controls.Add(this.terminateDate, 3, 8);
            this.tableLayoutPanel1.Controls.Add(this.label12, 2, 8);
            this.tableLayoutPanel1.Controls.Add(this.fullnametxt, 1, 2);
            this.tableLayoutPanel1.Controls.Add(this.gendercmb, 3, 3);
            this.tableLayoutPanel1.Controls.Add(this.aadhartxt, 3, 7);
            this.tableLayoutPanel1.Controls.Add(this.label3, 0, 3);
            this.tableLayoutPanel1.Controls.Add(this.label1, 2, 7);
            this.tableLayoutPanel1.Controls.Add(this.label8, 0, 8);
            this.tableLayoutPanel1.Controls.Add(this.pantxt, 1, 7);
            this.tableLayoutPanel1.Controls.Add(this.label13, 2, 3);
            this.tableLayoutPanel1.Controls.Add(this.emptype, 1, 3);
            this.tableLayoutPanel1.Controls.Add(this.label11, 0, 7);
            this.tableLayoutPanel1.Controls.Add(this.categorytxt, 1, 4);
            this.tableLayoutPanel1.Controls.Add(this.expertxt, 3, 6);
            this.tableLayoutPanel1.Controls.Add(this.label4, 2, 4);
            this.tableLayoutPanel1.Controls.Add(this.subjectxt, 3, 4);
            this.tableLayoutPanel1.Controls.Add(this.label5, 0, 5);
            this.tableLayoutPanel1.Controls.Add(this.Dobcmb, 1, 5);
            this.tableLayoutPanel1.Controls.Add(this.label9, 2, 6);
            this.tableLayoutPanel1.Controls.Add(this.label6, 2, 5);
            this.tableLayoutPanel1.Controls.Add(this.joindatecmb, 3, 5);
            this.tableLayoutPanel1.Controls.Add(this.qualificationtxt, 1, 6);
            this.tableLayoutPanel1.Controls.Add(this.label7, 0, 6);
            this.tableLayoutPanel1.Controls.Add(this.cellnotxt, 1, 8);
            this.tableLayoutPanel1.Location = new System.Drawing.Point(12, 0);
            this.tableLayoutPanel1.Name = "tableLayoutPanel1";
            this.tableLayoutPanel1.RowCount = 11;
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle(System.Windows.Forms.SizeType.Absolute, 40F));
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.RowStyles.Add(new System.Windows.Forms.RowStyle());
            this.tableLayoutPanel1.Size = new System.Drawing.Size(855, 406);
            this.tableLayoutPanel1.TabIndex = 25;
            // 
            // statusStrip1
            // 
            this.statusStrip1.ImageScalingSize = new System.Drawing.Size(20, 20);
            this.statusStrip1.Items.AddRange(new System.Windows.Forms.ToolStripItem[] {
            this.toolStripStatusLabel1,
            this.toolStripStatusLabel2});
            this.statusStrip1.Location = new System.Drawing.Point(0, 444);
            this.statusStrip1.Name = "statusStrip1";
            this.statusStrip1.RenderMode = System.Windows.Forms.ToolStripRenderMode.Professional;
            this.statusStrip1.Size = new System.Drawing.Size(879, 22);
            this.statusStrip1.TabIndex = 26;
            this.statusStrip1.Text = "statusStrip1";
            // 
            // toolStripStatusLabel1
            // 
            this.toolStripStatusLabel1.AutoSize = false;
            this.toolStripStatusLabel1.Name = "toolStripStatusLabel1";
            this.toolStripStatusLabel1.Size = new System.Drawing.Size(300, 16);
            this.toolStripStatusLabel1.Text = "toolStripStatusLabel1";
            // 
            // toolStripStatusLabel2
            // 
            this.toolStripStatusLabel2.AutoSize = false;
            this.toolStripStatusLabel2.Name = "toolStripStatusLabel2";
            this.toolStripStatusLabel2.Size = new System.Drawing.Size(300, 16);
            this.toolStripStatusLabel2.Text = "toolStripStatusLabel2";
            // 
            // Teacher
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(12F, 23F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.BackColor = System.Drawing.Color.LemonChiffon;
            this.ClientSize = new System.Drawing.Size(879, 466);
            this.Controls.Add(this.statusStrip1);
            this.Controls.Add(this.tableLayoutPanel1);
            this.Font = new System.Drawing.Font("Century Gothic", 12F, System.Drawing.FontStyle.Regular, System.Drawing.GraphicsUnit.Point, ((byte)(0)));
            this.FormBorderStyle = System.Windows.Forms.FormBorderStyle.Fixed3D;
            this.Margin = new System.Windows.Forms.Padding(5);
            this.Name = "Teacher";
            this.StartPosition = System.Windows.Forms.FormStartPosition.CenterScreen;
            this.Text = "Teacher";
            this.Load += new System.EventHandler(this.Teacher_Load);
            this.tableLayoutPanel1.ResumeLayout(false);
            this.tableLayoutPanel1.PerformLayout();
            this.statusStrip1.ResumeLayout(false);
            this.statusStrip1.PerformLayout();
            this.ResumeLayout(false);
            this.PerformLayout();

        }

        #endregion

        private System.Windows.Forms.Label lbltchr;
        private System.Windows.Forms.ComboBox subjectxt;
        private System.Windows.Forms.TextBox fullnametxt;
        private System.Windows.Forms.DateTimePicker Dobcmb;
        private System.Windows.Forms.Label label2;
        private System.Windows.Forms.TextBox categorytxt;
        private System.Windows.Forms.Label label3;
        private System.Windows.Forms.Label label4;
        private System.Windows.Forms.Label label5;
        private System.Windows.Forms.DateTimePicker joindatecmb;
        private System.Windows.Forms.Label label6;
        private System.Windows.Forms.TextBox qualificationtxt;
        private System.Windows.Forms.Label label7;
        private System.Windows.Forms.Label label8;
        private System.Windows.Forms.Label label9;
        private System.Windows.Forms.Label label10;
        private System.Windows.Forms.Button btnadd;
        private System.Windows.Forms.TextBox cellnotxt;
        private System.Windows.Forms.TextBox expertxt;
        private System.Windows.Forms.TextBox aadhartxt;
        private System.Windows.Forms.TextBox pantxt;
        private System.Windows.Forms.Label label1;
        private System.Windows.Forms.Label label11;
        private System.Windows.Forms.Label label12;
        private System.Windows.Forms.DateTimePicker terminateDate;
        private Noogen.Validation.ValidationProvider validationProvider2;
        private System.Windows.Forms.TextBox addresstxt;
        private System.Windows.Forms.ComboBox emptype;
        private System.Windows.Forms.ComboBox gendercmb;
        private System.Windows.Forms.Label label13;
        private System.Windows.Forms.Label label14;
        private System.Windows.Forms.TableLayoutPanel tableLayoutPanel1;
        private System.Windows.Forms.StatusStrip statusStrip1;
        private System.Windows.Forms.ToolStripStatusLabel toolStripStatusLabel1;
        private System.Windows.Forms.ToolStripStatusLabel toolStripStatusLabel2;
    }
}