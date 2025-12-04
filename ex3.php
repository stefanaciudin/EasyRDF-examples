<?php

require 'vendor/autoload.php';

// Conversia între formate RDF

EasyRdf\RdfNamespace::set('ex', 'https://example.org/');
EasyRdf\RdfNamespace::set('dbo', 'http://dbpedia.org/ontology/');
EasyRdf\RdfNamespace::set('rdfs', 'http://www.w3.org/2000/01/rdf-schema#');

$graph = new EasyRdf\Graph();
$graph->parseFile('input.ttl', 'turtle');
// conversie în Ntriples
$ntriples = $graph->serialise('ntriples');
// conversie în Turtle
$turtle = $graph->serialise('turtle');
file_put_contents('output.nt', $ntriples);
file_put_contents('output.ttl', $turtle);