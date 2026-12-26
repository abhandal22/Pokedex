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
    <body>
        <a href="home.php">Back</a>
        <form method="POST" action="joinPokemon.php">
            <input type="hidden" id="findFactionPokemon" name="findFactionPokemon">
            <h2>Select the Faction whose Pokemon you would like to see</h2>
            <label for="faction">Faction:</label>
            <select name="faction" id="faction">
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT f1.fName 
                                                FROM Faction_R1 f1
                                                WHERE f1.leader NOT IN (SELECT f2.leader
                                                                        FROM Faction_R2 f2
                                                                        WHERE f2.pokemonOnly = 1)");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value=\"" . $row["FNAME"] . "\">" . $row["FNAME"] . "</option>"; 
                }
			?>
            </select>
            <br>

            <input type="submit" value="Find" name="findPokemon"></p>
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

            function handleFindFactionPokemon()
            {
                if (connectToDB()) {
                    if (array_key_exists('findFactionPokemon', $_POST)) {
                        global $db_conn;
    
                        $fName = $_POST['faction'];
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT p.pokedexNum, p.pName
                                                   FROM Pokemon_Trains_R1 p, Trainer_Belongs_Originates_R1 t
                                                   WHERE p.trainerID = t.trainerID AND t.fName = '" . $fName . "'");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Pokedex #</th><th>Pokemon Name</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["POKEDEXNUM"] . "</td><td>" . $row["PNAME"] . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            if (isset($_POST['findPokemon'])) {
                handleFindFactionPokemon();
            }
        ?>
    </body>
</html>