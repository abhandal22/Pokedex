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
	<title>Pokedex</title>
</head>

<body>

    <body>
		<h2>Insert a Pokemon, Variant or Trainer</h2>
		<a href="insertValues.php">Insert Value</a>

		<h2>Delete a Pokemon or Variant</h2>
		<a href="deleteValues.php">Delete Value</a>

		<h2>Update Captured status of Pokemon, Variants, and the Defeated status of Gym Leaders</h2>
		<a href="updateValues.php">Update</a>

		<h2> Pokemon Explore Galore </h2>
		<a href = "projectpokemon.php"> Start exploring </a>

		<h2>Look up Pokemon by type</h2>
		<a href="selectPokemon.php">Sort By Type</a>

		<h2>See the Pokemon in different factions</h2>
		<a href="joinPokemon.php">Find Pokemon</a>
        
        <h2>See the number of trainers in each faction</h2>
        <form method="GET" action="home.php">
            <input type="hidden" id="findNumInFaction" name="findNumInFaction">
            <p><input type="submit" value="Number Per Faction" name="numInFaction"></p>
        </form>

        <h2>See the number of above average trainers in each faction (based on number of badges)</h2>
        <form method="GET" action="home.php">
            <input type="hidden" id="findNumInFactionAverage" name="findNumInFactionAverage">
            <p><input type="submit" value="Number Per Faction" name="numInFactionAverage"></p>
        </form>

        <h2>See which pokemon have multiple variants</h2>
        <form method="GET" action="home.php">
            <input type="hidden" id="hasMultiVariants" name="hasMultiVariants">
            <p><input type="submit" value="Multiple Variants" name="multiVariants"></p>
        </form>

		<h2>See which pokemon have all variants</h2>
        <form method="GET" action="home.php">
            <input type="hidden" id="hasAllVariants" name="hasAllVariants">
            <p><input type="submit" value="All Variants" name="allVariants"></p>
        </form>
		
		<h2>View Tables</h2>
		<a href="viewTables.php">View Tables</a>
    </body>

	<?php
	// The following code will be parsed as PHP

	function debugAlertMessage($message)
	{
		global $show_debug_alert_messages;

		if ($show_debug_alert_messages) {
			echo "<script type='text/javascript'>alert('" . $message . "');</script>";
		}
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

	function executeBoundSQL($cmdstr, $list)
	{
		/* Sometimes the same statement will be executed several times with different values for the variables involved in the query.
		In this case you don't need to create the statement several times. Bound variables cause a statement to only be
		parsed once and you can reuse the statement. This is also very useful in protecting against SQL injection.
		See the sample code below for how this function is used */

		global $db_conn, $success;
		$statement = oci_parse($db_conn, $cmdstr);

		if (!$statement) {
			echo "<br>Cannot parse the following command: " . $cmdstr . "<br>";
			$e = OCI_Error($db_conn);
			echo htmlentities($e['message']);
			$success = False;
		}

		foreach ($list as $tuple) {
			foreach ($tuple as $bind => $val) {
				//echo $val;
				//echo "<br>".$bind."<br>";
				oci_bind_by_name($statement, $bind, $val);
				unset($val); //make sure you do not remove this. Otherwise $val will remain in an array object wrapper which will not be recognized by Oracle as a proper datatype
			}

			$r = oci_execute($statement, OCI_DEFAULT);
			if (!$r) {
				echo "<br>Cannot execute the following command: " . $cmdstr . "<br>";
				$e = OCI_Error($statement); // For oci_execute errors, pass the statementhandle
				echo htmlentities($e['message']);
				echo "<br>";
				$success = False;
			}
		}
	}

	function connectToDB()
	{
		global $db_conn;
		global $config;

		// Your username is ora_(CWL_ID) and the password is a(student number). For example,
		// ora_platypus is the username and a12345678 is the password.
		// $db_conn = oci_connect("ora_cwl", "a12345678", "");
		$db_conn = oci_connect($config["dbuser"], $config["dbpassword"], $config["dbserver"]);

		if ($db_conn) {
			debugAlertMessage("Database is Connected");
			return true;
		} else {
			debugAlertMessage("Cannot connect to Database");
			$e = OCI_Error(); // For oci_connect errors pass no handle
			echo htmlentities($e['message']);
			return false;
		}
	}

	function disconnectFromDB()
	{
		global $db_conn;

		debugAlertMessage("Disconnect from Database");
		oci_close($db_conn);
	}

    // Nested Aggregation with GROUP BY
    function findNumInFactionAverage() 
    {
        global $db_conn;
		$result = executePlainSQL(
            "SELECT DISTINCT fName, COUNT(*) AS numMembers
            FROM Trainer_Belongs_Originates_R1 r	
            WHERE fName IS NOT null AND r.numBadges > (SELECT AVG(numBadges) 
                                                       FROM Trainer_Belongs_Originates_R1) 
            GROUP BY fName          
            ");
		echo "<table border='1'>";
		echo "<tr><th>Faction Name</th><th># Members That are Above Average</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["FNAME"] . "</td><td>" . $row["NUMMEMBERS"] . "</td></tr>";
        }

		echo "</table>";
    }

    // Aggregation with GROUP BY
    function findNumInFaction()
    {
        global $db_conn;
		$result = executePlainSQL(
            "SELECT DISTINCT fName, COUNT(*) AS numMembers
            FROM Trainer_Belongs_Originates_R1
            WHERE fName IS NOT NULL
            GROUP BY fName  
            ");
		echo "<table border='1'>";
		echo "<tr><th>Faction Name</th><th># Members</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["FNAME"] . "</td><td>" . $row["NUMMEMBERS"] . "</td></tr>";
        }

		echo "</table>";
    }

    // Aggregation with HAVING
    function findMultiVariants()
	{
		global $db_conn;
		$result = executePlainSQL(
            "SELECT p.pokedexNum, p.pName, v1.vName
            FROM Pokemon_Trains_R1 p, Variant_Pokemon_R1 v1
            WHERE p.pokedexNum = v1.pokedexNum AND p.pokedexNum IN (
                SELECT DISTINCT v2.pokedexNum
                FROM Variant_Pokemon_R1 v2
                GROUP BY v2.pokeDexNum
                HAVING COUNT(*) > 1
            )");
		echo "<table border='1'>";
		echo "<tr><th>Pokemon #</th><th>Name</th><th>Variant Name</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["POKEDEXNUM"] . "</td><td>" . $row["PNAME"] . "</td><td>" . $row["VNAME"] . "</td></tr>";
        }

		echo "</table>";
	}

	// Division
	function findAllVariants()
	{
		global $db_conn;
		$result = executePlainSQL(
            "SELECT p.pokedexNum, p.pName
			FROM Pokemon_Trains_R1 p
			WHERE NOT EXISTS ((SELECT v1.vName
							   FROM Variant_Pokemon_R1 v1)
							   MINUS
							   (SELECT v2.vName 
							   FROM Variant_Pokemon_R1 v2 
							   WHERE p.pokedexNum = v2.pokedexNum))");
		echo "<table border='1'>";
		echo "<tr><th>Pokemon #</th><th>Name</th></tr>";

		while ($row = OCI_Fetch_Array($result, OCI_ASSOC)) {
			echo "<tr><td>" . $row["POKEDEXNUM"] . "</td><td>" . $row["PNAME"] . "</td></tr>";
        }

		echo "</table>";
	}

	// HANDLE ALL GET ROUTES
	// A better coding practice is to have one method that reroutes your requests accordingly. It will make it easier to add/remove functionality.
	function handleGETRequest()
	{
		if (connectToDB()) {
			if (array_key_exists('hasMultiVariants', $_GET)) {
                findMultiVariants();
            } else if (array_key_exists('findNumInFaction', $_GET)) {
                findNumInFaction();
            } else if (array_key_exists('findNumInFactionAverage', $_GET)) {
                findNumInFactionAverage();
            } else if (array_key_exists('hasAllVariants', $_GET)) {
				findAllVariants();
			} 

			disconnectFromDB();
		}
	}

	if (isset($_GET['hasAllVariants']) || isset($_GET['findNumInFactionAverage']) || isset($_GET['findNumInFaction']) || isset($_GET['hasMultiVariants']) || isset($_GET['displayTuplesRequest'])) {
		handleGETRequest();
	}

	// End PHP parsing and send the rest of the HTML content
	?>
</body>

</html>
