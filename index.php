<?php
require_once 'vendor/autoload.php';
require_once 'resolvers.php';

use GraphQL\GraphQL;
use GraphQL\Type\Schema;
use GraphQL\Utils\BuildSchema;

try {
    $schemaFile = file_get_contents('schema.graphql');
    $schema = BuildSchema::build($schemaFile);

    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);
    $query = $input['query'];
    $variables = $input['variables'] ?? null;
    
    $rootValue = $queryResolvers + $mutationResolvers;

    $result = GraphQL::executeQuery(
        $schema,
        $query,
        $rootValue,
        null,
        $variables
    );
    
    $output = $result->toArray();

} catch (\Exception $e) {
    $output = [
        'errors' => [
            [
                'message' => $e->getMessage()
            ]
        ]
    ];
}

header('Content-Type: application/json; charset=UTF-8');
echo json_encode($output);
?>

