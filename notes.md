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

 
## Task 3: list

| Address | Events shown |
| category=Workshop | ... |
| when=upcoming | ... |
| when=past | ... |
| q=lab | ... |
| category=Talk&when=past | ... |
 
1. What does `use ($category, $when, $q, $today)` do in the filter function? ...
2. Why is the date compared as a string ("2027-01-12" < "2027-02-01") and why does this work? ...
3. Why are the flash messages looked up in an array instead of printed? ...
4. Which array functions calculate the statistics? ...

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
