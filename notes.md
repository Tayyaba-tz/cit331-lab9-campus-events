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
