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
        
        <h2>Insert a Pokemon:</h2>

        <form method="POST" action="insertValues.php">
            <input type="hidden" id="insertValue" name="insertValue">
            

            <label for="pNum">Pokedex Number:</label>
            <input type="number" id="pNum" name="pNum" required><br>

            <label for="name">Pokemon Name:</label>
            <!-- <input type="text" id="name" name="name" required><br> -->
            <input type="text" id="name" name="name" minlength="3" maxlength="30" 
            pattern="[A-Za-z]*" title="No special characters or numbers" required><br>

            <label for="type1">Type 1:</label>
            <!-- <input type="text" id="type1" name="type1" required><br>    CHANGE TO DROPDOWN -->
            <select name="type1" id="type1" required>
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

            <label for="type2">Type 2:</label>
            <!-- <input type="text" id="type2" name="type2"><br> CHANGE TO DROPDOWN -->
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

            <label for="captured">Captured:</label>
            <input type="radio" id="captured_yes" name="captured" value="Yes" required checked>
            <label for="captured_yes">Yes</label>
            <input type="radio" id="captured_no" name="captured" value="No">
            <label for="captured_no">No</label><br>

            <label for="currEvolution">Current Evolution:</label>
            <!-- <input type="number" id="currEvolution" name="currEvolution" required><br> ADD CHECK -->
            <select name="currEvolution" id="currEvolution" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>
            <br>

            <label for="numEvolutions">Number of Evolutions:</label>
            <!-- <input type="number" id="numEvolutions" name="numEvolutions" required><br> ADD CHECK -->
            <select name="numEvolutions" id="numEvolutions" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>
            <br>

            <label for="characteristic">Characteristic:</label>
            <!-- <input type="text" id="characteristic" name="characteristic" required><br> CHANGE TO DROPDOWN -->
            <select name="characteristic" id="characteristic" required>
                <option value="Loves to eat">Loves to eat</option>
                <option value="Proud of its power">Proud of its power</option>
                <option value="Sturdy body">Sturdy body</option>
                <option value="Highly curious">Highly curious</option>
                <option value="Strong willed">Strong willed</option>
                <option value="Likes to run">Likes to run</option>
            </select>
            <br>

            <label for="trainerid">Trainer ID:</label>
            <input type="number" id="trainerid" name="trainerid" min="1"><br>

            <input type="submit" value="Submit">

        <hr> 
    </form>
    
    <form method="POST" action="insertValues.php">
        <h2>Insert a Variant Pokemon:</h2>
        <input type="hidden" id="insertValue" name="insertValue">

        <label for="existingPokedexNum">Select a Pokedex Number:</label>
        <select name="existingPokedexNum" id="existingPokedexNum">
            <?php
            // Retrieve existing pokedex numbers from the Pokemon_Trains_R1 table
            // and populate the dropdown list
            connectToDB();
            $statement = oci_parse($db_conn, "SELECT pokedexNum FROM Pokemon_Trains_R1");
            oci_execute($statement);
            while ($row = oci_fetch_array($statement, OCI_ASSOC)) {
                echo "<option value='" . $row["POKEDEXNUM"] . "'>" . $row["POKEDEXNUM"] . "</option>";
            }
            ?>
        </select><br>

        <label for="vName">Variant Name:</label>
        <!-- <input type="text" id="vName" name="vName" required><br> -->
        <select name="vName" id="vName" required>
            <option value="Mega">Mega</option>
            <option value="Alolan">Alolan</option>
            <option value="Galarian">Galarian</option>
        </select>
        <br>

        <label for="vtype1">Type 1:</label>
        <!-- <input type="text" id="vtype1" name="vtype1" required><br> -->
        <select name="vtype1" id="vtype1" required>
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

        <label for="vtype2">Type 2:</label>
        <!-- <input type="text" id="vtype2" name="vtype2"><br> -->
        <select name="vtype2" id="vtype2">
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

        <label for="vcaptured">Captured:</label>
        <input type="radio" id="vcaptured_yes" name="vcaptured" value="Yes" required checked>
        <label for="vcaptured_yes">Yes</label>
        <input type="radio" id="vcaptured_no" name="vcaptured" value="No">
        <label for="vcaptured_no">No</label><br>

        <label for="vcharacteristic">Characteristic:</label>
        <!-- <input type="text" id="vcharacteristic" name="vcharacteristic" required><br> -->
        <select name="vcharacteristic" id="vcharacteristic" required>
            <option value="Loves to eat">Loves to eat</option>
            <option value="Proud of its power">Proud of its power</option>
            <option value="Sturdy body">Sturdy body</option>
            <option value="Highly curious">Highly curious</option>
            <option value="Strong willed">Strong willed</option>
            <option value="Likes to run">Likes to run</option>
        </select>
        <br>

        <input type="submit" value="Submit">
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

            function checkUniqueName($name) {
                $result = executePlainSQL("SELECT pName FROM Pokemon_Trains_R1");
        
                while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                    if ($row["PNAME"] == $name) {
                        return "false";
                    }
                }
                return "true";
            }

            function checkUniqueNum($num) {
                $result = executePlainSQL("SELECT pokedexNum FROM Pokemon_Trains_R1");
        
                while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                    if ($row["POKEDEXNUM"] == $num) {
                        return "false";
                    }
                }
                return "true";
            }

            function checkTrainer($id) {
                $result = executePlainSQL("SELECT trainerID FROM Trainer_Belongs_Originates_R1");
        
                while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                    if ($row["TRAINERID"] == $id) {
                        return "true";
                    }
                }
                return "false";
            }

            function checkUniqueVariant($pokedexNum, $vName) {
                $result = executePlainSQL("SELECT pokedexNum, vName FROM Variant_Pokemon_R1");
        
                while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                    if (($row["POKEDEXNUM"] == $pokedexNum) && ($row["VNAME"] == $vName)) {
                        return "false";
                    }
                }
                return "true";
            }

            function handleInsertPokemon()
        {
            if (connectToDB()) {
                $pokedexNum = $_POST['pNum'];
                $pName = $_POST['name'];
                $pType1 = $_POST['type1'];
                $pType2 = $_POST['type2'] ?? null; // Use null if type2 is not set
                $captured = $_POST['captured'];
                $numCurrentEvolution = $_POST['currEvolution'];
                $numOfEvolutions = $_POST['numEvolutions'];
                $characteristic = $_POST['characteristic'];
                $trainerID = $_POST['trainerid'];
                $trainerID = ($trainerID ? $trainerID : "NULL");

                // Construct the SQL INSERT statement
                if ($pokedexNum <= 0) {
                    echo "<script>alert('Please make sure the Pokedex Number is > 0')</script>"; 
                } else if (checkUniqueNum($pokedexNum) == "false") {
                    echo "<script>alert('Pokedex number already taken')</script>"; 
                } else if (checkUniqueName($pName) == "false") {
                    echo "<script>alert('Pokemon name already taken')</script>";
                } else if ($pType1 == $pType2) {
                    echo "<script>alert('Make sure Type 1 and 2 are different')</script>";
                } else if ($numCurrentEvolution > $numOfEvolutions) {
                    echo "<script>alert('The Curent Evolution must <= the Number of Evolutions')</script>";
                } else if ((checkTrainer($trainerID) == "false") && ($trainerID != "NULL")) {
                    echo "<script>alert('A Trainer with the given ID does not exist')</script>";
                } else {
                    $sql = "INSERT INTO Pokemon_Trains_R1 (pokedexNum, pName, pType1, pType2, captured, numCurrentEvolution, numOfEvolutions, characteristic, trainerID) ";
                    $sql .= "VALUES ($pokedexNum, '$pName', '$pType1', ";
                    $sql .= (($pType2 == 'None') ? "NULL" : "'$pType2'"); // Handle type2 value
                    $sql .= ", '$captured', $numCurrentEvolution, $numOfEvolutions, '$characteristic', " . $trainerID . ")";
                    executePlainSQL($sql);
                    executePlainSQL("commit");
                    echo "<meta http-equiv='refresh' content='0'> "; // https://www.quora.com/How-can-one-make-a-PHP-site-refresh-after-submitting-data-from-a-form-to-MySQL
                    echo "<script>alert('Pokemon Inserted')</script>"; 
                }
            }
            disconnectFromDB();
        }

        function handleInsertVariantPokemon()
        {
            if (connectToDB()) {
                $pokedexNum = $_POST['existingPokedexNum'];
                $vName = $_POST['vName'];
                $vType1 = $_POST ['vtype1'];
                $vType2 = $_POST ['vtype2'] ?? null;
                $captured = $_POST ['vcaptured'];
                $characteristic = $_POST ['vcharacteristic'];

                if ($vType1 == $vType2) {
                    echo "<script>alert('Make sure Type 1 and 2 are different')</script>";
                } else if (checkUniqueVariant($pokedexNum, $vName) == "false") {
                    echo "<script>alert('This variant already exists')</script>";
                } else {
                    $sql = "INSERT INTO Variant_Pokemon_R1 (pokedexNum, vName, vType1, vType2, captured, characteristic) ";
                    $sql .= "VALUES ($pokedexNum, '$vName', '$vType1', ";
                    $sql .= (($vType2 == 'None') ? "NULL" : "'$vType2'");
                    $sql .= ", '$captured', '$characteristic')";
                    executePlainSQL($sql);
                    executePlainSQL("commit");
                    echo "<script>alert('Variant Pokemon Inserted')</script>"; 
                }
                
            }
            disconnectFromDB();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['insertValue'])) {
            if (isset($_POST['pNum']) && isset($_POST['name']) && isset($_POST['type1']) && isset($_POST['captured'])) {
                handleInsertPokemon();
            }
            if (isset($_POST['existingPokedexNum']) && isset($_POST['vName'])) {
                handleInsertVariantPokemon();
            }
        }
        
        //function handleInsertTrainer() 
        //{
        //    if (connectToDB()) {
         //   }
        //}

       // if (isset($_POST['insertPokemon'])) {
      //      handleInsertPokemon();
       // } else if (isset($_POST['insertVariant'])) {
        //    handleInsertVariantPokemon();
        //}

?>