<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Estudiantes</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #6f79a3ff 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 40px;
            font-size: 36px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .estudiantes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }
        .estudiante-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: white;
            font-size: 32px;
            font-weight: bold;
        }
        .estudiante-nombre {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }
        .estudiante-carrera {
            color: #667eea;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .estudiante-id {
            color: #999;
            font-size: 12px;
        }
        .empty-message {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lista de Estudiantes</h1>
        
        <?php if (empty($estudiantes)): ?>
            <div class="empty-message">
                <p>No hay estudiantes registrados.</p>
            </div>
        <?php else: ?>
            <div class="estudiantes-grid">
                <?php foreach ($estudiantes as $est): ?>
                    <a href="index.php?id=<?php echo $est['id']; ?>" class="estudiante-card">
                        <div class="avatar">
                            <?php echo strtoupper(substr($est['nombre'], 0, 1)); ?>
                        </div>
                        <div class="estudiante-nombre">
                            <?php echo htmlspecialchars($est['nombre']); ?>
                        </div>
                        <div class="estudiante-carrera">
                            <?php echo htmlspecialchars($est['carrera']); ?>
                        </div>
                        <div class="estudiante-id">
                            ID: <?php echo htmlspecialchars($est['id']); ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>