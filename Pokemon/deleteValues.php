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

        <h2>Delete a Pokemon:</h2>
        <form method="POST" action="deleteValues.php">
            <label for="pokedexNum">Select Pokemon to delete:</label>
            <select name="pokedexNum" id="pokedexNum">
                <?php
                // Populate the dropdown with pName values from Pokemon_Trains_R1 table
                connectToDB();
                $statement = oci_parse($db_conn, "SELECT pokedexNum, pName FROM Pokemon_Trains_R1");
                oci_execute($statement);
                while ($row = oci_fetch_array($statement, OCI_ASSOC)) {
                    echo "<option value='" . $row["POKEDEXNUM"] . "'>" . $row["PNAME"] . "</option>";
                }
                ?>
            </select><br>
            <input type="submit" name="deletePokemon" value="Delete">

        <hr>
        
        <h2>Delete a Variant Pokemon:</h2>
        <label for="pokemon">Select Variant Pokemon:</label>
            <select name="pokemon" id="pokemon">
                <?php
                connectToDB();
                $statement = oci_parse($db_conn, "SELECT v.pokedexNum, v.vName, p.pName
                                                  FROM Variant_Pokemon_R1 v, Pokemon_Trains_R1 p
                                                  WHERE v.pokedexNum = p.pokedexNum");
                oci_execute($statement);
                while ($row = oci_fetch_array($statement, OCI_ASSOC)) {
                    echo "<option value='" . $row["POKEDEXNUM"] . "," . $row["VNAME"] ."'>" . $row["VNAME"] . " " . $row["PNAME"] . "</option>"; 
                }
                ?>
            </select><br>
            <input type="submit" name="deleteVariantPokemon" value="Delete">
        
        </form>
        </body>
</html>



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
                    echo "<script>alert('Error on command')</script>";
                }
    
                $r = oci_execute($statement, OCI_DEFAULT);
                if (!$r) {
                    echo "<br>Cannot execute the following command: " . $cmdstr . "<br>";
                    $e = oci_error($statement); // For oci_execute errors pass the statementhandle
                    echo htmlentities($e['message']);
                    $success = False;
                    echo "<script>alert('Error on update')</script>"; 
                }
    
                return $statement;
            }

            function handleFormSubmissions() {
                if (isset($_POST['deletePokemon'])) {
                    handleDeletePokemon();
                } elseif (isset($_POST['deleteVariantPokemon'])) {
                    handleDeleteVariantPokemon();
                }
            }

            function handleDeletePokemon()
        {
            if (connectToDB()) {
               
                $pokedexNum = $_POST['pokedexNum'];

                executePlainSQL("DELETE FROM Pokemon_Trains_R1 WHERE pokedexNum = $pokedexNum");
                executePlainSQL("commit");
                echo "<meta http-equiv='refresh' content='0'> "; // https://www.quora.com/How-can-one-make-a-PHP-site-refresh-after-submitting-data-from-a-form-to-MySQL
                echo "<script>alert('Pokemon deleted successfully.')</script>";
            } else {
                echo "<script>alert('Failed to connect to the database.')</script>";
            }

            disconnectFromDB();
        }

        function handleDeleteVariantPokemon()
        {
            if (connectToDB()) {
               
                $pokemon = explode(",", $_POST['pokemon']);
                $pokemonNum = $pokemon[0];
                $variantName = $pokemon[1];

                executePlainSQL("DELETE FROM Variant_Pokemon_R1 WHERE pokedexNum = $pokemonNum AND vName = '$variantName'");
                executePlainSQL("commit");
                echo "<meta http-equiv='refresh' content='0'> "; // https://www.quora.com/How-can-one-make-a-PHP-site-refresh-after-submitting-data-from-a-form-to-MySQL
                echo "<script>alert('Variant Pokemon deleted successfully.')</script>";
            } else {
                echo "<script>alert('Failed to connect to the database.')</script>";
            }

            disconnectFromDB();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            handleFormSubmissions();
        }


?>