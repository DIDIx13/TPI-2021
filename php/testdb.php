<?php
$mongo = new MongoDB\Client('mongodb://mongodb:27017');
$dbs = $mongo->listDatabses();
