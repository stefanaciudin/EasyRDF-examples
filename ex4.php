<?php

require 'vendor/autoload.php';

// Interogarea unui endpoint SPARQL - interogarea DBpedia
// primele 5 orașe din Franța din DBpedia
EasyRdf\RdfNamespace::set('dbr', 'http://dbpedia.org/resource/');
EasyRdf\RdfNamespace::set('dbo', 'http://dbpedia.org/ontology/');
$sparql = new EasyRdf\Sparql\Client('https://dbpedia.org/sparql');
$query = '
  SELECT ?city ?label
  WHERE {
    ?city a dbo:City ;
          dbo:country dbr:France ;
          rdfs:label ?label .
    FILTER (lang(?label) = "fr")
  }
  LIMIT 5
';
$result = $sparql->query($query);
foreach ($result as $row) {
    echo $row->city . ' - ' . $row->label . PHP_EOL;
}