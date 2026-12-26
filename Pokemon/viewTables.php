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

        <h3>View all Pokemon</h3>
        <form method="GET" action="viewTables.php">
            <input type="hidden" id="viewPokemonTrainsR1" name="viewPokemonTrainsR1">
            <input type="submit" value="View" name="viewPokemonR1"></p>
        </form>

        <h3>View all Variant Pokemon</h3>
        <form method="GET" action="viewTables.php">
            <input type="hidden" id="viewVariantPokemonR1" name="viewVariantPokemonR1">
            <input type="submit" value="View" name="viewVariantR1"></p>
        </form>

        <h3>View all Factions</h3>
        <form method="GET" action="viewTables.php">
            <input type="hidden" id="viewFactionsR1" name="viewFactionsR1">
            <input type="submit" value="View" name="viewFactionsR1"></p>
        </form>

        <h3>View all Trainers</h3>
        <form method="GET" action="viewTables.php">
            <input type="hidden" id="viewTrainersR1" name="viewTrainersR1">
            <input type="submit" value="View" name="viewTrainersR1"></p>
        </form>

        <h3>View all Mythic Pokemon</h3>
        <form method="GET" action="viewTables.php">
            <input type="hidden" id="viewMythic" name="viewMythic">
            <input type="submit" value="View" name="viewMythic"></p>
        </form>

        <h3>View all Legendary Pokemon</h3>
        <form method="GET" action="viewTables.php">
            <input type="hidden" id="viewLegendary" name="viewLegendary">
            <input type="submit" value="View" name="viewLegendary"></p>
        </form>

        <h3>View all moves learnt by Pokemon</h3>
        <form method="GET" action="viewTables.php">
            <input type="hidden" id="viewLearns" name="viewLearns">
            <input type="submit" value="View" name="viewLearns"></p>
        </form>

        <h3>View all Gym Leaders</h3>
        <form method="GET" action="viewTables.php">
            <input type="hidden" id="viewLeaders" name="viewLeaders">
            <input type="submit" value="View" name="viewLeaders"></p>
        </form>

        <h3>View where all Pokemon can be found</h3>
        <form method="GET" action="viewTables.php">
            <input type="hidden" id="viewFound" name="viewFound">
            <input type="submit" value="View" name="viewFound"></p>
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

            function handleViewPokemonR1()
            {
                if (connectToDB()) {
                    if (array_key_exists('viewPokemonTrainsR1', $_GET)) {
                        global $db_conn;
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT *
                                                   FROM Pokemon_Trains_R1 p");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Pokedex #</th><th>Pokemon Name</th><th>Type 1</th>
                        <th>Type 2</th><th>Captured?</th><th># of Current Evolution</th>
                        <th># of Evolutions</th><th>Characteristic</th><th>Trainer's ID</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["POKEDEXNUM"] . "</td><td>" . $row["PNAME"] . "</td>
                            <td>" . $row["PTYPE1"] . "</td><td>" . ($row["PTYPE2"] ?? 'N/A') . "</td>
                            <td>" . $row["CAPTURED"] . "</td><td>" . $row["NUMCURRENTEVOLUTION"] . "</td>
                            <td>" . $row["NUMOFEVOLUTIONS"] . "</td><td>" . $row["CHARACTERISTIC"] . "</td>
                            <td>" . ($row["TRAINERID"] ?? 'N/A') . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            function handleViewVariantPokemonR1()
            {
                if (connectToDB()) {
                    if (array_key_exists('viewVariantPokemonR1', $_GET)) {
                        global $db_conn;
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT *
                                                   FROM Variant_Pokemon_R1 p");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Pokedex #</th><th>Variant Name</th><th>Type 1</th>
                        <th>Type 2</th><th>Captured?</th><th>Characteristic</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["POKEDEXNUM"] . "</td><td>" . $row["VNAME"] . "</td>
                            <td>" . $row["VTYPE1"] . "</td><td>" . ($row["VTYPE2"] ?? 'N/A') . "</td>
                            <td>" . $row["CAPTURED"] . "</td><td>" . $row["CHARACTERISTIC"] . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            function handleViewFactionsR1()
            {
                if (connectToDB()) {
                    if (array_key_exists('viewFactionsR1', $_GET)) {
                        global $db_conn;
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT *
                                                   FROM Faction_R1");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Faction Name</th><th>Leader</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["FNAME"] . "</td><td>" . $row["LEADER"] . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            function handleViewTrainersR1()
            {
                if (connectToDB()) {
                    if (array_key_exists('viewTrainersR1', $_GET)) {
                        global $db_conn;
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT *
                                                   FROM Trainer_Belongs_Originates_R1");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Trainer ID</th><th>Name</th><th># of Badges</th>
                        <th>Current Faction</th><th>Home Capital</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["TRAINERID"] . "</td><td>" . $row["NAME"] . "</td>
                            <td>" . $row["NUMBADGES"] . "</td><td>" . ($row["FNAME"] ?? 'N/A') . "</td>
                            <td>" . $row["CAPITAL"] . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            function handleViewMythic()
            {
                if (connectToDB()) {
                    if (array_key_exists('viewMythic', $_GET)) {
                        global $db_conn;
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT *
                                                   FROM Mythic");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Pokedex #</th><th>Item</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["POKEDEXNUM"] . "</td><td>" . $row["ITEM"] . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            function handleViewLegendary()
            {
                if (connectToDB()) {
                    if (array_key_exists('viewLegendary', $_GET)) {
                        global $db_conn;
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT *
                                                   FROM Legendary_Mascot");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Pokedex #</th><th>Event Only</th><th>Num Generation</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["POKEDEXNUM"] . "</td><td>" . (($row["EVENTONLY"] == 1) ? 'Yes' : 'No') . "</td>
                            <td>" . ($row["NUMGENERATION"] ?? 'N/A') . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            function handleViewLearns()
            {
                if (connectToDB()) {
                    if (array_key_exists('viewLearns', $_GET)) {
                        global $db_conn;
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT *
                                                   FROM Learns");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Pokedex #</th><th>Move Name</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["POKEDEXNUM"] . "</td><td>" . $row["MNAME"] . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            function handleViewLeaders()
            {
                if (connectToDB()) {
                    if (array_key_exists('viewLeaders', $_GET)) {
                        global $db_conn;
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT *
                                                   FROM Gym_Leader_Found_R1");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Leader ID</th><th>Name</th><th>Defeated?</th><th>Badge Name</th><th>Home Capital</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["LEADERID"] . "</td><td>" . $row["NAME"] . "</td>
                            <td>" . $row["DEFEATED"] . "</td><td>" . $row["BADGENAME"] . "</td><td>" . $row["CAPITAL"] . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            function handleViewFound()
            {
                if (connectToDB()) {
                    if (array_key_exists('viewFound', $_GET)) {
                        global $db_conn;
    
                        // you need the wrap the old name and new name values with single quotations
                        $result = executePlainSQL("SELECT *
                                                   FROM Poke_Found_In");
                        
                        echo "<table border='1'>";
                        echo "<tr><th>Pokedex #</th><th>Capital</th></tr>";

                        while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
                            echo "<tr><td>" . $row["POKEDEXNUM"] . "</td><td>" . $row["CAPITAL"] . "</td></tr>"; 
                        }

                        echo "</table>";
                   }
    
                    disconnectFromDB();
                }
            }

            if (isset($_GET['viewPokemonR1'])) {
                handleViewPokemonR1();
            } else if (isset($_GET['viewVariantR1'])) {
                handleViewVariantPokemonR1();
            } else if (isset($_GET['viewFactionsR1'])) {
                handleViewFactionsR1();
            } else if (isset($_GET['viewTrainersR1'])) {
                handleViewTrainersR1();
            } else if (isset($_GET['viewMythic'])) {
                handleViewMythic();
            } else if (isset($_GET['viewLegendary'])) {
                handleViewLegendary();
            } else if (isset($_GET['viewLearns'])) {
                handleViewLearns();
            } else if (isset($_GET['viewLeaders'])) {
                handleViewLeaders();
            } else if (isset($_GET['viewFound'])) {
                handleViewFound();
            } 
        ?>
    </body>
</html>