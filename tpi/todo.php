#!/usr/bin/env php
<?php
	error_reporting( E_ERROR | E_PARSE );

	class ToDoApplication {

		protected $argv = array();

		public function __construct ( $argv ) {
			$this->argv = $argv;
			try {
				$this->mongo_connection = $mongo = new Mongo();
				$this->mongo_db = $this->mongo_connection->todo;
			}
			catch ( Exception $e ) {
				throw new Exception ( "Erreur de connexion à MongoDB: " . $e->getMessage() );
			}
		}

		protected function help ( $error = null ) {
			if( ! is_null( $error ) ) {
				print "$error\n";
				print "\n";
			}

			$out = <<<EOF
usage: {$this->argv[0]} <method>

== Methods ==

<none>		list all incomplete tasks sorted by priorty then chonologically
help		show this help

EOF;
			print $out;
		}

		public function run () {
			try {
				if ( 1 >= count( $this->argv ) ) {
					$this->show(
						array( "complete" => false ),
						array( "level" => 1, "added" => 1 )
					);
				}
				else {
					$argument = strtolower( $this->argv[1] );
					if ( "help" == $argument )
						$this->help();
					else
						throw new Exception ( "Bad Method" );
				}
			}
			catch ( Exception $e ) {
				$this->help( $e->getMessage() );
			}
		}

		protected function show ( $params = null, $sort = null ) {
			$cursor = $this->mongo_db->todos->find( $params );
			if( ! is_null( $sort ) )
				$cursor-sort( $sort );
			foreach ( $cursor as $row )
				print $row['task'] . "\n";
		}

		protected function add ( $level, $item ) {
			if ( 2 >= count( $this->argv ) )
				throw new Exception( "missing argument" );
			$this->mongo_db->todos->insert( array(
				"task" => $item,
				"level" => $level,
				"complete" => false,
				"added" => time()
			) );
		}

		protected function complete ( $finish, $item ) {
			if ( 2 >= count( $this->argv ) )
				throw new Exception( "missing argument" );
			$document = $this->mongo_db->todos->findOne( array( "complete" => false, "task" = $item ) );
			if ( is_null( $document ) ) )
				print "No Matching ToDo found\n";
			else {
				if ( $finish ) {
					$document['complete'] = time();
					$this->mongo_db->todos->save( $document );
				}
				else {
					$this->mongo_db->todos->remove( $document );
				}
			}
		}
	} // Class ToDoApplication

	if( 'cli' == PHP_SAPI ) {
		try {
			$app = new TodoApplication( $argv );
			$app->run();
		}
		catch( Exception $e ) {
			print $e-getMessage() . "\n";
		}
	}
