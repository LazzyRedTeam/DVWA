<?php

if( isset( $_REQUEST[ 'Submit' ] ) ) {
	// Get input
	$id = $_REQUEST[ 'id' ];

	switch ($_DVWA['SQLI_DB']) {
		case MYSQL:
			// FIX: Prepared statement - istifadeci input-u parametr kimi baglanir (SQLi onlenir)
			$query = "SELECT first_name, last_name FROM users WHERE user_id = ?";
			$stmt  = mysqli_prepare($GLOBALS["___mysqli_ston"], $query);
			mysqli_stmt_bind_param($stmt, "i", $id);
			mysqli_stmt_execute($stmt);
			$result = mysqli_stmt_get_result($stmt);

			// Get results
			while( $row = mysqli_fetch_assoc( $result ) ) {
				$first = $row["first_name"];
				$last  = $row["last_name"];
				$html .= "<pre>ID: " . htmlspecialchars($id) . "<br />First name: " . htmlspecialchars($first) . "<br />Surname: " . htmlspecialchars($last) . "</pre>";
			}

			mysqli_stmt_close($stmt);
			mysqli_close($GLOBALS["___mysqli_ston"]);
			break;
		case SQLITE:
			global $sqlite_db_connection;

			// FIX: Prepared statement (SQLite)
			$query = "SELECT first_name, last_name FROM users WHERE user_id = :id;";
			try {
				$stmt = $sqlite_db_connection->prepare($query);
				$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
				$results = $stmt->execute();
			} catch (Exception $e) {
				echo 'Caught exception: ' . $e->getMessage();
				exit();
			}

			if ($results) {
				while ($row = $results->fetchArray()) {
					$first = $row["first_name"];
					$last  = $row["last_name"];
					$html .= "<pre>ID: " . htmlspecialchars($id) . "<br />First name: " . htmlspecialchars($first) . "<br />Surname: " . htmlspecialchars($last) . "</pre>";
				}
			} else {
				echo "Error in fetch ".$sqlite_db->lastErrorMsg();
			}
			break;
	}
}

?>
