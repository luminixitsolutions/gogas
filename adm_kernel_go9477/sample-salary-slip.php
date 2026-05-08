<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payslip - June 2025</title>
<style>
  * { box-sizing: border-box; }
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    font-size: 12px;
    color: #000;
    margin: 0;
    padding: 20px;
    background: #fff;
  }

  .payslip-container {
    max-width: 820px;
    margin: 0 auto;
    border: 1px solid #000;
    padding: 18px 22px;
    background: #fff;
  }

  .company-header {
    text-align: center;
    font-weight: bold;
    font-size: 16px;
    text-transform: uppercase;
  }

  .company-address {
    text-align: center;
    font-size: 11px;
    margin-bottom: 10px;
  }

  .payslip-title {
    text-align: center;
    font-weight: bold;
    font-size: 14px;
    text-decoration: underline;
    margin: 8px 0 14px;
  }

  .emp-info {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
    font-size: 11px;
    margin-bottom: 10px;
  }

  .emp-info div {
    padding: 4px 6px;
    border: 1px solid #ccc;
  }

  .emp-info strong {
    display: inline-block;
    width: 70px;
  }

  .attendance {
    font-size: 11px;
    margin-bottom: 8px;
  }

  .attendance table {
    width: 100%;
    border-collapse: collapse;
  }

  .attendance th, .attendance td {
    border: 1px solid #aaa;
    padding: 5px 8px;
    text-align: center;
  }

  .earnings-deductions {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-top: 12px;
  }

  .earnings-deductions table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
  }

  .earnings-deductions th, .earnings-deductions td {
    border: 1px solid #bbb;
    padding: 6px 8px;
  }

  .earnings-deductions th {
    background: #f3f3f3;
  }

  .earnings-deductions td:nth-child(2) {
    text-align: right;
  }

  .totals {
    display: flex;
    justify-content: space-between;
    font-weight: bold;
    border-top: 1px solid #333;
    border-bottom: 1px solid #333;
    padding: 6px 4px;
    margin-top: 8px;
  }

  .amount-words {
    font-style: italic;
    margin-top: 6px;
    font-size: 11px;
  }

  .payment-details {
    margin-top: 15px;
    border: 1px solid #999;
  }

  .payment-details caption {
    font-weight: bold;
    text-align: left;
    background: #f3f3f3;
    padding: 6px 10px;
    border-bottom: 1px solid #999;
  }

  .payment-details table {
    width: 100%;
    border-collapse: collapse;
    font-size: 11px;
  }

  .payment-details th, .payment-details td {
    border: 1px solid #999;
    padding: 6px 8px;
    text-align: center;
  }

  footer {
    text-align: right;
    margin-top: 15px;
    font-size: 10px;
    color: #555;
  }

  @media print {
    body { margin: 0; padding: 0; }
    .payslip-container { border: none; padding: 10mm; width: 190mm; }
  }
</style>
</head>
<body>

<div class="payslip-container">

  <div class="company-header">MAHACHAI PRIVATE LIMITED</div>
  <div class="company-address">Plot No. 01, Khamla, Nagpur, Maharashtra - 440022</div>

  <div class="payslip-title">Payslip for the Month of Sept 2025</div>

  <div class="emp-info">
    <div><strong>Name:</strong> ANURAG KATOLKAR</div>
    <div><strong>Emp Code:</strong> USI24009</div>
    <div><strong>UAN No:</strong> -</div>
    <div><strong>Location:</strong> HO</div>
    <div><strong>Department:</strong> IT </div>
    <div><strong>Designation:</strong> Sales & Support</div>
    <div><strong>PF No.:</strong> - </div>
    <div><strong>ESIC No.:</strong> - </div>
    <div><strong>PAN:</strong> EVSPS3728E</div>
  </div>

  <div class="attendance">
    <table>
      <thead>
        <tr>
          <th>Total Days</th>
          <th>Days Present</th>
          <th>LWP/Absent</th>
          <th>PH/WEO</th>
          <th>Sick Leave</th>
          <th>Earned Leave</th>
          <th>Casual Leave</th>
          <th>Compensatory Leave</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>30</td>
          <td>25</td>
          <td>1</td>
          <td>4</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
          <td>0</td>
        </tr>
      </tbody>
    </table>
  </div>

 

  <div class="earnings-deductions">
    <div>
      <table>
        <thead><tr><th>Earnings</th><th>Amount (₹)</th></tr></thead>
        <tbody>
          <tr><td>Basic Salary</td><td>10,000.00</td></tr>
          <tr><td>HRA</td><td>2500.00</td></tr>
          <tr><td>Conveyance</td><td>1600.00</td></tr>
          <tr><td>Other Allowance</td><td>5,900.00</td></tr>
         <tr><td>Arrears</td><td>200.00</td></tr>
        </tbody>
      </table>
    </div>
    <div>
      <table>
        <thead><tr><th>Deductions</th><th>Amount (₹)</th></tr></thead>
        <tbody>
          <tr><td>Professional Tax</td><td>200.00</td></tr>
          <tr><td>PF</td><td>0.00</td></tr>
          <tr><td>ESIC</td><td>0.00</td></tr>
          <tr><td>TDS</td><td>0.00</td></tr>
           <tr><td>Food Allowance</td><td>0.00</td></tr>
           <tr><td>Advance Deduction</td><td>0.00</td></tr>
           <tr><td>Other Deduction</td><td>0.00</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="totals">
    <div>Total Earnings: ₹20,200.00</div>
    <div>Total Deductions: ₹200.00</div>
  </div>

  <div class="totals" style="justify-content:flex-end;">
    <div>Net Pay: ₹20,000.00</div>
  </div>

  <div class="amount-words">RUPEES: TWENTY THOUSAND ONLY</div>

  <table class="payment-details">
    <caption>Payment Details</caption>
    <thead>
      <tr>
        <th>Mode of Payment</th>
        <th>Disbursement Date</th>
        <th>Employee Bank</th>
        <th>Account No</th>
        <th>Amount (₹)</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>BANK TRANSFER</td>
        <td>30/06/2025</td>
        <td>UCO BANK</td>
        <td>1234556789</td>
        <td>20,000.00</td>
      </tr>
    </tbody>
  </table>

  <footer>** This is a system-generated payslip. No signature required. **</footer>

</div>

</body>
</html>
