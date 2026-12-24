# Lab 9 notes
 
## Task 1: arrays

1. What does unset() leave behind in the keys of an indexed array? 
The unset() only removes the value from the array, keeping the index same as before , i.e., 0 and 2.

2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list?
The array_filter() prints 2, 3, 4 because they are the original keys. To print the fresh list, use array_value().

3. What is the PHP equivalent of JavaScript's map, filter and reduce?
In PHP, we use array_map(), array_filter(), and array_reduce(). 

4. What does usort need as its second argument, and what does <=> return?
The usort() needs comparison operator (<=>) as its second argument. The <=> compares two values.

5. Why is an array of records the same shape as JSON?
The array of records has the same structure as JSON objects. It uses multiple associative arrays.

## Task 2: storage

1. What does LOCK_EX do and why does a web application need it?
LOCK_EX locks the file while PHP is writing data into it. It prevents two users from writing to the file at the same time. It helps protect data from being lost or overwritten.

2. What does loadEvents return when the file is damaged? Why not let the error show?
When the JSON file is damaged, loadEvents() returns an empty array. We do not show the error because it can crash the application. Returning an empty array allows the application to continue working.

3. Why is the data folder blocked with .htaccess?
The data folder is blocked to stop users from directly accessing the JSON file. It helps protect the event data from unauthorized access.

4. What did the test page print for each row?
The storage test page printed the following results:
- Events before: 6
- Next ID: 7
- Saved with a temporary event: yes
- Events while the temporary one exists: 7
- findEvent(7) found it: yes
- Restored the original list: yes
- Events after restoring: 6

5. What would happen to the data if two visitors saved at the same instant without a lock?
Both visitors could write to the file at the same time. One visitor's data might overwrite the other visitor's data. This could cause data loss. LOCK_EX helps prevent this problem.

## Task 3: List

| Address | Events shown |
| `category=Workshop` | 2 |
| `when=upcoming` | 4 |
| `when=past` | 2 |
| `q=lab` | 3 |
| `category=Talk&when=past` | 0 |

1. What does `use ($category, $when, $q, $today)` do in the filter function?
It allows the anonymous function to access these four variables from outside the function. The function uses them to check and filter the events.

2. Why is the date compared as a string ("2027-01-12" < "2027-02-01") and why does this work?
Dates are written in `YYYY-MM-DD` format. This format puts the year first, then the month and day. Therefore, PHP can compare dates as strings in the correct order.

3. Why are the flash messages looked up in an array instead of printed?
Flash messages are stored in a whitelist array. This allows only approved messages to be displayed. It also prevents users from inserting harmful HTML or JavaScript code.

4. Which array functions calculate the statistics?**
- `array_filter()` filters the upcoming events.
- `array_column()` gets the seats and categories from the events.
- `array_sum()` calculates the total number of seats.
- `array_count_values()` counts the events in each category.
- `count()` calculates the total number of events, upcoming events and categories.

## Task 4: Add

1. What is Post-Redirect-Get and which problem does it solve?
Post-Redirect-Get is a method in which the form is submitted using POST, then PHP redirects the user to another page using GET. It prevents the form from being submitted again when the user refreshes the page.

2. Which function validated the seats? What does it return for "ten"?
The `filter_var()` function with `FILTER_VALIDATE_INT` validates the seats. For "ten", it returns `false` because "ten" is not a valid integer.

3. How is the date validated (two checks)?
First, `DateTimeImmutable::createFromFormat()` checks the date format. Second, the date is formatted again and compared with the original value. Both checks help make sure the date is valid and follows the correct format.

4. What was the message when I changed the category value in DevTools?
The form showed an error message saying that the category was invalid or not allowed. The server checks the category against the allowed categories, so changing it to "Hacking" is rejected.

5. Where should text be escaped: when it is saved or when it is printed? Why?
Text should be escaped when it is printed, not when it is saved. This keeps the original data unchanged and prevents harmful HTML or JavaScript from running in the browser.

## Task 5: Delete and Export

### 1. Status Code Table

| Address | Status Code | What the Page Shows |
| `events.php` | 200 | The events list page opens normally. |
| `delete.php` (typed in the address bar) | 405 | A message says: "405 Method Not Allowed: use the Delete button on the events page." |
| `nonexistent.php` | 404 | The page is not found. |
| `data/events.json` | 403 | Access is forbidden because direct access to the data folder is blocked. |
| `export.php` | 200 | The browser downloads the events CSV file. |

### 2. Questions

1. Why must delete use POST?
Delete must use POST because it changes or removes data. A GET link can be opened automatically by browsers, crawlers, or malicious websites. POST makes accidental deletion less likely.

2. What do the two headers in export.php do?
- `Content-Type: text/csv; charset=utf-8` tells the browser that the response contains a CSV file.
- `Content-Disposition: attachment` tells the browser to download the file instead of displaying it as a normal webpage. It also provides the filename.

3. Why does delete.php use basename() before unlink()?
`basename()` removes directory paths and keeps only the filename. It helps prevent path manipulation, so the script cannot be tricked into deleting files outside the uploads folder.

4. What does fputcsv do for a value that contains a comma?
`fputcsv()` automatically handles commas and quotation marks. It places the value in the correct CSV format, so Excel reads it as one cell instead of separate columns.

## Task 6: upload

| Test | Result |
| Normal PNG | Upload successful. The event is saved, and its poster thumbnail appears in the events list. The uploaded image has a random filename. |
| File over 1 MB | Upload rejected. The message "The poster must be smaller than 1 MB." appears, and no event is saved. |
| fake.jpg (really text) | Upload rejected. The message "The poster must be a real JPG, PNG or WEBP image." appears because the file is not a real image. |
| shell.png (really PHP) | Upload rejected. The file is not a valid JPG, PNG or WEBP image. |

### Questions

**1. Why is the real type checked with finfo and not with the file name or the browser's type?
`finfo` checks the actual content of the uploaded file. The file name and browser type can be changed or faked. Therefore, checking the real type is more secure.

2. Why does the file get a random name?
A random name prevents filename conflicts and stops users from overwriting existing files. It also avoids trusting the original filename provided by the visitor.

3. What does .htaccess in uploads protect against?
The `.htaccess` file prevents PHP and other scripts from running inside the uploads folder. It also disables directory listing. This protects the website from dangerous uploaded files.

4. Which PHP settings limit upload size?
The two main PHP settings are:
- `upload_max_filesize`: Sets the maximum size of one uploaded file.
- `post_max_size`: Sets the maximum size of the complete POST request.
Both settings are configured in `php.ini`.

## Task 7: attack table

| # | What I did | What happened | Code that stopped it |
| 1 | Added an event with title `<img src=x onerror=alert(1)>`. | The title appeared as normal text. No alert appeared. | `e()` escapes HTML special characters before displaying user input. |
| 2 | Opened `events.php?q=<script>alert(1)</script>`. | The search text appeared as normal text in the search box. No script was executed. | `e()` escapes the search value before displaying it. |
| 3 | Opened `delete.php` directly in the address bar. | The server returned 405 Method Not Allowed. No event was deleted. | The `REQUEST_METHOD` check allows only POST requests. |
| 4 | Submitted the delete form with `id=abc`. | The application redirected with a "does not exist" message. No event was deleted. | `filter_var()` validates the ID as an integer, and `findEvent()` checks whether the event exists. |
| 5 | Uploaded an image larger than 1 MB. | The size error message appeared. No event was saved. | The file size check rejects files larger than 1 MB. |
| 6 | Uploaded a text file renamed to `.png`. | The image validation error appeared. The file was rejected. | `finfo()` and `getimagesize()` check the real file type and image content. |
| 7 | Opened `data/events.json` and `uploads/` in the browser. | Direct access to the data file was forbidden (403), and directory listing was refused. | `.htaccess` blocks direct access to the data folder and disables directory listing in the uploads folder. |
| 8 | Opened `api/events.php?id=1%20OR%201=1`. | The API returned a **404 JSON error** because the ID was invalid. | `filter_var()` with `FILTER_VALIDATE_INT` validates the ID before searching for an event. |

### Something I would still improve
I would add CSRF tokens to forms to prevent unauthorized requests, add a login system to protect admin pages, and use a real database instead of JSON files for better data management and security.