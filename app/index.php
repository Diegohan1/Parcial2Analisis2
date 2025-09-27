<?php
require_once 'config.php';

$mensaje = '';
$error = '';

// Procesar formulario de contacto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = sanitizar($_POST['nombre'] ?? '');
    $correo = sanitizar($_POST['correo'] ?? '');
    $telefono = sanitizar($_POST['telefono'] ?? '');
    
    // Validaciones
    if (empty($nombre) || empty($correo)) {
        $error = "Nombre y correo son campos obligatorios.";
    } elseif (!validarEmail($correo)) {
        $error = "El formato del correo electrónico no es válido.";
    } else {
        // Guardar en base de datos
        $conexion = conectarDB();
        
        $stmt = $conexion->prepare("INSERT INTO contactos (nombre, correo, telefono) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre, $correo, $telefono);
        
        if ($stmt->execute()) {
            $mensaje = "Contacto guardado exitosamente!";
        } else {
            $error = "Error al guardar el contacto: " . $stmt->error;
        }
        
        $stmt->close();
        $conexion->close();
    }
}

// Obtener lista de contactos
$conexion = conectarDB();
$resultado = $conexion->query("SELECT * FROM contactos ORDER BY fecha_registro DESC");
$contactos = [];
if ($resultado) {
    $contactos = $resultado->fetch_all(MYSQLI_ASSOC);
}
$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles Y Mas - Registro de Contactos :v </title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            background: linear-gradient(120deg, #f5f5f5 0%, #e0e7ff 100%);
            min-height: 100vh;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 32px 36px;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(60,60,120,0.12), 0 1.5px 4px rgba(0,0,0,0.04);
            border: 1.5px solid #e0e7ff;
        }
        h1 {
            text-align: center;
            color: #3b3b5c;
            margin-bottom: 32px;
            letter-spacing: 1px;
            font-size: 2.2em;
            text-shadow: 0 2px 8px #e0e7ff;
        }
        h2 {
            color: #4f46e5;
            margin-bottom: 18px;
            font-size: 1.3em;
            border-left: 5px solid #6366f1;
            padding-left: 12px;
        }
        .form-section, .list-section {
            margin-bottom: 36px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #3b3b5c;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #d1d5db;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 1em;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #f9fafb;
        }
        input[type="text"]:focus, input[type="email"]:focus {
            border-color: #6366f1;
            outline: none;
            background: #fff;
            box-shadow: 0 0 0 2px #6366f133;
        }
        button {
            background: linear-gradient(90deg, #6366f1 0%, #4f46e5 100%);
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 6px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(99,102,241,0.08);
            transition: background 0.2s, transform 0.1s;
        }
        button:hover {
            background: linear-gradient(90deg, #4f46e5 0%, #6366f1 100%);
            transform: translateY(-2px) scale(1.03);
        }
        .mensaje {
            padding: 12px 18px;
            margin: 18px 0;
            border-radius: 6px;
            font-size: 1.05em;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .exito {
            background-color: #e0f7e9;
            color: #217a4b;
            border: 1.5px solid #b6f0d2;
        }
        .error {
            background-color: #fde8e8;
            color: #b91c1c;
            border: 1.5px solid #fca5a5;
        }
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 18px;
            background: #f9fafb;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 1px 6px rgba(60,60,120,0.06);
        }
        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background: linear-gradient(90deg, #6366f1 0%, #4f46e5 100%);
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.5px;
            border-bottom: 2.5px solid #4f46e5;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover {
            background-color: #e0e7ff;
            transition: background 0.2s;
        }
        @media (max-width: 700px) {
            .container {
                padding: 16px 4vw;
            }
            th, td {
                padding: 10px 6px;
                font-size: 0.98em;
            }
            h1 {
                font-size: 1.3em;
            }
        }
        /* Extra: nice divider between sections */
        .form-section {
            border-bottom: 2px dashed #e0e7ff;
            padding-bottom: 18px;
            margin-bottom: 32px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Detalles Y Mas - Registro de Contactos :v</h1>
        
        <?php if ($mensaje): ?>
            <div class="mensaje exito"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="mensaje error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="form-section">
            <h2>Registrar Nuevo Contacto</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                
                <div class="form-group">
                    <label for="correo">Correo Electrónico *</label>
                    <input type="email" id="correo" name="correo" required>
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono">
                </div>
                
                <button type="submit">Guardar Contacto</button>
            </form>
        </div>
        
        <div class="list-section">
            <h2>Contactos Registrados</h2>
            <?php if (count($contactos) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Fecha de Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contactos as $contacto): ?>
                            <tr>
                                <td><?php echo $contacto['id']; ?></td>
                                <td><?php echo htmlspecialchars($contacto['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($contacto['correo']); ?></td>
                                <td><?php echo htmlspecialchars($contacto['telefono']); ?></td>
                                <td><?php echo $contacto['fecha_registro']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No hay contactos registrados aún.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>