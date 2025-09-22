<?php

$connection = new MongoClient( "mongodb://localhost:27017" );

$collection = $connection->selectCollection('local', 'startup_log');
if (!collection) {
	echo 'not connected to collection';
	exit;
}
$cursor = $collection->find();
foreach ($cursor as $doc) {
	var_dump($doc);
}

/* $client = new MongoDB\Driver\Manager("mongodb://localhost:27017");

$db = $client->test;

var_dump($client->getServers());
*/
echo "help";

/*foreach ($client->listDatabases() as $databaseInfo) {
    var_dump($databaseInfo);
}*/
