<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($datos['titulo'] ?? 'Formulario Usuario') ?></title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f6f9;
            color: #212529;
            font-size: 16px;
            line-height: 1.5;
        }
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        /* Barra lateral unificada */
        .sidebar {
            width: 260px;
            background: #343a40;
            color: #ffffff;
            padding: 25px 20px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }
        .sidebar h2 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
            text-align: center;
            margin-top: 5px;
            margin-bottom: 30px;
            color: #ffffff;
            text-transform: uppercase;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar ul li {
            padding: 12px 0;
            border-bottom: 1px solid #4f5962;
        }
        .sidebar ul li a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            font-size: 16px;
            font-weight: 500;
            transition: color 0.2s;
        }
        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            color: #17a2b8;
        }

        /* Área de contenido */
        .main-content {
            flex: 1;
            padding: 35px 40px;
            overflow-y: auto;
            background-color: #f4f6f9;
        }
        .card {
            background: #ffffff;
            padding: 28px 32px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
            margin-bottom: 25px;
            border: 1px solid #e9ecef;
        }
        .card h1 {
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 28px;
            font-weight: 800;
            color: #212529;
        }
        .card p.card-subtitle {
            color: #6c757d;
            font-size: 16px;
            margin: 0 0 15px 0;
        }
        .card hr {
            border: 0;
            border-top: 1px solid #dee2e6;
            margin: 15px 0 20px 0;
        }

        /* Formularios */
        .form-container {
            max-width: 650px;
            margin-top: 20px;
        }
        .form-group {
            margin-bottom: 22px;
        }
        .form-group label {
            display: block;
            font-weight: 700;
            font-size: 15.5px;
            margin-bottom: 8px;
            color: #212529;
        }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="password"],
        .form-group select {
            width: 100%;
            padding: 11px 14px;
            box-sizing: border-box;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 15.5px;
            font-family: inherit;
            background-color: #ffffff;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-group input:focus,
        .form-group select:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.15);
        }

        /* Botones */
        .btn {
            display: inline-block;
            padding: 10px 22px;
            border-radius: 4px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }
        .btn-success {
            background-color: #198754;
            color: #ffffff;
            font-weight: 700;
        }
        .btn-success:hover {
            background-color: #157347;
            color: #ffffff;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: #ffffff;
        }
        .btn-secondary:hover {
            background-color: #5c636a;
            color: #ffffff;
        }
        .btn-outline {
            border: 1px solid #212529;
            background: #ffffff;
            color: #212529;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-outline:hover {
            background: #212529;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Menú lateral unificado -->
        <nav class="sidebar">
            <h2>NOVA VOID</h2>
            <ul>
                <li><a href="<?= $ruta ?>admin/panel">Inicio</a></li>
                <li><a href="<?= $ruta ?>admin/productos">Gestionar Productos</a></li>
                <li><a href="<?= $ruta ?>admin/usuarios" class="active">Gestionar Usuarios</a></li>
                <li><a href="<?= $ruta ?>admin/pedidos">Detalle Pedidos</a></li>
                <li><a href="<?= $ruta ?>admin/tienda">Ver Tienda</a></li>
                <li><a href="<?= $ruta ?>admin/logout">Cerrar Sesión</a></li>
            </ul>
        </nav>

        <!-- Contenido principal -->
        <main class="main-content">
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 10px;">
                    <div>
                        <h1><?= htmlspecialchars($datos['titulo'] ?? 'Gestión de Usuario') ?></h1>
                        <p class="card-subtitle">Administrá los datos personales, accesos y permisos de cuenta.</p>
                    </div>
                    <div>
                        <a href="<?= $ruta ?>admin/usuarios" class="btn-outline">← Volver al Listado</a>
                    </div>
                </div>
                <hr>
                
                <div class="form-container">
                    <form action="<?= $ruta ?>admin/guardarUsuario" method="POST">
                        <input type="hidden" name="id" value="<?= $datos['usuario']->id ?? '' ?>">

                        <div class="form-group">
                            <label for="nombre">Nombre y Apellido:</label>
                            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($datos['usuario']->nombre ?? '') ?>" required placeholder="Ej: Juan Pérez">
                        </div>

                        <div class="form-group">
                            <label for="email">Correo Electrónico:</label>
                            <input type="email" id="email" name="email" value="<?= htmlspecialchars($datos['usuario']->email ?? '') ?>" required placeholder="juan@correo.com">
                        </div>

                        <div class="form-group">
                            <label for="password">Contraseña <?= isset($datos['usuario']) ? '<span style="font-weight: normal; color: #6c757d; font-size: 14px;">(Dejar en blanco para conservar la actual)</span>' : '' ?>:</label>
                            <input type="password" id="password" name="password" <?= isset($datos['usuario']) ? '' : 'required' ?> placeholder="••••••••">
                        </div>

                        <div class="form-group">
                            <label for="direccion">Dirección de Entrega:</label>
                            <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($datos['usuario']->direccion ?? '') ?>" placeholder="Ej: Corrientes 1234">
                        </div>

                        <div class="form-group">
                            <label for="telefono">Teléfono / Celular:</label>
                            <input type="text" id="telefono" name="telefono" value="<?= htmlspecialchars($datos['usuario']->telefono ?? '') ?>" placeholder="Ej: 341 555-1234">
                        </div>

                        <div class="form-group">
                            <label for="rol">Rol de Usuario:</label>
                            <select id="rol" name="rol" required>
                                <option value="cliente" <?= (isset($datos['usuario']->rol) && ($datos['usuario']->rol == 'cliente' || $datos['usuario']->rol == '0')) ? 'selected' : '' ?>>Cliente</option>
                                <option value="admin" <?= (isset($datos['usuario']->rol) && ($datos['usuario']->rol == 'admin' || $datos['usuario']->rol == '1')) ? 'selected' : '' ?>>Administrador</option>
                            </select>
                        </div>

                        <div style="margin-top: 30px; display: flex; justify-content: space-between; align-items: center; gap: 15px;">
                            <a href="<?= $ruta ?>admin/usuarios" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success">Guardar Usuario</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
