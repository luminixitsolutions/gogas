<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Vendor Ledger Report</title>
<style>
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: #f8f9fa;
  margin: 0;
  padding: 20px;
}

.container {
  max-width: 1000px;
  margin: 0 auto;
  background: white;
  border-radius: 10px;
  padding: 25px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.header {
  text-align: center;
  border-bottom: 2px solid #007bff;
  margin-bottom: 20px;
}

.header h2 {
  margin: 0;
  color: #007bff;
}

.header p {
  margin: 3px 0;
  color: #555;
}

.table-container {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

thead {
  background-color: #007bff;
  color: #fff;
}

th, td {
  padding: 10px 12px;
  border: 1px solid #ddd;
  text-align: left;
}

tr:nth-child(even) {
  background-color: #f2f2f2;
}

tfoot td {
  font-weight: bold;
  background-color: #e9ecef;
}

.credit {
  color: green;
  font-weight: 600;
}

.debit {
  color: red;
  font-weight: 600;
}
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <h2>MAHA LAXMI TRADING CO.</h2>
    <p>Vendor Ledger Report</p>
    <p><strong>Period:</strong> 01-Sep-2025 to 30-Sep-2025</p>
  </div>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Particulars</th>
          <th>Voucher Type</th>
          <th>Voucher No.</th>
          <th>Debit (₹)</th>
          <th>Credit (₹)</th>
          <th>Balance (₹)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>01-Sep-2025</td>
          <td>Opening Balance</td>
          <td>—</td>
          <td>—</td>
          <td class="debit">51,720.00</td>
          <td>—</td>
          <td>51,720.00</td>
        </tr>
        <tr>
          <td>03-Sep-2025</td>
          <td>UCO BANK A/C NO. - 00220210004722</td>
          <td>Payment</td>
          <td>6695</td>
          <td>—</td>
          <td class="credit">1,21,275.00</td>
          <td>1,72,995.00</td>
        </tr>
        <tr>
          <td>13-Sep-2025</td>
          <td>Grocery Purchase</td>
          <td>Purchase</td>
          <td>7116</td>
          <td>—</td>
          <td class="credit">63,730.00</td>
          <td>2,36,725.00</td>
        </tr>
        <tr>
          <td>13-Sep-2025</td>
          <td>UCO BANK A/C NO. - 00220210004722</td>
          <td>Payment</td>
          <td>7081</td>
          <td class="debit">74,563.00</td>
          <td>—</td>
          <td>1,85,005.00</td>
        </tr>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="4" style="text-align:right;">Total:</td>
          <td class="debit">1,26,283.00</td>
          <td class="credit">1,85,005.00</td>
          <td>—</td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
</body>
</html>
