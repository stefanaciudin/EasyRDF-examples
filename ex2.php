<?php

require 'vendor/autoload.php';

// Încărcarea unui fișier RDF și accesul la resurse

EasyRdf\RdfNamespace::set('ex', 'https://example.org/');
EasyRdf\RdfNamespace::set('dcterms', 'http://purl.org/dc/terms/');
EasyRdf\RdfNamespace::set('foaf', 'http://xmlns.com/foaf/0.1/');

$graph = new EasyRdf\Graph();
$graph->parseFile('data.ttl', 'turtle');
// presupunem că în fișier există o resursă ex:Book1
$book = $graph->resource('https://example.org/Book1');
$title   = $book->getLiteral('dcterms:title');
$author  = $book->getResource('dcterms:creator');
$pubYear = $book->getLiteral('ex:publicationYear');
echo "Titlu: " . $title . PHP_EOL;
echo "Autor: " . $author->getLiteral('foaf:name') . PHP_EOL;
echo "An publicare: " . $pubYear . PHP_EOL;