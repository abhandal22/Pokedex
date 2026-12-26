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
               <title>Search Pokémon</title>
           </head>
           <body>
                <a href="home.php">Back</a>

            <?php
               global $db_conn;
               $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

              if (!$db_conn) {
               exit;
                }

               function getType1($db_conn) {
               $statement = oci_parse($db_conn, "SELECT DISTINCT pType1 FROM Pokemon_Trains_R1");
               oci_execute($statement);
               $types = [];
               while ($row = oci_fetch_array($statement, OCI_ASSOC)) {
                array_push($types, $row['PTYPE1']);  }
                      return $types;
                        }

               function getType2($db_conn) {
                                               $statement = oci_parse($db_conn, "SELECT DISTINCT pType2
                                               FROM Pokemon_Trains_R1
                                               where pType2 IS NOT NULL");
                                               oci_execute($statement);
                                               $types = [];
                                               while ($row = oci_fetch_array($statement, OCI_ASSOC)) {
                                                array_push($types, $row['PTYPE2']);  }
                                                      return $types;
                                                        }

                $type1Options = getType1($db_conn);
                $type2Options = getType2($db_conn);


                              			?>

           <h2>Search for Pokémon</h2>
              <form method="POST">
                  <label for="pType1">Type 1:</label>
                  <select name="pType1" id="pType1">
<!--                    sanitization part -->
                      <?php foreach ($type1Options as $type): ?>
                          <option value="<?= htmlspecialchars($type); ?>">
                          <?= (isset($_POST['pType1']) && $_POST['pType1'] == $type) ? 'selected' : '' ?>>
                          <?= htmlspecialchars($type); ?></option>
                      <?php endforeach; ?>

                  </select>

               <label for="pType2">Type 2:</label>
               <select name="pType2" id="pType2">

                       <option value=""> <?= (!isset($_POST['pType2']) || $_POST['pType2'] == '') ? 'selected' : ''; ?>
                       Any</option> <!-- Assuming that the user can opt not to select a type2 -->
                       <option value="Monotype"> <?= (isset($_POST['pType2']) && $_POST['pType2'] == 'Monotype') ? 'selected' : ''; ?> Monotype</option> <!-- this is so user can choose a monotype pokemon-->
                       <?php foreach ($type2Options as $type): ?>
                           <option value="<?= htmlspecialchars($type); ?>">
                           <?= (isset($_POST['pType2']) && $_POST['pType2'] == $type) ? 'selected' : '' ?>>
                           <?= htmlspecialchars($type); ?></option>
                       <?php endforeach; ?>
                   </select>

               <label for="condition_operator">Condition Operator:</label>
               <select name="condition_operator" id="condition_operator">
                   <option value="AND">AND</option>
                   <option value="OR">OR</option>
               </select>
               <input type="submit" value="Search" name="findPokemon">
           </form>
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

                      function executePlainSQL($cmdstr)
                      { //takes a plain (no bound variables) SQL command and executes it
                          //echo "<br>running ".$cmdstr."<br>";
                          global $db_conn, $success;

                          $statement = oci_parse($db_conn, $cmdstr);
                          //There are a set of comments at the end of the file that describe some of the OCI specific functions and how they work

                          if (!$statement) {
                              echo "<br>Cannot parse the following command: " . $cmdstr . "<br>";
                              $e = OCI_Error($db_conn); // For oci_parse errors pass the connection handle
                              echo htmlentities($e['message']);
                              $success = False;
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

                      function handleFindPokemon()
                      {
                          if (connectToDB()) {
                              if (array_key_exists('findPokemon', $_POST)) {
                                  global $db_conn;

                                    $type1 = $_POST['pType1'] ?? '';
                                    $type2 = $_POST['pType2'] ?? '';
                                    $condition_operator = $_POST['condition_operator'] ?? 'AND';
                                    $query = "SELECT p.pokedexNum, p.pName
                                    FROM Pokemon_Trains_R1 p
                                    WHERE pType1 = '". $type1 . "'";

                                  if ($type2 !== '' && $type2 !== 'Any' && $type2 !== 'Monotype') {
                                      $query .= " " . strtoupper($condition_operator) . " pType2 = '" . $type2 . "'";
                                  }

                                  // If the user selects "Monotype"
                                  if ($type2 === 'Monotype') {
                                      $query .= " AND pType2 IS NULL"; // Filter for Pokémon with only one type
                                  }




                                  // you need the wrap the old name and new name values with single quotations
                                  $result = executePlainSQL($query);


                                  echo "<table>";
                                  echo "<tr><th>Pokedex #</th><th>Pokemon Name</th></tr>";

                                  while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                                      echo "<tr>
                                      <td>" . $row["POKEDEXNUM"] . "</td>
                                      <td>" . $row["PNAME"] . "</td>




                                      </tr>";
                                  }

                                  echo "</table>";
                             }

                              disconnectFromDB();
                          }
                      }

                      if (isset($_POST['findPokemon'])) {
                          handleFindPokemon();
                      }
                  ?>


           </body>
           </html>








