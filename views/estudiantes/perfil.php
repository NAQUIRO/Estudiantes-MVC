<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Estudiante</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .perfil-container {
            background-color: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 48px;
            font-weight: bold;
        }
        .info-grid {
            display: grid;
            gap: 20px;
        }
        .info-item {
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            transition: transform 0.2s;
        }
        .info-item:hover {
            transform: translateX(5px);
        }
        .info-item strong {
            color: #667eea;
            display: block;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .info-item span {
            color: #333;
            font-size: 16px;
            display: block;
        }
        .back-link {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: transform 0.2s;
        }
        .back-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="perfil-container">
        <div class="header">
            <div class="avatar">
                <?php echo strtoupper(substr($estudiante['nombre'], 0, 1)); ?>
            </div>
            <h1>Perfil del Estudiante</h1>
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <strong>ID</strong>
                <span><?php echo htmlspecialchars($estudiante['id']); ?></span>
            </div>
            
            <div class="info-item">
                <strong>Nombre Completo</strong>
                <span><?php echo htmlspecialchars($estudiante['nombre']); ?></span>
            </div>
            
            <div class="info-item">
                <strong>Correo Electrónico</strong>
                <span><?php echo htmlspecialchars($estudiante['email']); ?></span>
            </div>
            
            <div class="info-item">
                <strong>Carrera</strong>
                <span><?php echo htmlspecialchars($estudiante['carrera']); ?></span>
            </div>
            
            <div class="info-item">
                <strong>Fecha de Nacimiento</strong>
                <span><?php echo htmlspecialchars($estudiante['fecha_nacimiento']); ?></span>
            </div>
            
            <div class="info-item">
                <strong>Semestre</strong>
                <span><?php echo htmlspecialchars($estudiante['semestre']); ?></span>
            </div>
        </div>
        
        <div style="text-align: center;">
            <a href="index.php" class="back-link">← Volver al listado</a>
        </div>
    </div>
</body>
</html>