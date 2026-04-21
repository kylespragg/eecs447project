
### 5 Dynamic Queries

1. The Search Query (index.php)

Takes whatever the user types into the search box and filters the Drinks table.

    Location: index.php

    The Query: SELECT * FROM Drinks WHERE Name LIKE ?

    Variable: $searchTerm (from user input)

2. The User Authentication Query (login.php)

When a user logs in, the query dynamically looks up only the record that matches the username they provided.

    Location: login.php

    The Query: SELECT UserID, Password FROM Users WHERE Username = ?

    Variable: $username (from the login form)

3. The Registration Query (signup.php)

This query is dynamic because it takes multiple user inputs—username, hashed password, and date of birth—to create a new record.

    Location: signup.php

    The Query: INSERT INTO Users (Username, Password, DateOfBirth) VALUES (?, ?, ?)

    Variables: $username, $hashed_password, $dob

4. The Smart Cart Update/Insert (add_to_cart.php)


    Location: add_to_cart.php

    The Query: UPDATE ShoppingCart SET Quantity = ? WHERE CartID = ?

    Variables: $new_quantity, $row['CartID']

6. The Cart Display JOIN (cart.php)

This is one of the two required JOIN queries. It is dynamic because it only fetches items belonging to the specific user currently logged into the session.

    Location: cart.php

    The Query: SELECT ... FROM ShoppingCart JOIN Drinks ON ... WHERE ShoppingCart.UserID = ?

    Variable: $_SESSION['user_id']
