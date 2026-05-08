# Flutter + PHP Expense Module – File Upload Fix

## Why browser works but Flutter did not

1. **Browser (HTML form)**  
   The expense form uses `name="Photo[]"` and `name="Photo3[]"`. With multiple rows, the browser sends many file inputs under the same name. PHP receives **arrays**:  
   `$_FILES['Photo']['name'][0]`, `$_FILES['Photo']['name'][1]`, …

2. **Flutter (single request)**  
   When the app sends **one** file for “Photo” and one for “Photo3”, the field name is often sent as `Photo` or `Photo3` (no `[]`). In that case PHP treats it as a **single file**:  
   `$_FILES['Photo']['name']` is a **string** (filename), not an array.  
   The expense script was written to use `$_FILES['Photo']['name'][$i]`, which assumes an array. For a string, `$_FILES['Photo']['name'][0]` is the first character, so the file was never handled correctly.

3. **Fix on PHP**  
   In `ajax_expenses_mult_prod.php`, **normalization** was added: if `$_FILES['Photo']['name']` (or Photo2/Photo3/Photo4) is a string, it is converted to a one-element array so the rest of the code (which expects `$_FILES['Photo']['name'][0]`) works for both browser and Flutter.

---

## Correct Flutter multipart example

Use `http.MultipartRequest` and send **the same field names** the PHP script expects. For the expense module, PHP expects **array-style** names so that one or many files work: use **`Photo[]`** and **`Photo3[]`** (with brackets).

### 1. Add dependency

```yaml
dependencies:
  http: ^1.1.0
```

### 2. Example: submit expense with one image and one PDF

```dart
import 'dart:io';
import 'package:http/http.dart' as http;

Future<void> submitExpenseWithFiles({
  required String url,
  required File imageFile,
  File? pdfFile,
  required Map<String, String> formFields,
}) async {
  final uri = Uri.parse(url);
  final request = http.MultipartRequest('POST', uri);

  // 1. Add all text fields (same names as HTML form)
  request.fields['action'] = 'saveExpenses';
  request.fields['id'] = formFields['id'] ?? '';
  request.fields['Remark'] = formFields['Remark'] ?? '';
  request.fields['ExpDate'] = formFields['ExpDate'] ?? '';
  request.fields['Fr_Id'] = formFields['Fr_Id'] ?? '';
  request.fields['TotAmt'] = formFields['TotAmt'] ?? '';
  request.fields['SendToApproval'] = formFields['SendToApproval'] ?? 'Yes';
  request.fields['Locations'] = formFields['Locations'] ?? '0';
  request.fields['Claims'] = formFields['Claims'] ?? '0';
  request.fields['TempPrdId'] = formFields['TempPrdId'] ?? '';
  request.fields['TempPrdId2'] = formFields['TempPrdId2'] ?? '';

  // 2. Array fields (one row = index 0). Match PHP: Amount[], Narration[], etc.
  request.fields['Amount[0]'] = formFields['Amount'] ?? '';
  request.fields['PaymentMode[0]'] = formFields['PaymentMode'] ?? 'Cash';
  request.fields['ExpenseDate[0]'] = formFields['ExpenseDate'] ?? '';
  request.fields['Gst[0]'] = formFields['Gst'] ?? 'No';
  request.fields['VedPhone[0]'] = formFields['VedPhone'] ?? '';
  request.fields['Narration[0]'] = formFields['Narration'] ?? '';
  request.fields['ExpCatId[0]'] = formFields['ExpCatId'] ?? '';
  request.fields['srno[0]'] = formFields['srno'] ?? '1';
  request.fields['Product[0]'] = formFields['Product'] ?? '';
  request.fields['PdfLink[0]'] = formFields['PdfLink'] ?? '';
  request.fields['InvoiceNo[0]'] = formFields['InvoiceNo'] ?? '';
  request.fields['FrId[0]'] = formFields['Fr_Id'] ?? '';

  // 3. Photo (image) – use same field name as HTML: "Photo[]" so PHP gets array
  request.files.add(await http.MultipartFile.fromPath(
    'Photo[]',
    imageFile.path,
    filename: imageFile.path.split(Platform.pathSeparator).last,
  ));

  // 4. PDF – use "Photo3[]" to match PHP
  if (pdfFile != null && await pdfFile.exists()) {
    request.files.add(await http.MultipartFile.fromPath(
      'Photo3[]',
      pdfFile.path,
      filename: pdfFile.path.split(Platform.pathSeparator).last,
    ));
  }

  // Do not set Content-Type header – MultipartRequest sets it with boundary
  final streamedResponse = await request.send();
  final response = await http.Response.fromStream(streamedResponse);
  final body = response.body;

  if (response.statusCode == 200 && body.trim() == '1') {
    // success
  } else {
    // error: body may contain message
  }
}
```

### 3. Field names that must match PHP

- **Image (camera/receipt):** `Photo[]` (one file for first row).
- **PDF:** `Photo3[]`.

PHP now normalizes so that **either** a single file under `Photo` / `Photo3` **or** files under `Photo[]` / `Photo3[]` work. Using `Photo[]` and `Photo3[]` in Flutter is recommended so behaviour matches the browser form.

---

## Debugging

### 1. Debug from PHP (what the server receives)

- **Expense API with debug:**  
  POST to the same URL as the expense submit, with the same body (including files), and add **`debug=1`** in the URL or in POST body.  
  Example:  
  `https://yoursite.com/exeapp_dev_ios/ajax_files/ajax_expenses_mult_prod.php?debug=1`  
  Response is JSON with `POST_keys`, `FILES`, and `FILES_raw`.

- **Standalone debug script:**  
  POST to:  
  `https://yoursite.com/exeapp_dev_ios/ajax_files/expense_upload_debug.php?debug=1`  
  Response is JSON describing received POST and FILES (keys, types, sizes, etc.).

### 2. Flutter: log request

```dart
print('Fields: ${request.fields}');
print('Files: ${request.files.map((f) => f.field + ' -> ' + (f.filename ?? ''))}');
```

### 3. Checklist

- [ ] Using `http.MultipartRequest('POST', uri)`.
- [ ] Not setting `Content-Type` manually (let `MultipartRequest` set it with boundary).
- [ ] Sending image as `Photo[]` and PDF as `Photo3[]` (or at least `Photo` and `Photo3`; PHP normalizes single file to array).
- [ ] Adding the file with `MultipartFile.fromPath` (or `fromBytes`) so the file is actually in the body.
- [ ] All required form fields (action, id, Remark, ExpDate, Amount[], etc.) are in `request.fields` so the expense save logic can run.

---

## Summary

- **Cause:** Flutter sent one file per field, so PHP saw `$_FILES['Photo']['name']` as a string. The expense code expected `$_FILES['Photo']['name'][0]`, so the file was never processed.
- **Fix:** PHP normalizes single-file `Photo` / `Photo3` (and Photo2/Photo4) into a one-element array so the same loop works for browser and Flutter.
- **Flutter:** Use `MultipartRequest`, send image as `Photo[]` and PDF as `Photo3[]`, and do not override `Content-Type`.
