
<?php

require 'vendor/autoload.php';

//Crearea unui graf RDF în PHP 
//reprezentăm faptul ca Paris este capitala Franței și că Paris este un oraș

EasyRdf\RdfNamespace::set('ex', 'https://example.org/');
EasyRdf\RdfNamespace::set('dbo', 'http://dbpedia.org/ontology/');
EasyRdf\RdfNamespace::set('rdf', 'http://www.w3.org/1999/02/22-rdf-syntax-ns#');
EasyRdf\RdfNamespace::set('rdfs', 'http://www.w3.org/2000/01/rdf-schema#');

$graph = new EasyRdf\Graph();

// definim resursa Paris
$paris = $graph->resource('ex:Paris');
// setăm tipul resursei
$paris->addResource('rdf:type', 'dbo:City');
// legăm Paris de France prin proprietatea dbo:country
$paris->addResource('dbo:country', 'ex:France');
// adăugăm și un nume lizibil
$paris->addLiteral('rdfs:label', 'Paris', 'fr');
// resursa France
$france = $graph->resource('ex:France');
$france->addResource('rdf:type', 'dbo:Country');
$france->addLiteral('rdfs:label', 'France', 'fr');
// serializare în Turtle
echo $graph->serialise('turtle');
echo "\n\n--- Full URIs ---\n";
foreach ($graph->resources() as $resource) {
    echo "Resource: " . $resource->getUri() . "\n";
    foreach ($resource->properties() as $property) {
        $values = $resource->all($property);
        foreach ($values as $value) {
            if (is_object($value) && method_exists($value, 'getUri')) {
                echo "  $property: " . $value->getUri() . "\n";
            } else {
                echo "  $property: $value\n";
            }
        }
    }
}
