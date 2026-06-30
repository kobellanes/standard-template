<?php

// Defines a class named ConnectionDatabase.
// A class is like a blueprint for creating database connection objects.
class ConnectionDatabase
{
    // Private property that will store the PDO connection.
    // "private" means it can only be accessed inside this class.
    // ": PDO" means this variable must contain a PDO object.
    private PDO $conn;

    // Constructor
    // This method automatically runs every time you create:
    // $db = new ConnectionDatabase();
    //
    // Its purpose is to initialize the database connection
    // so it's ready to use immediately.
    public function __construct()
    {
        // Database server hostname.
        // localhost means the MySQL server is running on this computer.
        $host = "localhost";

        // Name of the database to connect to.
        $dbname = "standard_template";

        // Database username.
        $username = "root";

        // Database password.
        // Empty because local XAMPP/WAMP usually has no password by default.
        $password = "";

        // Create a new PDO object.
        // PDO is PHP's built-in class for connecting to databases.
        //
        // mysql:host=... tells PDO we're using MySQL.
        // dbname specifies which database.
        // charset=utf8mb4 supports all Unicode characters, including emojis.
        //
        // $this->conn means we're storing the connection inside
        // this object's $conn property.
        $this->conn = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        // Configure PDO to throw exceptions whenever an error occurs.
        //
        // ATTR_ERRMODE = tells PDO we're changing its error behavior.
        // ERRMODE_EXCEPTION = throw an Exception instead of silently failing.
        //
        // This makes debugging much easier.
        $this->conn->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
    }

    // Public method that returns the PDO connection.
    // ": PDO" means this method will return a PDO object.
    //
    // This lets other files safely use the connection without directly
    // accessing the private property.
    public function db(): PDO
    {
        // Return the stored PDO connection.
        return $this->conn;
    }
}