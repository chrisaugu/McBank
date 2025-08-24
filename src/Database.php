<?php 
// connection string
$db_hostname = 'localhost:3306';         // Database hostname
$db_username = 'root';              // Database username
$db_password = '';                  // Database password
$db_name = 'mcbank_db';                  // Database name

$connection = new mysqli($db_hostname, $db_username, $db_password, $db_name);

// Check connection
if ($connection->connect_errno) {
	echo "Failed to connect to MySQL: " . $connection->connect_error;
	exit();
	// die;
}
// else
// {
// 	echo "Database connected successfully";
// }

// $sql = "SELECT Lastname, Age FROM Persons ORDER BY Lastname";
// $result = $mysqli->query($sql);

// // Fetch all
// $result->fetch_all(MYSQLI_ASSOC);


// // Numeric array
// $row = $result->fetch_array(MYSQLI_NUM);
// printf ("%s (%s)\n", $row[0], $row[1]);

// // Associative array
// $row = $result->fetch_array(MYSQLI_ASSOC);
// printf ("%s (%s)\n", $row["Lastname"], $row["Age"]);


// // Associative array
// $row = $result->fetch_assoc();
// printf ("%s (%s)\n", $row["Lastname"], $row["Age"]);


// if ($result = $mysqli->query($sql)) {
//   // Get field information for all fields
//   while ($fieldinfo = $result->fetch_field()) {
//     printf("Name: %s\n", $fieldinfo->name);
//     printf("Table: %s\n", $fieldinfo->table);
//     printf("Max. Len: %d\n", $fieldinfo->max_length);
//   }
//   $result->free_result();
// }

// // Free result set
// $result->free_result();

// $mysqli->close();

class Database {
	private static $instance;
	protected $connection;
	protected $query;
	protected $show_errors = TRUE;
	protected $query_closed = TRUE;
	public $query_count = 0;

	private function __construct($dbhost = 'localhost', $dbuser = 'root', $dbpass = '', $dbname = '', $charset = 'utf8') {
		$this->connection = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
		
		if ($this->connection->connect_error) {
			$this->error('Failed to connect to MySQL - ' . $this->connection->connect_error);
		}
		
		$this->connection->set_charset($charset);
	}

	public function __destruct()
	{
		// close the mysql connection
		if ($this->connection) {
			$this->connection->close();
		}
	}

	public static function getInstance() {
		return is_object(self::$instance) ? self::$instance : (self::$instance = new Database);
	}

	public function query($query) {
		if (!$this->query_closed) {
			$this->query->close();
		}

		if ($this->query = $this->connection->prepare($query)) {
			if (func_num_args() > 1) {
				$x = func_get_args();
				$args = array_slice($x, 1);
				$types = '';
				$args_ref = array();
				
				foreach ($args as $k => &$arg) {
					if (is_array($args[$k])) {
						foreach ($args[$k] as $j => &$a) {
							$types .= $this->_gettype($args[$k][$j]);
							$args_ref[] = &$a;
						}
					} else {
						$types .= $this->_gettype($args[$k]);
						$args_ref[] = &$arg;
					}
				}
				array_unshift($args_ref, $types);
				call_user_func_array(array($this->query, 'bind_param'), $args_ref);
			}
			$this->query->execute();
			
			if ($this->query->errno) {
				$this->error('Unable to process MySQL query (check your params) - ' . $this->query->error);
			}
			
			$this->query_closed = FALSE;
			$this->query_count++;
		} else {
			$this->error('Unable to prepare MySQL statement (check your syntax) - ' . $this->connection->error);
		}
		return $this;
	}

	public function fetchAll($callback = null) {
		$params = array();
		$row = array();
		$meta = $this->query->result_metadata();
		
		while ($field = $meta->fetch_field()) {
			$params[] = &$row[$field->name];
		}
		
		call_user_func_array(array($this->query, 'bind_result'), $params);
		
		$result = array();
		while ($this->query->fetch()) {
			$r = array();
			foreach ($row as $key => $val) {
				$r[$key] = $val;
			}
			if ($callback != null && is_callable($callback)) {
				$value = call_user_func($callback, $r);
				if ($value == 'break') break;
			} else {
				$result[] = $r;
			}
		}

		$this->query->close();
		$this->query_closed = TRUE;
		
		return $result;
	}

	public function fetchArray() {
		$params = array();
		$row = array();
		$meta = $this->query->result_metadata();
		
		while ($field = $meta->fetch_field()) {
			$params[] = &$row[$field->name];
		}
		
		call_user_func_array(array($this->query, 'bind_result'), $params);
		$result = array();
		
		while ($this->query->fetch()) {
			foreach ($row as $key => $val) {
				$result[$key] = $val;
			}
		}
		
		$this->query->close();
		$this->query_closed = TRUE;
		
		return $result;
	}

	public function close() {
		return $this->connection->close();
	}

	public function numRows() {
		$this->query->store_result();
		return $this->query->num_rows;
	}

	public function affectedRows() {
		return $this->query->affected_rows;
	}

	public function lastInsertID() {
		return $this->connection->insert_id;
	}

	public function error($error) {
		if ($this->show_errors) {
			exit($error);
		}
	}

	private function _gettype($var) {
		if (is_string($var)) return 's';
		if (is_float($var)) return 'd';
		if (is_int($var)) return 'i';
		return 'b';
	}

}

class DBx {
	public $error = "";
	private $pdo = null;
	private $stmt = null;

	function __construct () {
		$this->pdo = new PDO(
			"mysql:host=$db_hostname;dbname=$db_name;charset=8", 
			$db_username, $db_password, [
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
			]
		);
	}

	function __destruct () {
		if ($this->stmt!==null) { $this->stmt = null; }
		if ($this->pdo!==null) { $this->pdo = null; }
	}

	function select($sql, $data=null) {
		$this->stmt = $this->pdo->prepare($sql);
		$this->stmt->execute($data);
		return $this->stmt->fetchAll();
	}
}

$_DB = new DBx();

?>