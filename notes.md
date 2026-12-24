# Lab 9 notes
 
## Task 1: arrays
1. What does unset() leave behind in the keys of an indexed array? 
The unset() only removes the value from the array, keeping the index same as before , i.e., 0 and 2
2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list?
The array_filter() function prints 2, 3, 4 because they are the original keys. To print the fresh list, use array_value() function.
3. What is the PHP equivalent of JavaScript's map, filter and reduce?
In PHP, we use array_map(), array_filter(), and array_reduce(). 
4. What does usort need as its second argument, and what does <=> return?
The usort() function needs comparison operator (<=>) as its second argument. The <=> compares two values.
5. Why is an array of records the same shape as JSON?
The array of records has the same structure as JSON objects. It uses multiple associative arrays.
