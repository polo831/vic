<?php

namespace app\models;

use \DataBase;
use \Model;

class UserModel extends Model
{
    protected $table = "usuarios";
    protected $primaryKey = "id";
    protected $secundaryKey = "email";
    public $email;

    public static function getAllUsers()
    {
        return DataBase::query("SELECT * FROM usuarios");
    }

    public static function findEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        return DataBase::getRecord($sql, [':email' =>$email]);
    }

    public static function findAdminByEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email AND rol = 1 LIMIT 1";
        return DataBase::getRecord($sql, [':email' => $email]);
    }

    public static function findClientByEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email AND rol = 0 LIMIT 1";
        return DataBase::getRecord($sql, [':email' => $email]);
    }

    public static function getUserByEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        return DataBase::query($sql, [':email' =>$email]);
    }

    public static function login($email,$password)
    {
        $usuario = self::findEmail($email);

        if ($usuario && password_verify($password,$usuario->password)) {
            return $usuario;
        }

        return false;
    }

    public static function loginClient($email, $password)
    {
        $usuario = self::findClientByEmail($email);

        if ($usuario && password_verify($password, $usuario->password)) {
            return $usuario;
        }

        return false;
    }

    public static function loginAdmin($email,$password)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email AND rol = 1 LIMIT 1";
        $usuario = DataBase::getRecord($sql, [':email' =>$email]);

        if ($usuario && password_verify($password,$usuario->password)) {
            return $usuario;
        }

        return false;
    }

    public static function registrar($nombre, $email,$password, $direccion,$telefono) 
    {
        if (self::findEmail($email)) {
            return false;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sqlInsert = "INSERT INTO usuarios (nombre, email, password, direccion, telefono, rol) 
                      VALUES (:nombre, :email, :password, :direccion, :telefono, 0)";
        
        return DataBase::execute($sqlInsert, [
            ':nombre'    => $nombre,
            ':email'     => $email,
            ':password'  => $passwordHash,
            ':direccion' => $direccion,
            ':telefono'  => $telefono
        ]);
    }

    public static function obtenerPorId($id)
    {
        $sql = "SELECT * FROM usuarios WHERE id = :id LIMIT 1";
        return DataBase::getRecord($sql, [':id' => (int)$id]);
    }

    public static function actualizarPerfil($id,$nombre, $direccion,$telefono)
    {
        $sql = "UPDATE usuarios 
                SET nombre = :nombre, direccion = :direccion, telefono = :telefono 
                WHERE id = :id";
        
        return DataBase::execute($sql, [
            ':nombre'    => $nombre,
            ':direccion' => $direccion,
            ':telefono'  => $telefono,
            ':id'        => (int)$id
        ]);
    }

    public static function actualizarPasswordPorEmail($email,$passwordHash)
    {
        $sql = "UPDATE usuarios SET password = :password WHERE email = :email";
        return DataBase::execute($sql, [
            ':password' => $passwordHash,
            ':email'    => $email
        ]);
    }

    public static function actualizarPasswordPorId($id, $passwordHash)
    {
        $sql = "UPDATE usuarios SET password = :password WHERE id = :id";
        return DataBase::execute($sql, [
            ':password' => $passwordHash,
            ':id'       => (int)$id
        ]);
    }

    public static function obtenerTodosDesc()
    {
        return DataBase::query("SELECT * FROM usuarios ORDER BY id DESC");
    }

    public static function guardarUsuarioAdmin($datos,$id = null)
    {
        $nombre    =$datos['nombre'];
        $email     =$datos['email'];
        $password  =$datos['password'] ?? '';
        $direccion =$datos['direccion'];
        $telefono  =$datos['telefono'];
        // Normalizar rol a entero (1 = admin, 0 = cliente)
        $rol = ($datos['rol'] == 1 || $datos['rol'] === 'admin') ? 1 : 0;

        if (!empty($id)) {
            if (!empty($password)) {$passwordHash = password_hash($password, PASSWORD_DEFAULT);$sql = "UPDATE usuarios 
                        SET nombre = :nombre, email = :email, password = :password, direccion = :direccion, telefono = :telefono, rol = :rol 
                        WHERE id = :id";
                return DataBase::execute($sql, [
                    ':nombre'    => $nombre,
                    ':email'     => $email,
                    ':password'  => $passwordHash,
                    ':direccion' => $direccion,
                    ':telefono'  => $telefono,
                    ':rol'       => $rol,
                    ':id'        => (int)$id
                ]);
            } else {
                $sql = "UPDATE usuarios 
                        SET nombre = :nombre, email = :email, direccion = :direccion, telefono = :telefono, rol = :rol 
                        WHERE id = :id";
                return DataBase::execute($sql, [
                    ':nombre'    => $nombre,
                    ':email'     => $email,
                    ':direccion' => $direccion,
                    ':telefono'  => $telefono,
                    ':rol'       => $rol,
                    ':id'        => (int)$id
                ]);
            }
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);$sql = "INSERT INTO usuarios (nombre, email, password, direccion, telefono, rol) 
                    VALUES (:nombre, :email, :password, :direccion, :telefono, :rol)";
            return DataBase::execute($sql, [
                ':nombre'    => $nombre,
                ':email'     => $email,
                ':password'  => $passwordHash,
                ':direccion' => $direccion,
                ':telefono'  => $telefono,
                ':rol'       => $rol
            ]);
        }
    }

    public static function eliminarUsuario($id)
    {
        $id = (int)$id;
        // Evitar eliminar usuarios con pedidos históricos
        $tienePedidos = DataBase::getRecord("SELECT id_pedido FROM pedidos WHERE id_usuario = :id LIMIT 1", [':id' => $id]);
        if ($tienePedidos) {
            return false;
        }
        return DataBase::execute("DELETE FROM usuarios WHERE id = :id", [':id' => $id]);
    }
}