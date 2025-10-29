<?php
require_once 'Database.php';

$db = new Database();
$conn = $db->getConnection();

$queryResolvers = [
    'clientes' => function ($root, $args) use ($conn) {
        $stmt = $conn->query("SELECT * FROM clientes ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    },
    'cliente' => function ($root, $args) use ($conn) {
        $stmt = $conn->prepare("SELECT * FROM clientes WHERE id = :id");
        $stmt->execute(['id' => $args['id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    },
];

$mutationResolvers = [
    'crearCliente' => function ($root, $args) use ($conn) {
        $sql = "INSERT INTO clientes (nombre, correo) VALUES (:nombre, :correo) RETURNING id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['nombre' => $args['nombre'], 'correo' => $args['correo']]);
        $id = $stmt->fetchColumn();
        
        return [
            'id' => $id,
            'nombre' => $args['nombre'],
            'correo' => $args['correo']
        ];
    },
    'actualizarCliente' => function ($root, $args) use ($conn) {
        $stmt = $conn->prepare("SELECT * FROM clientes WHERE id = :id");
        $stmt->execute(['id' => $args['id']]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $nombre = $args['nombre'] ?? $cliente['nombre'];
        $correo = $args['correo'] ?? $cliente['correo'];

        $sql = "UPDATE clientes SET nombre = :nombre, correo = :correo WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['id' => $args['id'], 'nombre' => $nombre, 'correo' => $correo]);
        
        return [
            'id' => $args['id'],
            'nombre' => $nombre,
            'correo' => $correo
        ];
    },
    'eliminarCliente' => function ($root, $args) use ($conn) {
        $sql = "DELETE FROM clientes WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['id' => $args['id']]);
        return "Cliente con ID " . $args['id'] . " eliminado correctamente";
    },
];
?>
