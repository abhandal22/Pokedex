<?php
// The preceding tag tells the web server to parse the following text as PHP
// rather than HTML (the default)

// The following 3 lines allow PHP errors to be displayed along with the page
// content. Delete or comment out this block when it's no longer needed.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set some parameters

// Database access configuration
$config["dbuser"] = "cwl";			// change "cwl" to your own CWL
$config["dbpassword"] = "";	// change to 'a' + your student number
$config["dbserver"] = "";
$db_conn = NULL;	// login credentials are used in connectToDB()

$success = true;	// keep track of errors so page redirects only if there are no errors

$show_debug_alert_messages = False; // show which methods are being triggered (see debugAlertMessage())

// The next tag tells the web server to stop parsing the text as PHP. Use the
// pair of tags wherever the content switches to PHP

?>

   <html>

           <head>
               <title>Explore Tables</title>
           </head>
           <body>
                <a href="home.php">Back</a>
                <?php

               function connectToDB()
               {
               global $db_conn;
               global $config;
               $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                                     if ($db_conn) {
                                         return true;
                                     } else {
                                         $e = OCI_Error(); // For oci_connect errors pass no handle
                                         echo htmlentities($e['message']);
                                         return false;
                                     }
                                 }

                                 function disconnectFromDB()
                                 {
                                     global $db_conn;
                                     oci_close($db_conn);
                                 }


                                     $r = oci_execute($statement, OCI_DEFAULT);
                                     if (!$r) {
                                         echo "<br>Cannot execute the following command: " . $cmdstr . "<br>";
                                         $e = oci_error($statement); // For oci_execute errors pass the statementhandle
                                         echo htmlentities($e['message']);
                                         $success = False;
                                     }

                                     return $statement;
                                 }



           function getTables() {
               global $db_conn;
               $query = "SELECT table_name FROM user_tables";
               $statement = oci_parse($db_conn, $query);
               oci_execute($statement);

               $tables = [];
               while ($row = oci_fetch_array($statement, OCI_ASSOC+OCI_RETURN_NULLS)) {
                   $tables[] = $row['TABLE_NAME'];
               }
               return $tables;
           }
            function getColumns($tableName) {
            global $db_conn;
            $query = "SELECT column_name FROM user_tab_columns WHERE table_name = '".strtoupper($tableName)."'";
            $statement = oci_parse($db_conn, $query);
            oci_execute($statement);

            $columns = [];
            while ($row = oci_fetch_array($statement, OCI_ASSOC+OCI_RETURN_NULLS)) {
            $columns[] = $row['COLUMN_NAME'];
              }
                          return $columns;
                      }

            function displayTableSelectionForm($tables) {
             echo "<form method='post'>";
             echo "<select name='selectedTable'>";
             foreach ($tables as $table) {
              echo "<option value='$table'>$table</option>";
              }
               echo "</select>";
               echo "<input type='submit' name='submitTable' value='Select Table'>";
               echo "</form>";
                                                 }

              function displayColumnSelectionForm($tableName) {
                       $columns = getColumns($tableName);
                        echo "<form method='post'>";
                        echo "<input type='hidden' name='tableName' value='$tableName'>";

                       foreach ($columns as $column) {
                       echo "<input type='checkbox' name='columns[]' value='$column'>$column<br>";
                                                              }
                       echo "<input type='submit' name='submitColumns' value='Show Results'>";
                       echo "</form>";


                                                          }



             function displaySelectedData($tableName, $columns) {
                 global $db_conn;
                 $columnList = implode(", ", $columns);
                 $query = "SELECT $columnList FROM " . strtoupper($tableName);
                 $statement = oci_parse($db_conn, $query);
                 oci_execute($statement);

                 echo "<table border='1'>";
                 echo "<tr>";
                 foreach ($columns as $column) {
                     echo "<th>$column</th>";
                 }
                 echo "</tr>";

                 while ($row = oci_fetch_array($statement, OCI_ASSOC+OCI_RETURN_NULLS)) {
                     echo "<tr>";
                     foreach ($columns as $column) {
                         echo "<td>".htmlspecialchars($row[$column])."</td>";
                     }
                     echo "</tr>";
                 }
                 echo "</table>";
             }

              if (connectToDB()) {
                  if (isset($_POST['submitTable']) && !isset($_POST['submitColumns'])) {
                      $selectedTable = $_POST['selectedTable'];
                      displayColumnSelectionForm($selectedTable);
                  } elseif (isset($_POST['submitColumns'])) {
                      $tableName = $_POST['tableName'];
                      $columns = $_POST['columns'] ?? [];

                      if (!empty($columns)) {
                          displaySelectedData($tableName, $columns);
                      }
                  } else {
                      $tables = getTables();
                      displayTableSelectionForm($tables);
                  }
                  }





           // Close your database connection here
           oci_close($db_conn);

           ?>




           </body>
   </html>