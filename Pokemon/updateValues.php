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

        <form method="POST" action="updateValues.php">
            <input type="hidden" id="updatePokemonName" name="updatePokemonName">
            <h2>Update a Pokemon's name</h2>
            <label for="pokemon">Pokemon:</label>
            <select name="pokemon" id="pokemon">
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT pokedexNum, pName FROM Pokemon_Trains_R1");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value=\"" . $row["POKEDEXNUM"] . "\">" . $row["PNAME"] . "</option>"; 
                }
			?>
            </select>
            
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" minlength="3" maxlength="30" 
            pattern="[A-Za-z]*" title="No special characters or numbers" required>
            <br>

            <input type="submit" value="Update" name="updateName">
        </form>

        <form method="POST" action="updateValues.php">
            <input type="hidden" id="updatePokemonTrainer" name="updatePokemonTrainer">
            <h2>Update a Pokemon's trainer</h2>
            <label for="pokemon">Pokemon:</label>
            <select name="pokemon" id="pokemon">
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT pokedexNum, pName FROM Pokemon_Trains_R1");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value=\"" . $row["POKEDEXNUM"] . "\">" . $row["PNAME"] . "</option>"; 
                }
			?>
            </select>

            <label for="trainer">Trainer:</label>
            <select name="trainer" id="trainer">
                <option value="None">None</option>
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT trainerID, name FROM Trainer_Belongs_Originates_R1");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value=\"" . $row["TRAINERID"] . "\">" . $row["NAME"] . "</option>"; 
                }
			?>
            </select>
            <br>

            <input type="submit" value="Update" name="updateTrainer">
        </form>

        <form method="POST" action="updateValues.php">
            <input type="hidden" id="updatePokemonCharacteristic" name="updatePokemonCharacteristic">
            <h2>Update a Pokemon's characteristic</h2>
            <label for="pokemon">Pokemon:</label>
            <select name="pokemon" id="pokemon">
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT pokedexNum, pName FROM Pokemon_Trains_R1");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value=\"" . $row["POKEDEXNUM"] . "\">" . $row["PNAME"] . "</option>"; 
                }
			?>
            </select>

            <label for="characteristic">Characteristic:</label>
            <select name="characteristic" id="characteristic">
                <option value="Loves to eat">Loves to eat</option>
                <option value="Proud of its power">Proud of its power</option>
                <option value="Sturdy body">Sturdy body</option>
                <option value="Highly curious">Highly curious</option>
                <option value="Strong willed">Strong willed</option>
                <option value="Likes to run">Likes to run</option>
            </select>
            <br>

            <input type="submit" value="Update" name="updateCharacteristic">
        </form>

        <form method="POST" action="updateValues.php">
            <input type="hidden" id="updatePokemonEvolutions" name="updatePokemonEvolutions">
            <h2>Update the evolution information of a Pokemon</h2>
            <label for="pokemon">Pokemon:</label>
            <select name="pokemon" id="pokemon">
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT pokedexNum, pName FROM Pokemon_Trains_R1");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value=\"" . $row["POKEDEXNUM"] . "\">" . $row["PNAME"] . "</option>"; 
                }
			?>
            </select>

            <label for="current">Current Evolution:</label>
            <select name="current" id="current">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>

            <label for="max">Total Number Of Evolutions:</label>
            <select name="max" id="max">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>
            <br>

            <input type="submit" value="Update" name="updateEvolutions">
        </form>

        <form method="POST" action="updateValues.php">
            <input type="hidden" id="updatePokemonType" name="updatePokemonType">
            <h2>Update the type of a Pokemon</h2>
            <label for="pokemon">Pokemon:</label>
            <select name="pokemon" id="pokemon">
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT pokedexNum, pName FROM Pokemon_Trains_R1");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value=\"" . $row["POKEDEXNUM"] . "\">" . $row["PNAME"] . "</option>"; 
                }
			?>
            </select>

            <label for="type1">Type 1:</label>
            <select name="type1" id="type1">
                <option value="Fighting">Fighting</option>
                <option value="Bug">Bug</option>
                <option value="Ice">Ice</option>
                <option value="Ground">Ground</option>
                <option value="Poison">Poison</option>
                <option value="Fire">Fire</option>
                <option value="Psychic">Psychic</option>
                <option value="Water">Water</option>
                <option value="Electric">Electric</option>
                <option value="Dark">Dark</option>
                <option value="Grass">Grass</option>
                <option value="Steel">Steel</option>
                <option value="Dragon">Dragon</option>
                <option value="Flying">Flying</option>
                <option value="Normal">Normal</option>
            </select>

            <label for="type2">Type 2:</label>
            <select name="type2" id="type2">
                <option value="None">None</option>
                <option value="Fighting">Fighting</option>
                <option value="Bug">Bug</option>
                <option value="Ice">Ice</option>
                <option value="Ground">Ground</option>
                <option value="Poison">Poison</option>
                <option value="Fire">Fire</option>
                <option value="Psychic">Psychic</option>
                <option value="Water">Water</option>
                <option value="Electric">Electric</option>
                <option value="Dark">Dark</option>
                <option value="Grass">Grass</option>
                <option value="Steel">Steel</option>
                <option value="Dragon">Dragon</option>
                <option value="Flying">Flying</option>
                <option value="Normal">Normal</option>
            </select>
            <br>

            <input type="submit" value="Update" name="updateType">
        </form>

        <form method="POST" action="updateValues.php">
            <input type="hidden" id="updatePokemonCaptured" name="updatePokemonCaptured">
            <h2>Select the Pokemon whose captured status you would like to update</h2>
            <label for="pokemon">Pokemon:</label>
            <select name="pokemon" id="pokemon">
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT pokedexNum, pName FROM Pokemon_Trains_R1");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value=\"" . $row["POKEDEXNUM"] . "\">" . $row["PNAME"] . "</option>"; 
                }
			?>
            </select>
            <br>

            <input type="radio" id="yes" name="captured" value="Yes" checked>
            <label for="capturedYes">Yes, has been captured</label><br>
            <input type="radio" id="yes" name="captured" value="No">
            <label for="capturedNo">No, has not been captured</label><br>

            <input type="submit" value="Update" name="updateCaptured">
        </form>

        <hr>

        <form method="POST" action="updateValues.php">
            <input type="hidden" id="updateVariantCaptured" name="updateVariantCaptured">
            <h2>Select the Variant Pokemon whose captured status you would like to update</h2>
            <label for="pokemon">Variant Pokemon:</label>
            <select name="pokemon" id="pokemon">
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT p.pokedexNum, p.pName, v.vName 
                                                FROM Pokemon_Trains_R1 p, Variant_Pokemon_R1 v
                                                WHERE p.pokedexNum = v.pokedexNum");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value='" . $row["POKEDEXNUM"] . "," . $row["VNAME"] ."'>" . $row["VNAME"] . " " . $row["PNAME"] . "</option>"; 
                }
			?>
            </select>
            <br>

            <input type="radio" id="yes" name="captured" value="Yes" checked>
            <label for="capturedYes">Yes, has been captured</label><br>
            <input type="radio" id="yes" name="captured" value="No">
            <label for="capturedNo">No, has not been captured</label><br>

            <input type="submit" value="Update" name="updateVariant">
        </form>

        <hr>

        <form method="POST" action="updateValues.php">
            <input type="hidden" id="updateGymDefeated" name="updateGymDefeated">
            <h2>Select the Gym Leader whose defeated status you would like to update</h2>
            <label for="leader">Gym Leader:</label>
            <select name="leader" id="leader">
            <?php
			    global $db_conn;
                $db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

                if (!$db_conn) {
                    exit;
                }

                $statement = oci_parse($db_conn, "SELECT leaderID, name FROM Gym_Leader_Found_R1");
                if (!$statement) {
                    exit;
                }
                $result = oci_execute($statement, OCI_DEFAULT);
                if (!$result) {
                    exit;
                }
        
                while ($row = OCI_Fetch_Array($statement, OCI_ASSOC)) {
                    echo "<option value=\"" . $row["LEADERID"] . "\">" . $row["NAME"] . "</option>"; 
                }
			?>
            </select>
            <br>

            <input type="radio" id="yes" name="defeated" value="Yes" checked>
            <label for="defeatedYes">Yes, has been defeated</label><br>
            <input type="radio" id="yes" name="defeated" value="No">
            <label for="defeatedNo">No, has not been defeated</label><br>

            <input type="submit" value="Update" name="updateGym">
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

        function handleUpdatePokemonCaptured()
        {
            if (connectToDB()) {
                if (array_key_exists('updatePokemonCaptured', $_POST)) {
                    global $db_conn;

                    $pokemonNum = $_POST['pokemon'];
                    $captured = $_POST['captured'];

                    // you need the wrap the old name and new name values with single quotations
                    executePlainSQL("UPDATE Pokemon_Trains_R1 SET captured='" . $captured . "' WHERE pokedexNum=" . $pokemonNum);
                    oci_commit($db_conn);
               }

                disconnectFromDB();
            }
        }

        function handleUpdateVariantCaptured()
        {
            if (connectToDB()) {
                if (array_key_exists('updateVariantCaptured', $_POST)) {
                    global $db_conn;

                    $pokemon = explode(",",$_POST['pokemon']);
                    $pokemonNum = $pokemon[0];
                    $variantName = $pokemon[1];
                    $captured = $_POST['captured'];

                    // you need the wrap the old name and new name values with single quotations
                    executePlainSQL("UPDATE Variant_Pokemon_R1 SET captured='" . $captured . "' WHERE pokedexNum=" . $pokemonNum . " AND vName ='" . $variantName . "'");
                    oci_commit($db_conn);
               }

                disconnectFromDB();
            }
        }

        function handleUpdateGymDefeated()
        {
            if (connectToDB()) {
                if (array_key_exists('updateGymDefeated', $_POST)) {
                    global $db_conn;

                    $leaderID = $_POST['leader'];
                    $defeated = $_POST['defeated'];

                    // you need the wrap the old name and new name values with single quotations
                    executePlainSQL("UPDATE Gym_Leader_Found_R1 SET defeated='" . $defeated . "' WHERE leaderID=" . $leaderID);
                    oci_commit($db_conn);
               }

                disconnectFromDB();
            }
        }

        function handleUpdatePokemonType()
        {
            if (connectToDB()) {
                if (array_key_exists('updatePokemonType', $_POST)) {
                    global $db_conn;

                    $pokemonNum = $_POST['pokemon'];
                    $type1 = $_POST['type1'];
                    $type2 = $_POST['type2'];
                    if ($type2 == "None") {
                        $type2 = NULL;
                    }

                    // you need the wrap the old name and new name values with single quotations
                    if ($type1 == $type2) {
                        echo "<script>alert('A pokemon can\'t have the same type in both fields')</script>"; 
                    } else {
                        executePlainSQL("UPDATE Pokemon_Trains_R1 SET pType1 ='" . $type1 . "' WHERE pokedexNum=" . $pokemonNum);
                        executePlainSQL("UPDATE Pokemon_Trains_R1 SET pType2 ='" . $type2 . "' WHERE pokedexNum=" . $pokemonNum);
                        echo "<script>alert('Pokemon Type Updated')</script>"; 
                    }
                    oci_commit($db_conn);
               }

                disconnectFromDB();
            }
        }

        function handleUpdatePokemonEvolutions()
        {
            if (connectToDB()) {
                if (array_key_exists('updatePokemonEvolutions', $_POST)) {
                    global $db_conn;

                    $pokemonNum = $_POST['pokemon'];
                    $current = $_POST['current'];
                    $max = $_POST['max'];

                    // you need the wrap the old name and new name values with single quotations
                    if ((int) $current > (int) $max) {
                        echo "<script>alert('Current evolution must be less than or equal to the max evolution')</script>"; 
                    } else {
                        executePlainSQL("UPDATE Pokemon_Trains_R1 SET numCurrentEvolution ='" . $current . "' WHERE pokedexNum=" . $pokemonNum);
                        executePlainSQL("UPDATE Pokemon_Trains_R1 SET numOfEvolutions ='" . $max . "' WHERE pokedexNum=" . $pokemonNum);
                        echo "<script>alert('Pokemon Evolution Information Updated')</script>"; 
                    }
                    oci_commit($db_conn);
               }

                disconnectFromDB();
            }
        }

        function handleUpdatePokemonCharacteristic()
        {
            if (connectToDB()) {
                if (array_key_exists('updatePokemonCharacteristic', $_POST)) {
                    global $db_conn;

                    $pokemonNum = $_POST['pokemon'];
                    $characteristic = $_POST['characteristic'];

                    // you need the wrap the old name and new name values with single quotations
                    executePlainSQL("UPDATE Pokemon_Trains_R1 SET characteristic ='" . $characteristic . "' WHERE pokedexNum=" . $pokemonNum);
                    echo "<script>alert('Pokemon Characteristic Updated')</script>"; 
            
                    oci_commit($db_conn);
               }

                disconnectFromDB();
            }
        }

        function handleUpdatePokemonTrainer()
        {
            if (connectToDB()) {
                if (array_key_exists('updatePokemonTrainer', $_POST)) {
                    global $db_conn;

                    $pokemonNum = $_POST['pokemon'];
                    $trainer = $_POST['trainer'];
                    if ($trainer == "None") {
                        $trainer = NULL;
                    }

                    // you need the wrap the old name and new name values with single quotations
                    executePlainSQL("UPDATE Pokemon_Trains_R1 SET trainerID ='" . $trainer . "' WHERE pokedexNum=" . $pokemonNum);
                    echo "<script>alert('Pokemon Characteristic Updated')</script>"; 
            
                    oci_commit($db_conn);
               }

                disconnectFromDB();
            }
        }

        function checkUnique($name) {
            $result = executePlainSQL("SELECT pName FROM Pokemon_Trains_R1");
    
            while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                if ($row["PNAME"] == $name) {
                    return "false";
                }
            }
            return "true";
        }

        function handleUpdatePokemonName()
        {
            if (connectToDB()) {
                if (array_key_exists('updatePokemonName', $_POST)) {
                    global $db_conn;

                    $pokemonNum = $_POST['pokemon'];
                    $name = $_POST['name'];
                    if (checkUnique($name) == "true") {
                        // you need the wrap the old name and new name values with single quotations
                        executePlainSQL("UPDATE Pokemon_Trains_R1 SET pName ='" . $name . "' WHERE pokedexNum=" . $pokemonNum);
                        echo "<meta http-equiv='refresh' content='0'> "; // https://www.quora.com/How-can-one-make-a-PHP-site-refresh-after-submitting-data-from-a-form-to-MySQL
                        echo "<script>alert('Pokemon Name Updated')</script>"; 
                    } else {
                        echo "<script>alert('Another pokemon already has this name')</script>"; 
                    }
            
                    oci_commit($db_conn);
               }

                disconnectFromDB();
            }
        }

        if (isset($_POST['updateCaptured'])) {
            handleUpdatePokemonCaptured();
        } else if (isset($_POST['updateVariant'])) {
            handleUpdateVariantCaptured();
        } else if (isset($_POST['updateGym'])) {
            handleUpdateGymDefeated();
        } else if (isset($_POST['updateType'])) {
            handleUpdatePokemonType();
        } else if (isset($_POST['updateEvolutions'])) { 
            handleUpdatePokemonEvolutions();
        } else if (isset($_POST['updateCharacteristic'])) {
            handleUpdatePokemonCharacteristic();
        } else if (isset($_POST['updateTrainer'])) { 
            handleUpdatePokemonTrainer();
        } else if (isset($_POST['updateName'])) { 
            handleUpdatePokemonName();
        }
        ?>
    </body>
</html>

<?php
?>
