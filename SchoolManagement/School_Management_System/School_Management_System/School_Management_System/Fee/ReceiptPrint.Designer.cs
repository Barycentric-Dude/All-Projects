namespace School_Management_System.Fee
{
    partial class ReceiptPrint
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
            Microsoft.Reporting.WinForms.ReportDataSource reportDataSource1 = new Microsoft.Reporting.WinForms.ReportDataSource();
            this.feeCollectionBindingSource = new System.Windows.Forms.BindingSource(this.components);
            this.publicDataSet = new School_Management_System.publicDataSet();
            this.reportViewer1 = new Microsoft.Reporting.WinForms.ReportViewer();
            this.feeCollectionTableAdapter = new School_Management_System.publicDataSetTableAdapters.FeeCollectionTableAdapter();
            ((System.ComponentModel.ISupportInitialize)(this.feeCollectionBindingSource)).BeginInit();
            ((System.ComponentModel.ISupportInitialize)(this.publicDataSet)).BeginInit();
            this.SuspendLayout();
            // 
            // feeCollectionBindingSource
            // 
            this.feeCollectionBindingSource.DataMember = "FeeCollection";
            this.feeCollectionBindingSource.DataSource = this.publicDataSet;
            // 
            // publicDataSet
            // 
            this.publicDataSet.DataSetName = "publicDataSet";
            this.publicDataSet.SchemaSerializationMode = System.Data.SchemaSerializationMode.IncludeSchema;
            // 
            // reportViewer1
            // 
            this.reportViewer1.Dock = System.Windows.Forms.DockStyle.Fill;
            reportDataSource1.Name = "DataSet1";
            reportDataSource1.Value = this.feeCollectionBindingSource;
            this.reportViewer1.LocalReport.DataSources.Add(reportDataSource1);
            this.reportViewer1.LocalReport.ReportEmbeddedResource = "School_Management_System.Report1.rdlc";
            this.reportViewer1.Location = new System.Drawing.Point(0, 0);
            this.reportViewer1.Name = "reportViewer1";
            this.reportViewer1.ServerReport.BearerToken = null;
            this.reportViewer1.Size = new System.Drawing.Size(800, 450);
            this.reportViewer1.TabIndex = 0;
            // 
            // feeCollectionTableAdapter
            // 
            this.feeCollectionTableAdapter.ClearBeforeFill = true;
            // 
            // ReceiptPrint
            // 
            this.AutoScaleDimensions = new System.Drawing.SizeF(6F, 13F);
            this.AutoScaleMode = System.Windows.Forms.AutoScaleMode.Font;
            this.ClientSize = new System.Drawing.Size(800, 450);
            this.Controls.Add(this.reportViewer1);
            this.Name = "ReceiptPrint";
            this.Text = "ReceiptPrint";
            this.Load += new System.EventHandler(this.ReceiptPrint_Load);
            ((System.ComponentModel.ISupportInitialize)(this.feeCollectionBindingSource)).EndInit();
            ((System.ComponentModel.ISupportInitialize)(this.publicDataSet)).EndInit();
            this.ResumeLayout(false);

        }

        #endregion

        private Microsoft.Reporting.WinForms.ReportViewer reportViewer1;
        private publicDataSet publicDataSet;
        private System.Windows.Forms.BindingSource feeCollectionBindingSource;
        private publicDataSetTableAdapters.FeeCollectionTableAdapter feeCollectionTableAdapter;
    }
}