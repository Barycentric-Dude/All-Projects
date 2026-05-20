namespace School_Management_System.setting
{
    partial class YearSetup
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
            this.FromYear = new System.Windows.Forms.DateTimePicker();
            this.ToYear = new System.Windows.Forms.DateTimePicker();
            this.New = new System.Windows.Forms.Button();
            this.SuspendLayout();
            // 
            // FromYear
            // 
            this.FromYear.Location = new System.Drawing.Point(154, 48);
            this.FromYear.Name = "FromYear";
            this.FromYear.Size = new System.Drawing.Size(200, 20);
            this.FromYear.TabIndex = 0;
            // 
            // ToYear
            // 
            this.ToYear.Location = new System.Drawing.Point(435, 48);
            this.ToYear.Name = "ToYear";
            this.ToYear.Size = new System.Drawing.Size(200, 20);
            this.ToYear.TabIndex = 1;
            // 
            // New
            // 
            this.New.Location = new System.Drawing.Point(51, 12);
            this.New.Name = "New";
            this.New.Size = new System.Drawing.Size(75, 23);
            this.New.TabIndex = 2;
            this.New.Text = "New";
            this.New.UseVisualStyleBackColor = true;
            this.New.Click += new System.EventHandler(this.New_Click);
            // 
            // YearSetup
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(6F, 13F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.ClientSize = new System.Drawing.Size(800, 450);
            this.Controls.Add(this.New);
            this.Controls.Add(this.ToYear);
            this.Controls.Add(this.FromYear);
            this.Name = "YearSetup";
            this.Text = "YearSetup";
            this.ResumeLayout(false);

        }

        #endregion

        private System.Windows.Forms.DateTimePicker FromYear;
        private System.Windows.Forms.DateTimePicker ToYear;
        private System.Windows.Forms.Button New;
    }
}